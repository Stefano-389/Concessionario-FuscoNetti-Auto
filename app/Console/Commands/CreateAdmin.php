<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class CreateAdmin extends Command
{
    protected $signature = 'admin:create';

    protected $description = 'Crea un account amministratore';

    public function handle(): int
    {
        $name = trim((string) $this->ask('Nome amministratore'));
        $email = trim((string) $this->ask('Indirizzo email'));

        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {

            $this->error('Nome o email non validi.');

            return self::FAILURE;
        }

        if (User::where('email', $email)->exists()) {

            $this->error('Questa email è già registrata.');

            return self::FAILURE;
        }

        $password = $this->secret('Password', false);
        $confirmation = $this->secret('Conferma password', false);

        if (strlen((string) $password) < 15 || strlen($password) > 72) {

            $this->error('La password deve avere almeno 15 caratteri e massimo 72 byte.');

            return self::FAILURE;
        }

        if ($password !== $confirmation) {

            $this->error('Le password non coincidono.');

            return self::FAILURE;
        }

        $user = new User();

        $user->name = $name;
        $user->email = $email;
        $user->password = Hash::make($password);
        $user->is_admin = true;

        $user->save();

        $this->info('Amministratore creato correttamente!');

        return self::SUCCESS;
    }
}