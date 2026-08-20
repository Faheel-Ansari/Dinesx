<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VirtualVideo extends Model
{
    use HasFactory;
    protected $table = 'virtual_video';
    protected $guarded = ['id', 'created_at', 'updated_at'];
}
