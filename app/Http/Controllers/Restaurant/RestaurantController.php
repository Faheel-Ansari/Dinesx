<?php

namespace App\Http\Controllers\Restaurant;

use App\Models\RestaurantDesc;
use App\Models\User;
use App\Models\Booking;
use App\Models\Restaurant;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;

class RestaurantController extends Controller
{
    public function Dashboard()
    {
        $id = Auth::user()->id;
        $profileData = User::find($id);
        $restaurant = Restaurant::where('rest_role_id', $id)->first();
        $bookingDetails = null;
        $bookingCount = null;
        $customers = null;
        if ($restaurant != null) {
            $bookingDetails = Booking::where('rest_id', $restaurant->id)->orderBy('id', 'desc')->paginate(15);
            $bookingCount = Booking::where('rest_id', $restaurant->id)->get();
            $userIds = Booking::where('rest_id', $restaurant->id)->pluck('user_id')->unique();
            $customers = User::whereIn('id', $userIds)->get();
        }
        return view('restaurant.index', compact('profileData', 'bookingDetails', 'restaurant', 'bookingCount', 'customers'));
    }

    public function Login()
    {
        return view('restaurant.restaurant_login');
    }

    public function Profile()
    {
        $id = Auth::user()->id;
        $profileData = User::find($id);
        return view('restaurant.restaurant_profile_view', compact('profileData'));
    }

    public function logout(Request $request)
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
    public function ProfileStore(Request $request)
    {
        $id = Auth::user()->id;
        $data = User::find($id);
        $data->name = $request->name;
        $data->email = $request->email;
        $data->phone = $request->phone;
        if ($request->file('photo')) {
            $file = $request->file('photo');
            @unlink(public_path('uploads/restaurant_img/' . $data->photo));
            $filename = date('YmdHi') . $file->getClientOriginalName();
            $file->move(public_path('uploads/restaurant_img'), $filename);
            $data['photo'] = $filename;
        }
        $data->save();
        $notification = array(
            'message' => 'Profile Updated SuccessFully',
            'Alert-type' => 'success'
        );
        return redirect()->back()->with($notification);
    }

    public function ChangePassword(Request $request)
    {
        $id = Auth::user()->id;
        $profileData = User::find($id);
        return view('restaurant.restaurant_change_password', compact('profileData'));
    }

    public function PasswordUpdate(Request $request)
    {
        $request->validate([
            'old_password' => 'required',
            'new_password' => 'required|confirmed'
        ]);
        if (!Hash::check($request->old_password, auth::user()->password)) {
            $notification = array(
                'message' => 'Old Password Does not Match!',
                'alert-type' => 'error'
            );
            return back()->with($notification);
        }

        User::whereId(auth::user()->id)->update([
            'password' => Hash::make($request->new_password)
        ]);

        $notification = array(
            'message' => 'Password Change Successfully',
            'alert-type' => 'success'
        );
        return back()->with($notification);
    }


    // ---------- restaurant data ----------//

    public function index()
    {
        $role_id = Auth::user();
        $id = $role_id->id;
        $Restaurants = Restaurant::where('rest_role_id', $id)->first();
        if ($Restaurants->approval == '2') {
            return redirect(route('restaurant.dashboard.index'));
        }
        return view('restaurant.details.index', compact('Restaurants', 'id'));
    }

    // Show form to create a new restaurant
    public function create()
    {
        $role_id = Auth::user();
        return view('restaurant.details.create', compact('role_id'));
    }

