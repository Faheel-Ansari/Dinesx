<?php

namespace App\Http\Controllers\User;

use App\Models\Booking;
use App\Models\Order;
use App\Models\RatingAndReview;
use App\Models\Restaurant;
use Carbon\Carbon;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function Dashboard()
    {
        $id = Auth::user()->id;
        $profileData = User::find($id);
        $bookingDetails = Booking::where("user_id", $id)->orderBy('id','desc')->paginate(15);
        $bookingCount = Booking::where('user_id', $id)
            ->whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->get();
        $restIds = Booking::where("user_id", $id)->pluck('rest_id')->unique();
        $restaurants = Restaurant::whereIn('id', $restIds)->get();
        return view('user.index', compact('profileData', 'id', 'bookingDetails', 'bookingCount', 'restaurants'));
    }

    public function Login()
    {
        return view('auth.login');
    }
    public function Signup()
    {
        return view('auth.register');
    }

    public function Profile()
    {
        $id = Auth::user()->id;
        $profileData = User::find($id);
        return view('user.user_profile_view', compact('profileData'));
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
            @unlink(public_path('uploads/user_img/' . $data->photo));
            $filename = date('YmdHi') . $file->getClientOriginalName();
            $file->move(public_path('uploads/user_img'), $filename);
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
        return view('user.user_change_password', compact('profileData'));
    }

    public function PasswordUpdate(Request $request)
    {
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
        User::whereId(Auth::user()->id)->update([
            'password' => Hash::make($request->new_password)
        ]);
        $notification = array(
            'message' => 'Password Change Successfully',
            'alert-type' => 'success'
        );
        return back()->with($notification);
    }

    public function payment(Request $request)
    {
        $date = $request->date;
        $persons = $request->persons;
        $location = $request->location;
        $rest_name = $request->rest_name;
        $rest_id = $request->rest_id;
        $rest_contact = $request->rest_contact;
        $time = $request->time;
        $table_id = $request->table_id;
        $table_name = $request->table_name;
        // $table_desc = $request->table_desc;
        // $no_chair = $request->no_chair;
        // $option = $request->option;
        // $price = $request->price;
        $book_name = $request->book_name;
        $book_email = $request->book_email;
        $book_phone = $request->book_phone;
        $occasion = $request->occasion;
        $special_req = $request->special_req;
        $user_id = $request->user_id;
        return view('user.payment.payment', compact('date', 'persons', 'location', 'rest_name', 'time', 'table_id', 'table_name', 'book_name', 'book_email', 'book_phone', 'occasion', 'special_req', 'rest_id', 'rest_contact', 'user_id'));
    }
    public function donePayment(Request $request)
    {
        $date = $request->date;
        $persons = $request->persons;
        $location = $request->location;
        $rest_name = $request->rest_name;
        $rest_id = $request->rest_id;
        $rest_contact = $request->rest_contact;
        $time = $request->time;
        $table_id = $request->table_id;
        $table_name = $request->table_name;
        // $table_desc = $request->table_desc;
        // $no_chair = $request->no_chair;
        // $option = $request->option;
        // $price = $request->price;
        $book_name = $request->book_name;
        $book_email = $request->book_email;
        $book_phone = $request->book_phone;
        $occasion = $request->occasion;
        $special_req = $request->special_req;
        $user_id = $request->user_id;
        $current_date = Carbon::now()->toDateString();
        Booking::create([
            'pay_date' => $current_date,
            'user_id' => $user_id,
            'rest_id' => $rest_id,
            'rest_contact' => $rest_contact,
            'restaurant' => $rest_name,
            'rest_location' => $location,
            'date' => $date,
            'name' => $book_name,
            'persons' => $persons,
            'time' => $time,
            'table_id' => $table_id,
            'table_name' => $table_name,
            'occasion' => $occasion,
            'special_request' => $special_req,
            'phone_no' => $book_phone,
            'email' => $book_email,
            'paid' => '1',
        ]);
        return redirect(route('user.dashboard.index'))->with('success', 'your payment has done');
    }
}
