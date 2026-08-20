<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RestaurantCuisines extends Model
{
    use HasFactory;
    protected $table='restaurant_cuisines';
    protected $guarded=['id', 'created_at', 'updated_at'];
}