    // Store a new restaurant
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            // 'email' => 'required|email',
            'rest_role_id' => 'required',
            'city' => 'required|string|max:255',
            'b_address' => 'required|string|max:255',
            'region' => 'required|string|max:255',
            'contact' => 'required|string|max:15',
            'url' => 'required|url',
            'license_no' => 'required|string',
            'max_seating' => 'required',
            // 'paypal' => 'required|string',
        ]);
        $filename = '';
        if ($request->file('main_img')) {
            $file = $request->file('main_img');
            $filename = date('YmdHi') . $file->getClientOriginalName();
            $file->move(public_path('uploads/restaurant_img'), $filename);
        }
        Restaurant::create([
            'name' => $request->name,
            // 'email' => $request->email,
            'rest_role_id' => $request->rest_role_id,
            'city' => $request->city,
            'b_address' => $request->b_address,
            'region' => $request->region,
            'contact' => $request->contact,
            'url' => $request->url,
            'license_no' => $request->license_no,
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
            'max_seating' => $request->max_seating,
            'main_img' => $filename,
        ]);
        return redirect()->route('restaurants.index')->with('success', 'Resturent Added Successfully');
    }

    public function edit($id)
    {
        $restaurant = Restaurant::find($id);
        $role_id = Auth::user();
        return view('restaurant.details.edit', compact('restaurant', 'role_id'));
    }

    // Update a restaurant
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            // 'email' => 'required|email',
            'rest_role_id' => 'required',
            'city' => 'required|string|max:255',
            'b_address' => 'required|string|max:255',
            'region' => 'required|string|max:255',
            'contact' => 'required|string|max:15',
            'url' => 'required|url',
            'license_no' => 'required|string|max:255',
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
        $restaurant->name = $request->name;
        // $restaurant->email = $request->email;
        $restaurant->rest_role_id = $request->rest_role_id;
        $restaurant->city = $request->city;
        $restaurant->b_address = $request->b_address;
        $restaurant->region = $request->region;
        $restaurant->contact = $request->contact;
        $restaurant->url = $request->url;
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
        $restaurant->license_no = $request->license_no;
        $restaurant->max_seating = $request->max_seating;
        if ($request->hasFile('main_img')) {
            $restaurant->main_img = $filename;
        }
        $restaurant->save();
        return redirect()->route('restaurants.index')->with('success', 'Resturent Update Successfully');
    }

    // Delete a restaurant
    public function destroy($id)
    {
        $restaurant = Restaurant::findOrFail($id);
        @unlink(public_path('uploads/restaurant_img/' . $restaurant->main_img));
        $restaurant->delete();
        return redirect()->route('restaurants.index')->with('success', 'Resturent Delete Successfully');
    }

    public function Search(Request $request)
    {
        $record = $request->get('search');
        $Restaurants = Restaurant::where('name', 'LIKE', "%" . $record . "%")->paginate(15);
        return view('restaurant.details.view', compact('Restaurants'));
    }





    public function descindex()
    {
        $role_id = Auth::user()->id;
        $restaurant = Restaurant::where('rest_role_id', $role_id)->first();
        $rest_desc = RestaurantDesc::where('role_id', $role_id)->where('rest_id', $restaurant->id)->first();
        return view('restaurant.description.index', compact('rest_desc', 'role_id', 'restaurant'));
    }

    public function desccreate()
    {
        $role_id = Auth::user()->id;
        $restaurant = Restaurant::where('rest_role_id', $role_id)->first();
        return view('restaurant.description.create', compact('role_id', 'restaurant'));
    }

    public function descstore(Request $request)
    {
        $request->validate([
            'descp' => 'required',
            'role_id' => 'required',
            'rest_id' => 'required',
        ]);
        RestaurantDesc::create([
            'descp' => $request->descp,
            'role_id' => $request->role_id,
            'rest_id' => $request->rest_id,
        ]);
        return redirect()->route('restaurant.description.index')->with('success', 'Description Added Successfully');
    }

    public function descedit($id)
    {
        $role_id = Auth::user()->id;
        $restaurant = Restaurant::where('rest_role_id', $role_id)->first();
        $rest_desc = RestaurantDesc::find($id);
        return view('restaurant.description.edit', compact('rest_desc', 'role_id', 'restaurant'));
    }

    public function descupdate(Request $request, $id)
    {
        $request->validate([
            'descp' => 'required',
        ]);
        $descp = RestaurantDesc::find($id);
        $descp->descp = $request->descp;
        $descp->save();
        return redirect()->route('restaurant.description.index')->with('success', 'Description Update Successfully');
    }

    public function descdestroy($id)
    {
        $descp = RestaurantDesc::findOrFail($id);
        $descp->delete();
        return redirect()->route('restaurant.description.index')->with('success', 'Description Deleted Successfully');
    }
}
