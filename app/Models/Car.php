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
        'km',
        'price',
        'color',
        'description',
        'offer_notes',
        'img',
        'available',

        // CARATTERISTICHE TECNICHE
        'fuel',
        'transmission',
        'registration_date',
        'engine_capacity',
        'power_kw',
        'euro_class',
        'body_type',
        'doors',
        'seats',
        'owners',
        'warranty_months',
        'drive_type',

    ];

    protected $casts = [
        'registration_date' => 'date',
        'available' => 'boolean',
    ];

    // RELAZIONE ONE TO MANY - FOTOGRAFIE
    public function images()
    {
        return $this->hasMany(CarImage::class);
    }

    // RELAZIONE MANY TO MANY - OPTIONAL
    public function options()
    {
        return $this->belongsToMany(Option::class);
    }
}