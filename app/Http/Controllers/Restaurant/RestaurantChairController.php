<?php

namespace App\Http\Controllers\Restaurant;

use App\Models\Chair;
use App\Models\Table;
use App\Models\Restaurant;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class RestaurantChairController extends Controller
{
    // Show list of all restaurants
    // public function index()
    // {
    //     $role_id = Auth::user()->id;
    //     // return $role_id;
    //     $chairs = Chair::where('rest_id', $role_id)->paginate(5);
    //     $tables = Table::where('rest_id', $role_id)->get();
    //     $restaurant = Restaurant::where('rest_role_id', $role_id)->first();

    //     return view('restaurant.chairs.index', compact('chairs', 'role_id', 'restaurant', 'tables'));
    // }

    // // Show form to create a new restaurant
    // public function create()
    // {
    //     $role_id = Auth::user()->id;
    //     $restaurant = Restaurant::where('rest_role_id', $role_id)->first();
    //     $tables = Table::where('rest_id', $role_id)->get();

    //     return view('restaurant.chairs.create', compact('role_id', 'restaurant', 'tables'));
    // }

    // // Store a new restaurant
    // public function store(Request $request)
    // {
    //     // return $request;
    //     $request->validate([
    //         'table_name' => 'required|string|max:255',
    //         'no_chair' => 'required',
    //         'rest_id' => 'required',
    //     ]);
    //     $table_name = $request->table_name;
    //     $role_id = Auth::user()->id;
    //     $tableData = Table::where('rest_id', $role_id)
    //         ->where('table_name', $table_name)
    //         ->first();

    //     Chair::create([
    //         'table_name' => $table_name,
    //         'table_type' => $tableData->table_type,
    //         'table_category' => $tableData->table_category,
    //         'table_status' => $tableData->table_status,
    //         'table_id' => $tableData->id,
    //         'rest_id' => $request->rest_id,
    //         'no_chairs' => $request->no_chair,
    //     ]);
    //     return redirect()->route('chair.index')->with('success', 'Table Added Successfully');
    // }



    // // Show form to edit a restaurant
    // public function edit($id)
    // {
    //     $chair = Chair::find($id);
    //     $role_id = Auth::user()->id;
    //     $restaurant = Restaurant::where('rest_role_id', $role_id)->first();
    //     $tables = Table::where('rest_id', $role_id)->get();

    //     return view('restaurant.chairs.edit', compact('chair', 'role_id', 'restaurant', 'tables'));
    // }

    // // Update a restaurant
    // public function update(Request $request, $id)
    // {
    //     // return $request;
    //     $request->validate([
    //         'table_name' => 'required|string|max:255',
    //         'no_chair' => 'required',
    //         'rest_id' => 'required',
    //     ]);
    //     $table_name = $request->table_name;
    //     $role_id = Auth::user()->id;
    //     $tableData = Table::where('rest_id', $role_id)
    //         ->where('table_name', $table_name)
    //         ->first();
    //     // return $tableData;
    //     $chair = Chair::find($id);

    //     $chair->table_name = $table_name;
    //     $chair->table_type = $tableData->table_type;
    //     $chair->table_id = $tableData->id;
    //     $chair->table_category = $tableData->table_category;
    //     $chair->table_status = $tableData->table_status;
    //     $chair->rest_id = $request->rest_id;
    //     $chair->no_chairs = $request->no_chair;




    //     $chair->save();
    //     return redirect()->route('chair.index')->with('success', 'Table Added Successfully');
    // }

    // // Delete a restaurant
    // public function destroy($id)
    // {
    //     $chair = Chair::findOrFail($id);
    //     $chair->delete();

    //     return redirect()->route('chair.index')->with('success', 'Table Delete Successfully');
    //     ;
    // }

    // public function Search(Request $request)
    // {
    //     $record = $request->get('search');
    //     $Restaurants = Restaurant::where('name', 'LIKE', "%" . $record . "%")->paginate(15);

    //     return view('admin.restaurants.view', compact('Restaurants'));
    //     // return $Restaurants;
    // }
}
