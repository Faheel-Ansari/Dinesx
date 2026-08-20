<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Stationary extends Model
{
    use HasFactory;

    protected $table='s_brand';
    protected $guarded=['id', 'created_at', 'updated_at'];

    public function brand()
    {
        return $this->hasMany(StationaryProducts::class, 's_brand_id');
    }
}
