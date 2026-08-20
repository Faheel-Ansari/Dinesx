<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class AdminCustomerController extends Controller
{
    // Show list of all restaurants
    public function index()
    {
        $customers = User::where('role','user')->orderby('id', 'desc')->paginate(15);
        return view('admin.customers.index', compact('customers'));
    }
   
    public function Search(Request $request)
    {
        $query = $request->search;
        $customers = User::where('name', 'LIKE', '%' . $query . '%')->get();
        return view('admin.customers.view', compact('customers', 'query'));
    }
    public function customerChangeStatus($id)
    {
        $customer = User::find($id);
        if ($customer->status == '1') {
            $customer->status = '0';
        } else {
            $customer->status = '1';
        }
        $customer->update();
        $notification = array(
            'message' => 'status Updated SuccessFully',
            'Alert-type' => 'success'
        );
        return redirect()->route('admin.customers.index')->with($notification);
    }
}