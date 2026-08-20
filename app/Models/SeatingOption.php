<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SeatingOption extends Model
{
    use HasFactory;
    public $table = 'seating_options';
    protected $guarded = ['id', 'created_at', 'updated_at'];
    public function restaurant()
    {
        return $this->belongsTo(Restaurant::class);
    }

}
