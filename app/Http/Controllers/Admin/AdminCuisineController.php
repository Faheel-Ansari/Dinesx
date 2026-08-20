<?php

namespace App\Http\Controllers\Admin;

use App\Models\Cuisine;
use App\Models\CityWidget;
use App\Models\Restaurant;
use App\Models\ExploreMore;
use App\Models\MainWebImage;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class AdminCuisineController extends Controller
{
    // Show list of all restaurants
    public function index()
    {
        $cuisines = Cuisine::orderby('id', 'asc')->paginate(15);
        // return $cuisines;
        return view('admin.cuisines.index', compact('cuisines'));
    }

    // Show form to create a new restaurant
    public function create()
    {
        return view('admin.cuisines.create');
    }

    // Store a new restaurant
    public function store(Request $request)
    {
        $request->validate([
            'cuisine_name' => 'required|string|max:255',
            'cuisine_img' => 'required|mimes:jpg,jpeg,png',
        ]);
        $filename = '';
        if ($request->hasFile('cuisine_img')) {
            $file = $request->file('cuisine_img');
            $filename = date('YmdHi') . $file->getClientOriginalName();
            $file->move(public_path('uploads/admin_images'), $filename);
        }

        Cuisine::create([
            'cuisine_name' => $request->cuisine_name,
            'cuisine_img' => $filename,
        ]);
        return redirect()->route('admin.cuisine.index')->with('success', 'cuisine Added Successfully');
    }

    // Show form to edit a cuisine
    public function edit($id)
    {
        $cuisine = Cuisine::findOrFail($id);
        return view('admin.cuisines.edit', compact('cuisine'));
    }

    // Update a restaurant
    public function update(Request $request, $id)
    {
        $request->validate([
            'cuisine_name' => 'required|string|max:255',
            'cuisine_img' => 'required|mimes:jpg,jpeg,png',
        ]);

        $cuisine = Cuisine::findOrFail($id);

        $filename = '';
        if ($request->hasFile('cuisine_img')) {
            $file = $request->file('cuisine_img');
            @unlink(public_path('uploads/admin_images/' . $cuisine->cuisine_img));
            $filename = date('YmdHi') . $file->getClientOriginalName();
            $file->move(public_path('uploads/admin_images'), $filename);
        }
        if ($request->hasFile('cuisine_img')) {
            $cuisine->cuisine_img = $filename;
        }
        $cuisine->cuisine_name = $request->cuisine_name;
        $cuisine->save();

        return redirect()->route('admin.cuisine.index')->with('success', 'cuisine Update Successfully');
    }

    // Delete a restaurant
    public function destroy($id)
    {
        $cuisine = Cuisine::findOrFail($id);
        $cuisine->delete();

        return redirect()->route('admin.cuisine.index')->with('success', 'cuisine Delete Successfully');
    }

    public function Search(Request $request)
    {
        $record = $request->get('search');
        $Restaurants = Restaurant::where('name', 'LIKE', "%" . $record . "%")->paginate(15);

        return view('admin.restaurants.view', compact('Restaurants'));
        // return $Restaurants;
    }
    public function exploreindex()
    {
        $explore_more = ExploreMore::orderby('id', 'asc')->paginate(15);
        return view('admin.exploremore.index', compact('explore_more'));
    }

    // Show form to create a new restaurant
    public function explorecreate()
    {
        return view('admin.exploremore.create');
    }

    // Store a new restaurant
    public function explorestore(Request $request)
    {
        $request->validate([
            'explore_more_name' => 'required|string|max:255',
            'explore_more_img' => 'required|mimes:jpg,jpeg,png',
        ]);
        $filename = '';
        if ($request->hasFile('explore_more_img')) {
            $file = $request->file('explore_more_img');
            $filename = date('YmdHi') . $file->getClientOriginalName();
            $file->move(public_path('uploads/admin_images'), $filename);
        }

        ExploreMore::create([
            'explore_more_name' => $request->explore_more_name,
            'explore_more_img' => $filename,
        ]);
        return redirect()->route('admin.explore.index')->with('success', 'Explore Card Added Successfully');
    }

    // Show form to edit a cuisine
    public function exploreedit($id)
    {
        $explore_more = ExploreMore::findOrFail($id);
        return view('admin.exploremore.edit', compact('explore_more'));
    }

    // Update a restaurant
    public function exploreupdate(Request $request, $id)
    {
        $request->validate([
            'explore_more_name' => 'required|string|max:255',
        ]);

        $explore_more = ExploreMore::findOrFail($id);

        $filename = '';
        if ($request->hasFile('explore_more_img')) {
            $file = $request->file('explore_more_img');
            @unlink(public_path('uploads/admin_images/' . $explore_more->explore_more_img));
            $filename = date('YmdHi') . $file->getClientOriginalName();
            $file->move(public_path('uploads/admin_images'), $filename);
        }
        if ($request->hasFile('explore_more_img')) {
            $explore_more->explore_more_img = $filename;
        }
        $explore_more->explore_more_name = $request->explore_more_name;
        $explore_more->save();

        return redirect()->route('admin.explore.index')->with('success', 'Explore Card Update Successfully');
    }

    // Delete a restaurant
    public function exploredestroy($id)
    {
        $explore_more = ExploreMore::findOrFail($id);
        @unlink(public_path('uploads/admin_images/' . $explore_more->explore_more_img));
        $explore_more->delete();

        return redirect()->route('admin.explore.index')->with('success', 'Explore Card Delete Successfully');
    }
}
