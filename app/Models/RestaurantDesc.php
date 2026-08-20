<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RestaurantDesc extends Model
{
    use HasFactory;
    protected $table = 'restaurant_desc';
    protected $guarded = ['id','created_at','updated_at'];
}
