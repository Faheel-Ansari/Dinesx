<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Restaurant extends Model
{
    use HasFactory;

    protected $table = 'restaurant';
    protected $guarded = ['id', 'created_at', 'updated_at'];
    public function ratings_and_reviews()
    {
        return $this->hasMany(RatingAndReview::class, 'rest_id', 'id'); // Adjust the foreign key as necessary
    }
    public function seatingOptions()
    {
        return $this->hasMany(SeatingOption::class); // Assuming seating options are stored in a separate table
    }

}
