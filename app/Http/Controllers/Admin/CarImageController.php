<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Car;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CarImageController extends Controller
{
    // GESTIONE FOTOGRAFIE
    public function index(string $id)
    {
        $car = Car::with(['images' => fn ($query) => $query->orderBy('position')->orderBy('id')])->findOrFail($id);
        $gallerySnapshot = $this->gallerySnapshot($car);

        return view('admin.cars.photos', compact('car', 'gallerySnapshot'));
    }

    // CARICAMENTO MULTIPLO
    public function store(Request $request, string $id)
    {
        $request->validate([
            'photos' => 'required|array|max:20',
            'photos.*' => 'required|image|mimes:jpg,jpeg,png,webp|max:15360',
        ]);

        $photos = $request->file('photos');
        $savedPaths = [];

        try {
            DB::transaction(function () use ($id, $photos, &$savedPaths) {
                $car = Car::query()->lockForUpdate()->findOrFail($id);
                $total = $car->images()->count() + ($car->img ? 1 : 0);

                if ($total + count($photos) > 20) {
                    throw ValidationException::withMessages([
                        'photos' => 'Puoi caricare al massimo 20 fotografie per automobile.',
                    ]);
                }

                $position = $car->images()->max('position') ?? 0;

                foreach ($photos as $photo) {
                    $path = $this->saveWebp($photo, (string) $car->id, $savedPaths);

                    if (!$car->img) {
                        $car->update(['img' => $path]);
                    } else {
                        $car->images()->create([
                            'path' => $path,
                            'position' => ++$position,
                        ]);
                    }
                }

                // Anche le foto aggiuntive aggiornano la data della vettura.
                $car->touch();
            });
        } catch (\Throwable $error) {
            Storage::disk('local')->delete($savedPaths);
            throw $error;
        }

        return redirect()->route('admin.cars.photos', $id)
            ->with('success', 'Fotografie caricate correttamente!');
    }

    // SALVATAGGIO UNICO: ORDINE, COPERTINA, NUOVE FOTO ED ELIMINAZIONI
    public function reorder(Request $request, string $id)
    {
        $data = $request->validate([
            'gallery_present' => 'required|in:1',
            'snapshot' => ['required', 'string', 'regex:/^[a-f0-9]{64}$/'],
            'order' => 'nullable|array|max:20',
            'order.*' => ['required', 'string', 'distinct', 'regex:/^(cover|[0-9]+|new:[0-9]+)$/'],
            'photos' => 'nullable|array|max:20',
            'photos.*' => 'required|image|mimes:jpg,jpeg,png,webp|max:15360',
        ]);

        $order = array_values($data['order'] ?? []);
        $photos = array_values($request->file('photos') ?? []);
        $savedPaths = [];

        try {
            $removedPaths = DB::transaction(function () use ($id, $data, $order, $photos, &$savedPaths) {
                $car = Car::query()->lockForUpdate()->findOrFail($id);
                $car->load(['images' => fn ($query) => $query->orderBy('position')->orderBy('id')]);

                // Impedisce di sovrascrivere una galleria modificata in un'altra scheda.
                if (!hash_equals($this->gallerySnapshot($car), $data['snapshot'])) {
                    throw ValidationException::withMessages([
                        'order' => 'Le fotografie sono cambiate. Riprova dalla pagina aggiornata.',
                    ]);
                }

                $entries = [];
                if ($car->img) {
                    $entries['cover'] = ['path' => $car->img, 'image' => null];
                }
                foreach ($car->images as $image) {
                    $entries[(string) $image->id] = ['path' => $image->path, 'image' => $image];
                }

                // Controlla che ogni elemento appartenga alla vettura o ai nuovi file.
                $newKeys = [];
                foreach ($order as $key) {
                    if (str_starts_with($key, 'new:')) {
                        $newKeys[] = $key;
                    } elseif (!array_key_exists($key, $entries)) {
                        throw ValidationException::withMessages(['order' => 'Fotografia non valida.']);
                    }
                }
                $expectedNew = [];
                foreach ($photos as $index => $photo) {
                    $expectedNew[] = 'new:' . $index;
                }
                sort($newKeys, SORT_STRING);
                sort($expectedNew, SORT_STRING);
                if ($newKeys !== $expectedNew) {
                    throw ValidationException::withMessages(['order' => 'La selezione delle nuove fotografie non è valida.']);
                }

                // Le foto tolte dalla schermata verranno rimosse solo al salvataggio.
                $removedPaths = [];
                foreach ($entries as $key => $entry) {
                    if (!in_array((string) $key, $order, true)) {
                        $removedPaths[] = $entry['path'];
                    }
                }

                foreach ($photos as $index => $photo) {
                    $path = $this->saveWebp($photo, (string) $car->id, $savedPaths);
                    $entries['new:' . $index] = ['path' => $path, 'image' => null];
                }

                // La prima fotografia diventa sempre la copertina.
                $first = $order[0] ?? null;
                $offset = (int) ($car->images->max('position') ?? 0) + $car->images->count() + 1;
                foreach ($car->images as $i => $image) {
                    $key = (string) $image->id;
                    if ($key === $first || !in_array($key, $order, true)) {
                        $image->delete();
                    } else {
                        $image->update(['position' => $offset + $i]);
                    }
                }

                $car->update(['img' => $first === null ? null : $entries[$first]['path']]);

                // Conserva gli ID delle immagini già presenti quando possibile.
                foreach (array_slice($order, 1) as $i => $key) {
                    $entry = $entries[$key];
                    if ($entry['image']) {
                        $entry['image']->update(['position' => $i + 1]);
                    } else {
                        $car->images()->create([
                            'path' => $entry['path'],
                            'position' => $i + 1,
                        ]);
                    }
                }

                // Registra anche il riordino o la rimozione delle sole foto aggiuntive.
                $car->touch();

                return array_unique($removedPaths);
            });
        } catch (\Throwable $error) {
            Storage::disk('local')->delete($savedPaths);
            throw $error;
        }

        // I file fisici si cancellano dopo il commit, solo se non più utilizzati.
        $cleanupFailed = false;
        foreach ($removedPaths as $path) {
            try {
                $this->deleteUnusedFile($id, $path);
            } catch (\Throwable $error) {
                report($error);
                $cleanupFailed = true;
            }
        }

        $response = redirect()->route('admin.cars.photos', $id)
            ->with('success', 'Fotografie, ordine e copertina salvati correttamente!');

        if ($cleanupFailed) {
            $response->with('warning', 'Alcuni file rimossi dalla scheda non sono stati cancellati dal disco.');
        }

        return $response;
    }

    // CONVERSIONE NUOVE FOTO: WEBP, FORMATO 4:3, SENZA RITAGLI
    private function saveWebp(UploadedFile $photo, string $id, array &$savedPaths): string
    {
        if (!extension_loaded('gd') || !function_exists('imagewebp') || !(imagetypes() & IMG_WEBP)) {
            throw ValidationException::withMessages(['photos' => 'GD con supporto WebP non disponibile.']);
        }

        $sourcePath = $photo->getPathname();
        $info = @getimagesize($sourcePath);

        // Limite sui pixel decodificati, oltre ai 15 MB del file compresso.
        if (!$info || $info[0] < 1 || $info[1] < 1 || $info[0] * $info[1] > 50000000) {
            throw ValidationException::withMessages(['photos' => 'Fotografia non valida o superiore a 50 megapixel.']);
        }

        $orientation = 1;
        if ($info[2] === IMAGETYPE_JPEG && function_exists('exif_read_data')) {
            $exif = @exif_read_data($sourcePath);
            $orientation = (int) ($exif['Orientation'] ?? 1);
        }

        $source = null;
        $scaled = null;
        $rotated = null;
        $canvas = null;
        $tempPath = null;
        $stream = null;

        try {
            $source = match ($info[2]) {
                IMAGETYPE_JPEG => @imagecreatefromjpeg($sourcePath),
                IMAGETYPE_PNG => @imagecreatefrompng($sourcePath),
                IMAGETYPE_WEBP => @imagecreatefromwebp($sourcePath),
                default => false,
            };

            if (!$source) {
                throw ValidationException::withMessages(['photos' => 'Impossibile leggere una delle fotografie.']);
            }

            // Ridimensiona prima di ruotare per contenere l'uso di memoria.
            $swap = in_array($orientation, [5, 6, 7, 8], true);
            $width = $info[0];
            $height = $info[1];
            $scale = min(1, ($swap ? 1200 : 1600) / $width, ($swap ? 1600 : 1200) / $height);
            $w = max(1, (int) floor($width * $scale));
            $h = max(1, (int) floor($height * $scale));

            $scaled = imagecreatetruecolor($w, $h);
            if (!$scaled) {
                throw new \RuntimeException('Impossibile creare la fotografia ridimensionata.');
            }
            imagefill($scaled, 0, 0, imagecolorallocate($scaled, 255, 255, 255));
            imagealphablending($scaled, true);

            if (!imagecopyresampled($scaled, $source, 0, 0, 0, 0, $w, $h, $width, $height)) {
                throw new \RuntimeException('Ridimensionamento fotografia non riuscito.');
            }
            $source = null;

            // Corregge l'orientamento EXIF delle foto JPEG, se disponibile.
            if (in_array($orientation, [2, 5, 7], true)) {
                imageflip($scaled, IMG_FLIP_HORIZONTAL);
            } elseif ($orientation === 4) {
                imageflip($scaled, IMG_FLIP_VERTICAL);
            }

            $angle = match ($orientation) {
                3 => 180,
                5, 8 => 90,
                6, 7 => -90,
                default => 0,
            };
            if ($angle !== 0) {
                $rotated = imagerotate($scaled, $angle, imagecolorallocate($scaled, 255, 255, 255));
                if (!$rotated) {
                    throw new \RuntimeException('Rotazione fotografia non riuscita.');
                }
                $scaled = $rotated;
                $rotated = null;
            }

            // Cornice bianca 4:3: conserva tutta l'auto, senza deformare o ritagliare.
            $w = imagesx($scaled);
            $h = imagesy($scaled);
            $units = (int) ceil(max($w / 4, $h / 3));
            $canvasW = $units * 4;
            $canvasH = $units * 3;
            $canvas = imagecreatetruecolor($canvasW, $canvasH);
            if (!$canvas) {
                throw new \RuntimeException('Impossibile creare la cornice fotografica.');
            }
            imagefill($canvas, 0, 0, imagecolorallocate($canvas, 255, 255, 255));

            if (!imagecopy($canvas, $scaled, intdiv($canvasW - $w, 2), intdiv($canvasH - $h, 2), 0, 0, $w, $h)) {
                throw new \RuntimeException('Impossibile completare la fotografia.');
            }

            // WebP qualità 85. Verifica che il file sia realmente stato creato.
            $tempPath = tempnam(sys_get_temp_dir(), 'fn_photo_');
            if ($tempPath === false || !@imagewebp($canvas, $tempPath, 85)) {
                throw new \RuntimeException('Conversione WebP non riuscita.');
            }
            $output = @getimagesize($tempPath);
            if (!$output || $output[2] !== IMAGETYPE_WEBP || $output[0] !== $canvasW || $output[1] !== $canvasH) {
                throw new \RuntimeException('Il file WebP generato non è valido.');
            }

            $path = 'car-photos/' . $id . '/' . Str::uuid() . '.webp';
            $stream = fopen($tempPath, 'rb');
            if ($stream === false) {
                throw new \RuntimeException('Impossibile leggere il file WebP.');
            }
            // Registriamo il percorso prima della scrittura per ripulire anche un file parziale.
            $savedPaths[] = $path;
            if (!Storage::disk('local')->put($path, $stream)) {
                throw new \RuntimeException('Errore durante il salvataggio della fotografia.');
            }

            return $path;
        } finally {
            if (is_resource($stream)) {
                fclose($stream);
            }
            if (is_string($tempPath) && is_file($tempPath)) {
                @unlink($tempPath);
            }
        }
    }

    private function gallerySnapshot(Car $car): string
    {
        return hash('sha256', json_encode([
            $car->img,
            $car->images->map(fn ($image) => [$image->id, $image->path, $image->position])->all(),
        ], JSON_THROW_ON_ERROR));
    }

    // ELIMINAZIONE SINGOLA FOTOGRAFIA
    public function destroy(string $id, string $photo)
    {
        $path = DB::transaction(function () use ($id, $photo) {
            $car = Car::query()->lockForUpdate()->findOrFail($id);

            if ($photo === 'cover') {
                abort_if(!$car->img, 404);
                $path = $car->img;
                $next = $car->images()->orderBy('position')->orderBy('id')->first();

                // Se esistono altre foto, la prima diventa la nuova copertina.
                $car->update(['img' => $next?->path]);
                if ($next) {
                    $next->delete();
                }
            } else {
                $image = $car->images()->findOrFail($photo);
                $path = $image->path;
                $image->delete();
            }

            // Registra anche la rimozione di una fotografia non di copertina.
            $car->touch();

            return $path;
        });

        // Rimuoviamo il file solo dopo il salvataggio nel database.
        try {
            $this->deleteUnusedFile($id, $path);
        } catch (\Throwable $error) {
            report($error);

            return redirect()->route('admin.cars.photos', $id)
                ->with('warning', 'Fotografia rimossa dalla scheda, ma non dal disco.');
        }

        return redirect()->route('admin.cars.photos', $id)
            ->with('success', 'Fotografia eliminata correttamente!');
    }

    private function deleteUnusedFile(string $id, string $path): void
    {
        // Non cancellare immagini ancora utilizzate da altri record.
        if (Car::where('img', $path)->exists() || DB::table('car_images')->where('path', $path)->exists()) {
            return;
        }

        $filename = basename($path);

        if (!preg_match('/^[a-zA-Z0-9_-]+\.(jpg|jpeg|png|webp)$/i', $filename)) {
            return;
        }

        if ($path === 'car-photos/' . $id . '/' . $filename) {
            $disk = Storage::disk('local');
            if ($disk->exists($path) && !$disk->delete($path)) {
                throw new \RuntimeException('Impossibile eliminare il file.');
            }
        } elseif ($path === 'media/cars/' . $id . '/' . $filename) {
            $file = public_path($path);
            if (is_file($file) && !unlink($file)) {
                throw new \RuntimeException('Impossibile eliminare il file.');
            }
        }
    }
}