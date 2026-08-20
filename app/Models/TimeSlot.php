<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TimeSlot extends Model
{
    use HasFactory;
    public $table = 'time_slots';
    protected $guarded = ['id','created_at','updated_at'];
}
