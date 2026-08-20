<?php

namespace App\Http\Controllers\Restaurant;

use App\Models\Restaurant;
use Illuminate\Http\Request;
use App\Models\RestaurantDishes;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class RestaurantDishesController extends Controller
{
    public function dishindex()
    {
        $role_id = Auth::user()->id;
        $restaurant = Restaurant::where('rest_role_id', $role_id)->first();
        $dishes = RestaurantDishes::where('role_id', $role_id)->where('rest_id', $restaurant->id)->paginate(15);
        return view('restaurant.popular-dishes.index', compact('dishes', 'role_id', 'restaurant'));
    }

    public function dishcreate()
    {
        $role_id = Auth::user()->id;
        $restaurant = Restaurant::where('rest_role_id', $role_id)->first();
        return view('restaurant.popular-dishes.create', compact('role_id', 'restaurant'));
    }

    public function dishstore(Request $request)
    {
        $request->validate([
            'dish_name' => 'required|string|max:255',
            'role_id' => 'required',
            'rest_id' => 'required',
        ]);
        RestaurantDishes::create([
            'dish_name' => $request->dish_name,
            'role_id' => $request->role_id,
            'rest_id' => $request->rest_id,
        ]);
        return redirect()->route('dish.index')->with('success', 'Dish Added Successfully');
    }

    public function dishedit($id)
    {
        $role_id = Auth::user()->id;
        $restaurant = Restaurant::where('rest_role_id', $role_id)->first();
        $dish = RestaurantDishes::find($id);
        return view('restaurant.popular-dishes.edit', compact('dish', 'role_id','restaurant'));
    }

    public function dishupdate(Request $request, $id)
    {
        $request->validate([
            'dish_name' => 'required|string|max:255',
        ]);
        $dish = RestaurantDishes::find($id);
        $dish->dish_name = $request->dish_name;
        $dish->save();
        return redirect()->route('dish.index')->with('success', 'Dish Update Successfully');
    }

    public function dishdestroy($id)
    {
        $dish = RestaurantDishes::findOrFail($id);
        $dish->delete();
        return redirect()->route('dish.index')->with('success', 'Dish Delete Successfully');
    }
}
