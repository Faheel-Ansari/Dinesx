<?php

namespace App\Http\Controllers\Restaurant;

use App\Models\Restaurant;
use App\Models\RestaurantMenu;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class RestaurantMenuController extends Controller
{
    public function menuindex()
    {
        $role_id = Auth::user();
        $id = $role_id->id;
        $restaurant = Restaurant::where('rest_role_id', $id)->first();
        $menu_images = RestaurantMenu::where('role_id', $id)
            ->where('rest_id', $restaurant->id)
            ->paginate(10);
        return view('restaurant.menu.index', compact('restaurant', 'id', 'menu_images'));
    }

    // Show form to create a new restaurant
    public function menucreate()
    {
        $role_id = Auth::user();
        $id = $role_id->id;
        $restaurant = Restaurant::where('rest_role_id', $id)->first();
        return view('restaurant.menu.create', compact('restaurant', 'id'));
    }

    // Store a new restaurant
    public function menustore(Request $request)
    {
        $request->validate([
            'rest_id' => 'required',
            'role_id' => 'required',
            'menu_img' => 'required|mimes:png,jpg,jpeg'
        ]);
        $filename = '';
        if ($request->file('menu_img')) {
            $file = $request->file('menu_img');
            $filename = date('YmdHi') . $file->getClientOriginalName();
            $file->move(public_path('uploads/restaurant_img'), $filename);
        }
        RestaurantMenu::create([
            'role_id' => $request->role_id,
            'rest_id' => $request->rest_id,
            'menu_img' => $filename
        ]);
        return redirect()->route('menu.index')->with('success', 'Image added successfully');
    }

    public function menuedit($id)
    {
        $role = Auth::user();
        $role_id = $role->id;
        $restaurant = Restaurant::where('rest_role_id', $role_id)->first();
        $menu_image = RestaurantMenu::where('id', $id)
            ->where('role_id', $role_id)
            ->where('rest_id', $restaurant->id)
            ->first();
        return view('restaurant.menu.edit', compact('restaurant', 'role_id', 'menu_image'));
    }

    // Update a restaurant
    public function menuupdate(Request $request, $id)
    {
        $menu_image = RestaurantMenu::find($id);
        $filename = '';
        if ($request->file('menu_img')) {
            $file = $request->file('menu_img');
            @unlink(public_path('uploads/restaurant_img/' . $menu_image->menu_img));
            $filename = date('YmdHi') . $file->getClientOriginalName();
            $file->move(public_path('uploads/restaurant_img'), $filename);
        }
        if ($request->file('menu_img')) {
            $menu_image->menu_img = $filename;
        }
        $menu_image->save();
        return redirect()->route('menu.index')->with('success', 'Menu update successfully');
    }
    public function menudestroy($id)
    {
        $menu_img = RestaurantMenu::find($id);
        @unlink(public_path('uploads/restaurant_img/' . $menu_img->menu_img));
        $menu_img->delete();
        return redirect()->route('menu.index')->with('success', 'Images delete Successfully');
    }
}
