<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Address;
use Illuminate\Http\Request;

class AdminAdressController extends Controller
{
    public function index()
    {
        $address = Address::first();
        return view('admin.address.index', compact('address'));
    }


    public function create()
    {
        return view('admin.address.add');
    }

    public function store(Request $request)
    {
        // $this->validate($request, [
        //     'Name' => 'required',
        //     'Url' => 'required',
        // ]);
        Address::create([
            'city' => $request->city,
            'address' => $request->address,
        ]);
        return redirect()->to(route('admin.address.index'))->with('success', 'address added successfully!');

    }
    public function edit($id)
    {
        $address = Address::find($id);
        return view('admin.address.edit', compact('address'));
    }
    public function update(Request $request, $id)
    {
        $address = Address::find($id);
        $address->city = $request->city;
        $address->address = $request->address;
        $address->save();

        return redirect()->to(route('admin.address.index'))->with('success', 'address updated successfully!');
    }

    public function destroy(string $id)
    {
        $address = Address::find($id);
        $address->delete();
        return redirect()->to(route('admin.address.index'));

    }
}
