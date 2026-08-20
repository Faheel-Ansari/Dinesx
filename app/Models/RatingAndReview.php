<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RatingAndReview extends Model
{
    use HasFactory;
    public $table = 'ratings_and_reviews';
    protected $guarded = ['id', 'created_at', 'updated_at'];
}
