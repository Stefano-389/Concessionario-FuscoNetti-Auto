<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Car;

class DashboardController extends Controller
{
    public function index()
    {
        // STATISTICHE AUTOMOBILI
        $totalCars = Car::count();
        $publishedCars = Car::where('available', true)->count();
        $draftCars = Car::where('available', false)->count();

        // VETTURE SENZA COPERTINA E SENZA FOTO AGGIUNTIVE
        $withoutPhotos = Car::where(function ($query) {
            $query->whereNull('img')->orWhere('img', '');
        })->doesntHave('images');

        $carsWithoutPhotos = (clone $withoutPhotos)->count();
        $missingPhotosCars = (clone $withoutPhotos)->orderByDesc('id')->limit(5)->get();

        // ULTIMI INSERIMENTI
        $recentCars = Car::orderByDesc('id')->limit(5)->get();

        return view('admin.dashboard', compact(
            'totalCars',
            'publishedCars',
            'draftCars',
            'carsWithoutPhotos',
            'missingPhotosCars',
            'recentCars'
        ));
    }
}