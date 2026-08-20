<?php

namespace App\Http\Controllers\Restaurant;

use App\Models\Restaurant;
use App\Models\RestaurantCuisines;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class RestaurantCuisinesController extends Controller
{
    public function cuisineindex()
    {
        $role_id = Auth::user()->id;
        $restaurant = Restaurant::where('rest_role_id', $role_id)->first();
        $cuisines = RestaurantCuisines::where('role_id', $role_id)->where('rest_id', $restaurant->id)->paginate(15);
        return view('restaurant.cuisines.index', compact('cuisines', 'role_id', 'restaurant'));
    }

    public function cuisinecreate()
    {
        $role_id = Auth::user()->id;
        $restaurant = Restaurant::where('rest_role_id', $role_id)->first();
        return view('restaurant.cuisines.create', compact('role_id', 'restaurant'));
    }

    public function cuisinestore(Request $request)
    {
        $request->validate([
            'cuisine_name' => 'required|string|max:255',
            'role_id' => 'required',
            'rest_id' => 'required',
        ]);
        RestaurantCuisines::create([
            'cuisine_name' => $request->cuisine_name,
            'role_id' => $request->role_id,
            'rest_id' => $request->rest_id,
        ]);
        return redirect()->route('cuisine.index')->with('success', 'Cuisine Added Successfully');
    }

    public function cuisineedit($id)
    {
        $role_id = Auth::user()->id;
        $restaurant = Restaurant::where('rest_role_id', $role_id)->first();
        $cuisine = RestaurantCuisines::find($id);
        return view('restaurant.cuisines.edit', compact('cuisine', 'role_id', 'restaurant'));
    }

    public function cuisineupdate(Request $request, $id)
    {
        $request->validate([
            'cuisine_name' => 'required|string|max:255',
        ]);
        $cuisine = RestaurantCuisines::find($id);
        $cuisine->cuisine_name = $request->cuisine_name;
        $cuisine->save();
        return redirect()->route('cuisine.index')->with('success', 'Cuisine Update Successfully');
    }

    public function cuisinedestroy($id)
    {
        $cuisine = RestaurantCuisines::findOrFail($id);
        $cuisine->delete();
        return redirect()->route('cuisine.index')->with('success', 'Cuisine Delete Successfully');
    }
}
