<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MainWebImage extends Model
{
    use HasFactory;
    protected $table = 'main_web_image';
    protected $guarded = ['id', 'created_at', 'updated_at'];
}
