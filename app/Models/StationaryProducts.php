<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class StationaryProducts extends Model
{
    use HasFactory;
    protected $table='s_products';
        protected $guarded=['id','created_at','updated_at'];


        public function Product()
        {
            return $this->belongsTo(Stationary::class,'s_brand_id');
        }
}
