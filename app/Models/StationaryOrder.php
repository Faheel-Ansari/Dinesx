<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StationaryOrder extends Model
{
    use HasFactory;
    protected $table= 'st_orders';
    protected $guarded=['id', 'created_at', 'updated_at'];

}
