<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Catalog_image extends Model
{
    use HasFactory;
    protected $table = 'catalog_images';
    protected $guarded = ['id', 'created_at', 'updated_at'];
}
