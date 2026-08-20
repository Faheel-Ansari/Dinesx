<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StructureImage extends Model
{
    use HasFactory;
    protected $table = 'sturcture_image';
    protected $guarded = ['id','created_at','updated_at'];
}
