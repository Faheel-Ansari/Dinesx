<?php

namespace App\Http\Controllers\Restaurant;

use App\Models\SeatingOption;
use Carbon\Carbon;
use App\Models\seatingSlot;
use App\Models\Restaurant;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class RestaurantSeatingOptionController extends Controller
{
    public function seatingIndex()
    {
        $role_id = Auth::user()->id;
        $restaurant = Restaurant::where('rest_role_id', $role_id)->first();
        $seating_options = '';
        if ($restaurant) {
            $seating_options = SeatingOption::where('rest_id', $restaurant->id)->get();
        }
        return view('restaurant.seating_options.index', compact('role_id', 'seating_options', 'restaurant'));
    }

    // Show form to create a new restaurant
    public function seatingCreate()
    {
        $role_id = Auth::user()->id;
        $restaurant = Restaurant::where('rest_role_id', $role_id)->first();
        return view('restaurant.seating_options.create', compact('role_id', 'restaurant'));
    }

    // Store a new restaurant
    public function seatingStore(Request $request)
    {
        // return $request;
        $request->validate([
            'rest_name' => 'required|string|max:255',
            'role_id' => 'required',
            'rest_id' => 'required',
            'seating_option' => 'required',
            'price' => 'required',
        ]);
        SeatingOption::create([
            'rest_name' => $request->rest_name,
            'role_id' => $request->role_id,
            'rest_id' => $request->rest_id,
            'price' => $request->price,
            'seating_option' => $request->input('seating_option', 'standard'),
        ]);
        return redirect()->route('seating.index')->with('success', 'Seating Option Added Successfully');
    }



    // Show form to edit a restaurant
    public function seatingEdit($id)
    {
        $role_id = Auth::user()->id;
        $restaurant = Restaurant::where('rest_role_id', $role_id)->first();
        $seating_option = SeatingOption::find($id);
        return view('restaurant.seating_options.edit', compact('role_id', 'seating_option', 'restaurant'));
    }

    // Update a restaurant
    public function seatingUpdate(Request $request, $id)
    { // return $request;
        $request->validate([
            'rest_name' => 'required|string|max:255',
            'role_id' => 'required',
            'rest_id' => 'required',
            'seating_option' => 'required',
            'price' => 'required',
        ]);

        $seating_option = SeatingOption::find($id);
        $seating_option->rest_id = $request->rest_id;
        $seating_option->role_id = $request->role_id;
        $seating_option->rest_name = $request->rest_name;
        $seating_option->price = $request->price;
        $seating_option->seating_option = $request->seating_option;
        $seating_option->save();

        return redirect()->route('seating.index')->with('success', 'Seating Option Update Successfully');
    }

    // Delete a restaurant
    public function seatingDestroy($id)
    {
        $seating_option = SeatingOption::findOrFail($id);
        $seating_option->delete();
        return redirect()->route('seating.index')->with('success', 'Seating Option Delete Successfully');
    }
}
