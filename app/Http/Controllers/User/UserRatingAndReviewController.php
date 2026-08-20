<?php

namespace App\Http\Controllers\User;

use App\Models\User;
use App\Models\Booking;
use Illuminate\Http\Request;
use App\Models\RatingAndReview;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class UserRatingAndReviewController extends Controller
{
    public function rating(Request $request)
    {
        $existingReview = RatingAndReview::where('book_id', $request->book_id)
            ->where('user_id', $request->user_id)
            ->first();

        if ($existingReview) {
            $existingReview->rating = $request->rating;
            $existingReview->comment = $request->comment;
            $existingReview->save();
        } else {
            RatingAndReview::create([
                'user_id' => $request->user_id,
                'rest_id' => $request->rest_id,
                'book_id' => $request->book_id,
                'rating' => $request->rating,
                'comment' => $request->comment,
            ]);
        }
        return redirect(route('user.dashboard.index'));
    }
}
