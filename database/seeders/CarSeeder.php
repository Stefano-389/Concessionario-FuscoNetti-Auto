<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Car;

class CarSeeder extends Seeder
{
    public function run(): void
    {
        $cars = [
            [
                'brand' => 'Fiat',
                'model' => '500',
                'version' => 'Lounge',
                'fuel' => 'Benzina',
                'transmission' => 'Manuale',
                'year' => 2020,
                'km' => 45000,
                'price' => 10900,
                'color' => 'Bianco',
                'description' => 'City car compatta e versatile.',
            ],
            [
                'brand' => 'Volkswagen',
                'model' => 'Golf',
                'version' => 'Life',
                'fuel' => 'Diesel',
                'transmission' => 'Manuale',
                'year' => 2022,
                'km' => 38000,
                'price' => 21900,
                'color' => 'Grigio',
                'description' => 'Comfort e praticità per ogni viaggio.',
            ],
            [
                'brand' => 'Audi',
                'model' => 'A3',
                'version' => 'S Line',
                'fuel' => 'Diesel',
                'transmission' => 'Automatico',
                'year' => 2022,
                'km' => 42000,
                'price' => 24900,
                'color' => 'Nero',
                'description' => 'Eleganza e carattere sportivo.',
            ],
            [
                'brand' => 'BMW',
                'model' => 'Serie 1',
                'version' => 'M Sport',
                'fuel' => 'Benzina',
                'transmission' => 'Automatico',
                'year' => 2023,
                'km' => 29000,
                'price' => 26900,
                'color' => 'Blu',
                'description' => 'Design sportivo e piacere di guida.',
            ],
            [
                'brand' => 'Alfa Romeo',
                'model' => 'Giulietta',
                'version' => 'Super',
                'fuel' => 'Diesel',
                'transmission' => 'Manuale',
                'year' => 2019,
                'km' => 75000,
                'price' => 13900,
                'color' => 'Rosso',
                'description' => 'Stile italiano e carattere deciso.',
            ],
            [
                'brand' => 'Dacia',
                'model' => 'Sandero',
                'version' => 'Stepway',
                'fuel' => 'GPL',
                'transmission' => 'Manuale',
                'year' => 2023,
                'km' => 21000,
                'price' => 14900,
                'color' => 'Grigio',
                'description' => 'Pratica ed economica nei consumi.',
            ],
            [
                'brand' => 'Toyota',
                'model' => 'Yaris',
                'version' => 'Hybrid',
                'fuel' => 'Ibrida',
                'transmission' => 'Automatico',
                'year' => 2023,
                'km' => 18000,
                'price' => 18900,
                'color' => 'Bianco',
                'description' => 'Tecnologia ibrida ideale per la città.',
            ],
            [
                'brand' => 'Tesla',
                'model' => 'Model 3',
                'version' => 'Long Range',
                'fuel' => 'Elettrica',
                'transmission' => 'Automatico',
                'year' => 2023,
                'km' => 32000,
                'price' => 32900,
                'color' => 'Bianco',
                'description' => 'Mobilità elettrica e tecnologia.',
            ],
            [
                'brand' => 'Jeep',
                'model' => 'Renegade',
                'version' => 'Limited',
                'fuel' => 'Benzina',
                'transmission' => 'Manuale',
                'year' => 2021,
                'km' => 49000,
                'price' => 19900,
                'color' => 'Nero',
                'description' => 'SUV compatto dallo stile inconfondibile.',
            ],
            [
                'brand' => 'Renault',
                'model' => 'Clio',
                'version' => 'Techno',
                'fuel' => 'GPL',
                'transmission' => 'Manuale',
                'year' => 2023,
                'km' => 24000,
                'price' => 15900,
                'color' => 'Blu',
                'description' => 'Moderna, pratica ed efficiente.',
            ],
            [
                'brand' => 'BMW',
                'model' => 'Serie 1',
                'version' => '118i MSport',
                'fuel' => 'Benzina',
                'transmission' => 'Automatico',
                'year' => 2022,
                'km' => 38000,
                'price' => 26500,
                'color' => 'Bianco',
                'description' => 'Sportiva, agile e ricca di tecnologia.',
            ],
            [
                'brand' => 'BMW',
                'model' => 'X1',
                'version' => 'sDrive18d xLine',
                'fuel' => 'Diesel',
                'transmission' => 'Automatico',
                'year' => 2021,
                'km' => 54000,
                'price' => 28900,
                'color' => 'Nero',
                'description' => 'SUV compatto, spazioso e ideale per i lunghi viaggi.',
            ],
            [
                'brand' => 'BMW',
                'model' => 'Serie 3',
                'version' => '320d Touring Business Advantage',
                'fuel' => 'Diesel',
                'transmission' => 'Automatico',
                'year' => 2020,
                'km' => 68000,
                'price' => 27400,
                'color' => 'Grigio',
                'description' => 'Elegante, confortevole e dai consumi contenuti.',
            ],


        ];
        

        foreach ($cars as $car) {
            Car::create($car);
        }
    }
}