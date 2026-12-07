<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Car extends Model
{
    protected $fillable = [
        'brand',
        'model',
        'version',
        'fuel',
        'transmission',
        'year',
        'km',
        'price',
        'color',
        'description',
        'img',
        'available',
    ];

    public function images()
    {
        return $this->hasMany(CarImage::class);
    }
}
