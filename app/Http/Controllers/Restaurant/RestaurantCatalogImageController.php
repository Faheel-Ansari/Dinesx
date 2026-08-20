<?php

namespace App\Http\Controllers\Restaurant;

use App\Models\Catalog_image;
use App\Models\Restaurant;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class RestaurantCatalogImageController extends Controller
{
    public function catalogindex()
    {
        $role_id = Auth::user();
        $id = $role_id->id;
        $restaurant = Restaurant::where('rest_role_id', $id)->first();
        $catalog_images = '';
        if ($restaurant) {
        $catalog_images = Catalog_image::where('role_id', $id)
                                        ->where('rest_id', $restaurant->id)
                                        ->get();
        }
        return view('restaurant.catalog_images.index', compact('restaurant', 'id', 'catalog_images'));
    }

    // Show form to create a new restaurant
    public function catalogcreate()
    {
        $role_id = Auth::user();
        $id = $role_id->id;
        $restaurant = Restaurant::where('rest_role_id', $id)->first();

        return view('restaurant.catalog_images.create', compact('restaurant', 'id'));
    }

    // Store a new restaurant
    public function catalogstore(Request $request)
    {
        $request->validate([
            'rest_id' => 'required',
            'role_id' => 'required',
            'catalog_img' => 'required|mimes:png,jpg,jpeg',
        ]);
        $filename = '';
        if ($request->file('catalog_img')) {
            $file = $request->file('catalog_img');
            $filename = date('YmdHi') . $file->getClientOriginalName();
            $file->move(public_path('uploads/restaurant_img'), $filename);
        }
        Catalog_image::create([
            'role_id' => $request->role_id,
            'rest_id' => $request->rest_id,
            'catalog_img' => $filename,
        ]);
        return redirect()->route('catalog.image.index')->with('success', 'Image added successfully');
    }

    public function catalogedit($id)
    {
        $role = Auth::user();
        $role_id = $role->id;
        $restaurant = Restaurant::where('rest_role_id', $role_id)->first();
        $catalog_image = Catalog_image::where('id', $id)
                                    ->where('role_id', $role_id)
                                    ->where('rest_id', $restaurant->id)
                                    ->first();

        return view('restaurant.catalog_images.edit', compact('restaurant', 'role_id', 'catalog_image'));
    }

    // Update a restaurant
    public function catalogupdate(Request $request, $id)
    {
        $catalog_image = Catalog_image::find($id);
        $filename = '';
        if ($request->file('catalog_img')) {
            $file = $request->file('catalog_img');
            @unlink(public_path('uploads/restaurant_img/' . $catalog_image->catalog_img));
            $filename = date('YmdHi') . $file->getClientOriginalName();
            $file->move(public_path('uploads/restaurant_img'), $filename);
        }
        if ($request->file('catalog_img')) {
            $catalog_image->catalog_img = $filename;
        }
        $catalog_image->save();

        return redirect()->route('catalog.image.index')->with('success', 'Catalog update successfully');
    }
    public function catalogdestroy($id)
    {
        $catalog_img = Catalog_image::find($id);
        @unlink(public_path('uploads/restaurant_img/' . $catalog_img->catalog_img));
        $catalog_img->delete();
        return redirect()->route('catalog.image.index')->with('success', 'Images delete Successfully');
    }
}
