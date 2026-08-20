<?php

namespace App\Http\Controllers\Restaurant;

use Carbon\Carbon;
use App\Models\TimeSlot;
use App\Models\Restaurant;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class RestaurantTimeSlotController extends Controller
{
    public function timeIndex()
    {
        $role_id = Auth::user()->id;
        $restaurant = Restaurant::where('rest_role_id', $role_id)->first();
        $timeSlots = '';
        if ($restaurant) {
        $timeSlots = TimeSlot::where('role_id', $role_id)
            ->where('rest_id', $restaurant->id)
            ->paginate(10);
        }
        return view('restaurant.time_slots.index', compact('role_id', 'timeSlots', 'restaurant'));
    }

    // Show form to create a new restaurant
    public function timeCreate()
    {
        $role_id = Auth::user()->id;
        $restaurant = Restaurant::where('rest_role_id', $role_id)->first();
        return view('restaurant.time_slots.create', compact('role_id', 'restaurant'));
    }

    // Store a new restaurant
    public function timeStore(Request $request)
    {
        // return $request;
        $request->validate([
            'rest_name' => 'required|string|max:255',
            'role_id' => 'required',
            'rest_id' => 'required',
            'time_slot' => 'required',
        ]);
        TimeSlot::create([
            'rest_name' => $request->rest_name,
            'role_id' => $request->role_id,
            'rest_id' => $request->rest_id,
            'time_slot' => $request->time_slot,
        ]);
        return redirect()->route('time.index')->with('success', 'Time Added Successfully');
    }



    // Show form to edit a restaurant
    public function timeEdit($id)
    {
        $role_id = Auth::user()->id;
        $restaurant = Restaurant::where('rest_role_id', $role_id)->first();
        $timeSlot = TimeSlot::find($id);
        return view('restaurant.time_slots.edit', compact('role_id', 'timeSlot', 'restaurant'));
    }

    // Update a restaurant
    public function timeUpdate(Request $request, $id)
    { // return $request;
        $request->validate([
            'rest_name' => 'required|string|max:255',
            'role_id' => 'required',
            'rest_id' => 'required',
            'time_slot' => 'required',
        ]);
        $formattedTime = Carbon::parse($request->time_slot)->format('g:i A');

        $timeSlot = TimeSlot::find($id);
        $timeSlot->rest_id = $request->rest_id;
        $timeSlot->role_id = $request->role_id;
        $timeSlot->rest_name = $request->rest_name;
        $timeSlot->time_slot = $formattedTime;
        $timeSlot->save();

        return redirect()->route('time.index')->with('success', 'Time Update Successfully');
    }

    // Delete a restaurant
    public function timeDestroy($id)
    {
        $timeSlot = TimeSlot::findOrFail($id);
        $timeSlot->delete();
        return redirect()->route('time.index')->with('success', 'Time Delete Successfully');
    }
}
