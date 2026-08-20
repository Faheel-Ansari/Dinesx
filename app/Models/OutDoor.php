<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OutDoor extends Model
{
    use HasFactory;
    public $table = 'outdoor';
    protected $guarded = ['id','created_at','updated_at'];
}
