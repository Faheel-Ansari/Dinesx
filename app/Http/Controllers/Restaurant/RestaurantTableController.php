<?php

namespace App\Http\Controllers\Restaurant;

use App\Models\StructureImage;
use App\Models\Table;
use App\Models\Restaurant;
use App\Models\TimeSlot;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class RestaurantTableController extends Controller
{
    public function index()
    {
        $role_id = Auth::user()->id;
        $tables = Table::where('tables.role_id', $role_id)->paginate(15);
        $restaurant = Restaurant::where('rest_role_id', $role_id)->first();
        return view('restaurant.tables.index', compact('tables', 'role_id', 'restaurant'));
    }

    // Show form to create a new restaurant
    public function create()
    {
        $role_id = Auth::user()->id;
        $restaurant = Restaurant::where('rest_role_id', $role_id)->first();
        return view('restaurant.tables.create', compact('role_id', 'restaurant'));
    }

    // Store a new restaurant
    public function store(Request $request)
    {
        $request->validate([
            'table_name' => 'required|string|max:255',
            'role_id' => 'required',
            'rest_id' => 'required',
        ]);
        Table::create([
            'table_name' => $request->table_name,
            'role_id' => $request->role_id,
            'rest_id' => $request->rest_id,
        ]);
        return redirect()->route('table.index')->with('success', 'Table Added Successfully');
    }

    // Show form to edit a restaurant
    public function edit($id)
    {
        $role_id = Auth::user()->id;
        $table = Table::find($id);
        return view('restaurant.tables.edit', compact('table', 'role_id'));
    }

    // Update a restaurant
    public function update(Request $request, $id)
    {
        $request->validate([
            'table_name' => 'required|string|max:255',
        ]);
        $table = Table::find($id);
        $table->table_name = $request->table_name;
        $table->save();
        return redirect()->route('table.index')->with('success', 'Table Update Successfully');
    }

    // Delete a restaurant
    public function destroy($id)
    {
        $table = Table::findOrFail($id);
        @unlink(public_path('uploads/restaurant_img/' . $table->table_img));
        $table->delete();
        return redirect()->route('table.index')->with('success', 'Table Delete Successfully');
    }
}