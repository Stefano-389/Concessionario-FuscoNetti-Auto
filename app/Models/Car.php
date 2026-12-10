<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Car extends Model
{
    protected $fillable = [

        // DATI PRINCIPALI
        'brand',
        'model',
        'version',
        'vehicle_condition',
        'year',
        'registration_date',
        'km',
        'price',

        // CARATTERISTICHE TECNICHE
        'fuel',
        'transmission',
        'body_type',
        'engine_capacity',
        'power_kw',
        'euro_class',
        'drive_type',
        'doors',
        'seats',
        'color',
        'owners',
        'warranty_months',

        // DESCRIZIONI
        'description',
        'offer_notes',

        // IMMAGINI E DISPONIBILITÀ
        'img',
        'available',

        // VALUTAZIONE DEL PREZZO
        'price_rating_visible',
        'price_rating_ranges',

    ];

    protected $casts = [

        'registration_date' => 'date',
        'available' => 'boolean',
        'price_rating_visible' => 'boolean',
        'price_rating_ranges' => 'array',

    ];

    // RELAZIONE CON LE FOTOGRAFIE
    public function images()
    {
        return $this->hasMany(CarImage::class);
    }

    // RELAZIONE CON GLI OPTIONAL
    public function options()
    {
        return $this->belongsToMany(Option::class);
    }
}