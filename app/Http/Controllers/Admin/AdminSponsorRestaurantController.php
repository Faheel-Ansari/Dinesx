<?php

namespace App\Http\Controllers\Admin;

use App\Models\Restaurant;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class AdminSponsorRestaurantController extends Controller
{
    public function index(){
        $Restaurants = Restaurant::where('status','1')->orderby('id', 'desc')->paginate(15);
        return view('admin.sponsor_restaurant.index', compact('Restaurants'));
    }
    public function sponsorStatus($id){
        $restaurant = Restaurant::where('status','1')->where('id',$id)->first();
        if ($restaurant->sponsor == '0') {
            $restaurant->sponsor = '1';
        }else{
            $restaurant->sponsor = '0';
        }
        $restaurant->save();
        return redirect(route('admin.sponsor.restaurants'));
    }
     public function searchSponsor(Request $request)
    {
        $query = $request->search;
        $Restaurants = Restaurant::where('name', 'LIKE', '%' . $query . '%')->where('status','1')->get();
        return view('admin.sponsor_restaurant.view', compact('Restaurants', 'query'));
    }
}
