<?php

namespace App\Http\Controllers\Admin;

use App\Models\Restaurant;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Booking;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function AdminDashboard()
    {
        $id = Auth::user()->id;
        $profileData = User::find($id);
        $bookingDetails = Booking::orderBy('id', 'desc')->paginate(15);
        $bookingCount = Booking::whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->get();
        $Customers = User::where('role','user')->get();
        $restaurants = Restaurant::get();

        return view('admin.index', compact('profileData', 'bookingDetails','bookingCount','Customers','restaurants'));
    }

    public function searchbooking(Request $request)
    {
        $query = $request->search;
        $id = Auth::user()->id;
        $profileData = User::find($id);
        $bookingDetails = Booking::where('restaurant', 'LIKE', '%' . $query . '%')->orWhere('pay_date', 'LIKE', '%' . $query . '%')->orWhere('rest_location', 'LIKE', '%' . $query . '%')->paginate(15);
        return view('admin.view', compact('profileData', 'bookingDetails', 'query'));
    }

    public function AdminLogin()
    {
        return view('admin.admin_login');
    }

    public function AdminProfile()
    {
        $id = Auth::user()->id;
        $profileData = User::find($id);
        return view('admin.admin_profile_view', compact('profileData'));
    }

    public function Adminlogout(Request $request)
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/login');
    }
    public function AdminProfileStore(Request $request)
    {

        $id = Auth::user()->id;
        $data = User::find($id);
        $data->name = $request->name;
        $data->email = $request->email;
        $data->phone = $request->phone;
        // $data->address = $request->address;

        if ($request->file('photo')) {
            $file = $request->file('photo');
            @unlink(public_path('uploads/admin_images/' . $data->photo));
            $filename = date('YmdHi') . $file->getClientOriginalName();
            $file->move(public_path('uploads/admin_images'), $filename);
            $data['photo'] = $filename;
        }

        $data->save();

        $notification = array(
            'message' => 'Admin Profile Updated SuccessFully',
            'Alert-type' => 'success'
        );

        return redirect()->back()->with($notification);



    }// End Method

    public function AdminChangePassword(Request $request)
    {

        $id = Auth::user()->id;
        $profileData = User::find($id);
        return view('admin.admin_change_password', compact('profileData'));

    }

    public function AdminPasswordUpdate(Request $request)
    {

        /// Validation 
        $request->validate([
            'old_password' => 'required',
            'new_password' => 'required|confirmed'
        ]);

        if (!Hash::check($request->old_password, Auth::user()->password)) {

            $notification = array(
                'message' => 'Old Password Does not Match!',
                'alert-type' => 'error'
            );
            return back()->with($notification);
        }

        /// Update The new Password 
        User::whereId(Auth::user()->id)->update([
            'password' => Hash::make($request->new_password)
        ]);

        $notification = array(
            'message' => 'Password Change Successfully',
            'alert-type' => 'success'
        );
        return back()->with($notification);

    }// End Method
}
