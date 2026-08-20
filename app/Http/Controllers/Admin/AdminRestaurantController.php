<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Models\Restaurant;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class AdminRestaurantController extends Controller
{
    // Show list of all restaurants
    public function index()
    {
        $Restaurants = Restaurant::orderby('id', 'desc')->paginate(15);
        return view('admin.restaurants.index', compact('Restaurants'));
    }

    // Show form to create a new restaurant
    public function create()
    {
        return view('admin.restaurants.create');
    }

    // Store a new restaurant
    public function store(Request $request)
    {
        $request->validate([
            'f_name' => 'required|string|max:255',
            'phone' => 'required',
            'email' => 'required|email',
            'password' => 'required',
            'name' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'b_address' => 'required|string|max:255',
            'region' => 'required|string|max:255',
            'contact' => 'required|string|max:15',
            'url' => 'required|url',
            'license_no' => 'required|string',
            'max_seating' => 'required',
        ]);
        $filename = '';
        if ($request->file('main_img')) {
            $file = $request->file('main_img');
            $filename = date('YmdHi') . $file->getClientOriginalName();
            $file->move(public_path('uploads/restaurant_img'), $filename);
        }
        User::create([
            'name' => $request->f_name,
            'phone' => $request->phone,
            'email' => $request->email,
            'password' => $request->password,
            'role' => 'restaurant'
        ]);
        $rest_role_id = User::where('email', $request->email)->first()->id;

        Restaurant::create([
            'name' => $request->name,
            // 'email' => $request->email,
            'rest_role_id' => $rest_role_id,
            'city' => $request->city,
            'b_address' => $request->b_address,
            'region' => $request->region,
            'contact' => $request->contact,
            'url' => $request->url,
            'license_no' => $request->license_no,
            'max_seating' => $request->max_seating,
            'more_option_1' => $request->more_option_1,
            'more_option_2' => $request->more_option_2,
            'more_option_3' => $request->more_option_3,
            'more_option_4' => $request->more_option_4,
            'more_option_5' => $request->more_option_5,
            'cuisine_option_1' => $request->cuisine_option_1,
            'cuisine_option_2' => $request->cuisine_option_2,
            'cuisine_option_3' => $request->cuisine_option_3,
            'cuisine_option_4' => $request->cuisine_option_4,
            'cuisine_option_5' => $request->cuisine_option_5,
            'cuisine_option_6' => $request->cuisine_option_6,
            'cuisine_option_7' => $request->cuisine_option_7,
            'cuisine_option_8' => $request->cuisine_option_8,
            'cuisine_option_9' => $request->cuisine_option_9,
            'cuisine_option_10' => $request->cuisine_option_10,
            'cuisine_option_11' => $request->cuisine_option_11,
            'cuisine_option_12' => $request->cuisine_option_12,
            'cuisine_option_13' => $request->cuisine_option_13,
            'cuisine_option_14' => $request->cuisine_option_14,
            // 'offer' => $request->offer,
            // 'paypal' => $request->paypal,
            'main_img' => $filename,
        ]);

        // Auth::login($restaurant);
        $notification = array(
            'message' => 'Resturent Added Successfully',
            'Alert-type' => 'success'
        );
        return redirect()->route('admin.restaurants.index')->with($notification);
    }

    // Show form to edit a restaurant
    public function edit($id)
    {
        $restaurant = Restaurant::findOrFail($id);
        return view('admin.restaurants.edit', compact('restaurant'));
    }

    // Update a restaurant
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            // 'email' => 'required|email',
            'city' => 'required|string|max:255',
            'b_address' => 'required|string|max:255',
            'region' => 'required|string|max:255',
            'contact' => 'required|string|max:15',
            'url' => 'required|url',
            'license_no' => 'required|string',
            'max_seating' => 'required',
            // 'paypal' => 'required|string',
        ]);

        $restaurant = Restaurant::find($id);
        $filename = '';
        if ($request->hasFile('main_img')) {
            $file = $request->file('main_img');
            @unlink(public_path('uploads/restaurant_img/' . $restaurant->main_img));
            $filename = date('YmdHi') . $file->getClientOriginalName();
            $file->move(public_path('uploads/restaurant_img'), $filename);
        }
        // return $restaurant;
        $restaurant->name = $request->name;
        // $restaurant->email = $request->email;
        $restaurant->rest_role_id = $request->rest_role_id;
        $restaurant->city = $request->city;
        $restaurant->region = $request->region;
        $restaurant->b_address = $request->b_address;
        $restaurant->contact = $request->contact;
        $restaurant->url = $request->url;
        $restaurant->license_no = $request->license_no;
        $restaurant->max_seating = $request->max_seating;
        $restaurant->more_option_1 = $request->more_option_1;
        $restaurant->more_option_2 = $request->more_option_2;
        $restaurant->more_option_3 = $request->more_option_3;
        $restaurant->more_option_4 = $request->more_option_4;
        $restaurant->more_option_5 = $request->more_option_5;
        $restaurant->cuisine_option_1 = $request->cuisine_option_1;
        $restaurant->cuisine_option_2 = $request->cuisine_option_2;
        $restaurant->cuisine_option_3 = $request->cuisine_option_3;
        $restaurant->cuisine_option_4 = $request->cuisine_option_4;
        $restaurant->cuisine_option_5 = $request->cuisine_option_5;
        $restaurant->cuisine_option_6 = $request->cuisine_option_6;
        $restaurant->cuisine_option_7 = $request->cuisine_option_7;
        $restaurant->cuisine_option_8 = $request->cuisine_option_8;
        $restaurant->cuisine_option_9 = $request->cuisine_option_9;
        $restaurant->cuisine_option_10 = $request->cuisine_option_10;
        $restaurant->cuisine_option_11 = $request->cuisine_option_11;
        $restaurant->cuisine_option_12 = $request->cuisine_option_12;
        $restaurant->cuisine_option_13 = $request->cuisine_option_13;
        $restaurant->cuisine_option_14 = $request->cuisine_option_14;
        // $restaurant->offer = $request->offer;
        // $restaurant->paypal = $request->paypal;
        if ($request->hasFile('main_img')) {
            $restaurant->main_img = $filename;
        }
        $restaurant->save();
        $notification = array(
            'message' => 'Restaurant Update Successfully',
            'Alert-type' => 'success'
        );
        return redirect()->route('admin.restaurants.index')->with($notification);
    }

    // Delete a restaurant
    public function destroy($id)
    {
        $restaurant = Restaurant::findOrFail($id);
        @unlink(public_path('uploads/restaurant_img/' . $restaurant->main_img));
        $restaurant->delete();
        $notification = array(
            'message' => 'Resturent Delete Successfully',
            'Alert-type' => 'success'
        );
        return redirect()->route('admin.restaurants.index')->with($notification);
    }

    public function Search(Request $request)
    {
        $query = $request->search;
        $Restaurants = Restaurant::where('name', 'LIKE', '%' . $query . '%')->get();
        return view('admin.restaurants.view', compact('Restaurants', 'query'));
    }
    public function restChangeStatus($id)
    {
        $restaurant = Restaurant::find($id);
        if ($restaurant->status == '1') {
            $restaurant->status = '0';
        } else {
            $restaurant->status = '1';
        }
        $restaurant->update();
        $notification = array(
            'message' => 'status Updated SuccessFully',
            'Alert-type' => 'success'
        );
        return redirect()->route('admin.restaurants.index')->with($notification);
    }
    public function restApproval(Request $request, $id)
    {
        // return $request;
        $restaurant = Restaurant::find($id);
        if ($restaurant->approval == '0') {
            if ($request->approvalinput == 'pending') {
                $restaurant->approval = '1';
                $restaurant->status = '0';
            } elseif ($request->approvalinput == 'reject') {
                $restaurant->approval = '2';
            }
        } elseif ($restaurant->approval == '2') {
            if ($request->approvalinput == 're-approve') {
                $restaurant->approval = '1';
                $restaurant->status = '0';
            }
        }
        $restaurant->update();
        if ($restaurant->approval == '1') {
            $notification = array(
                'message' => 'Restaurant approved SuccessFully',
                'Alert-type' => 'success'
            );
        } elseif ($restaurant->approval == '2') {
            $notification = array(
                'message' => 'Approval rejectd',
                'Alert-type' => 'warning'
            );
        }
        return redirect()->route('admin.restaurants.index')->with($notification);
    }
}