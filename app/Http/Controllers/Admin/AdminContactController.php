<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\Request;

class AdminContactController extends Controller
{
    public function index()
    {
        $contact = Contact::first();
        return view('admin.contact.index', compact('contact'));
    }


    public function create()
    {
        return view('admin.contact.add');
    }

    public function store(Request $request)
    {
        // $this->validate($request, [
        //     'Name' => 'required',
        //     'Url' => 'required',
        // ]);
        Contact::create([
            'email' => $request->email,
            'contact' => $request->contact,
        ]);
        return redirect()->to(route('admin.contact.index'))->with('success', 'contact added successfully!');

    }
    public function edit($id)
    {
        $contact = Contact::find($id);
        return view('admin.contact.edit', compact('contact'));
    }
    public function update(Request $request, $id)
    {
        $contact = Contact::find($id);
        $contact->email = $request->email;
        $contact->contact = $request->contact;
        $contact->save();

        return redirect()->to(route('admin.contact.index'))->with('success', 'contact updated successfully!');
    }

    public function destroy(string $id)
    {
        $contact = Contact::find($id);
        $contact->delete();
        return redirect()->to(route('admin.contact.index'));

    }
}
