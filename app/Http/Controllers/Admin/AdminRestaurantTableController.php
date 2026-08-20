<?php

namespace App\Http\Controllers\Admin;

use App\Models\Table;
use App\Models\Restaurant;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class AdminRestaurantTableController extends Controller
{
    public function create($id)
    {
        $restaurant = Restaurant::where('id', $id)->first();
        $tables = Table::where('rest_id', $restaurant->id)->where('role_id', $restaurant->rest_role_id)->get();
        return view('admin.tables.create_' . $restaurant->id, compact('restaurant', 'tables', ));
    }
    public function lowerfloor($id)
    {
        $restaurant = Restaurant::where('id', $id)->first();
        return view('admin.tables.lowerfloor_' . $restaurant->id, compact('restaurant'));
    }
    public function rooftop($id)
    {
        $restaurant = Restaurant::where('id', $id)->first();
        return view('admin.tables.rooftop_' . $restaurant->id, compact('restaurant'));
    }
    public function outdoor($id)
    {
        $restaurant = Restaurant::where('id', $id)->first();
        return view('admin.tables.outdoor_' . $restaurant->id, compact('restaurant'));
    }
}
