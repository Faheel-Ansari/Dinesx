<?php

namespace App\Http\Controllers\Admin;

use App\Models\Sociallinks;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class AdminSociallinksController extends Controller
{
    public function index()
    {
        $Sociallinks = Sociallinks::orderBy('id','DESC')->paginate(20);
        return view('admin.sociallinks.index', compact('Sociallinks'));
    }


    public function create()
    {
        return view('admin.sociallinks.add');
    }

    public function store(Request $request)
    {
        $facebook = 'fa-facebook-f';
        $instagram = 'fa-instagram';
        $twitter = 'fa-twitter';
        $linkedin = 'fa-linkdein-in';
        $pinterest = 'fa-pinterest';
        $youtube = 'fa-youtube';
        $yahoo = 'fa-yahoo';
        $telegram = 'fa-telegram';
        $skype = 'fa-skype';
        $this->validate($request, [
            'Name' => 'required',
            'Url' => 'required',
        ]);
        if (strtolower($request->input('Name')) == "facebook") {
            $Sociallink=Sociallinks::create([
            'name'=>$facebook,
            'url'=>$request->get('Url'),
            'real_name'=>$request->get('Name'),
            ]);
        }
        elseif (strtolower($request->input('Name')) == "youtube") {
            $Sociallink=Sociallinks::create([
                'name'=>$youtube,
                'url'=>$request->get('Url'),
                'real_name'=>$request->get('Name'),
                ]);
        }
        elseif (strtolower($request->input('Name')) == "instagram") {
            $Sociallink=Sociallinks::create([
                'name'=>$instagram,
                'url'=>$request->get('Url'),
                'real_name'=>$request->get('Name'),
                ]);
        }
        elseif (strtolower($request->input('Name')) == "twitter") {
            $Sociallink=Sociallinks::create([
                'name'=>$twitter,
                'url'=>$request->get('Url'),
                'real_name'=>$request->get('Name'),
                ]);
        }
        elseif (strtolower($request->input('Name')) == "linkedin") {
            $Sociallink=Sociallinks::create([
                'name'=>$linkedin,
                'url'=>$request->get('Url'),
                'real_name'=>$request->get('Name'),
                ]);
        }
        elseif (strtolower($request->input('Name')) == "pinterest") {
            $Sociallink=Sociallinks::create([
                'name'=>$pinterest,
                'url'=>$request->get('Url'),
                'real_name'=>$request->get('Name'),
                ]);
        }
        elseif (strtolower($request->input('Name')) == "yahoo") {
            $Sociallink=Sociallinks::create([
                'name'=>$yahoo,
                'url'=>$request->get('Url'),
                'real_name'=>$request->get('Name'),
                ]);
        }
        elseif (strtolower($request->input('Name')) == "telegram") {
            $Sociallink=Sociallinks::create([
                'name'=>$telegram,
                'url'=>$request->get('Url'),
                'real_name'=>$request->get('Name'),
                ]);
        }
        elseif (strtolower($request->input('Name')) == "skype") {
            $Sociallink=Sociallinks::create([
                'name'=>$skype,
                'url'=>$request->get('Url'),
                'real_name'=>$request->get('Name'),
                ]);
        }
        return redirect()->to(route('admin.sociallinks.index'))->with('success', 'Sociallinks added successfully!');

    }
    public function edit($id)
    {
        $Sociallink =Sociallinks::find($id);
        return view('admin.sociallinks.edit',compact('Sociallink'));
    }
    public function update(Request $request, $id)
    {
        $facebook = 'fa-facebook-f';
        $instagram = 'fa-instagram';
        $twitter = 'fa-twitter';
        $linkedin = 'fa-linkdein-in';
        $pinterest = 'fa-pinterest';
        $youtube = 'fa-youtube';
        $yahoo = 'fa-yahoo';
        $telegram = 'fa-telegram';
        $skype = 'fa-skype';
        $Sociallink =Sociallinks::find($id);
        $this->validate($request, [
            'Name' => 'required',
            'Url' => 'required',
        ]);
        if (strtolower($request->input('Name')) == "facebook") {
            $Sociallink->name = $facebook;
            $Sociallink->url = $request->get('Url');
            $Sociallink->real_name = $request->get('Name');
        }
        elseif (strtolower($request->input('Name')) == "youtube") {
            $Sociallink->name = $youtube;
            $Sociallink->url = $request->get('Url');
            $Sociallink->real_name = $request->get('Name');
        }
        elseif (strtolower($request->input('Name')) == "instagram") {
            $Sociallink->name = $instagram;
            $Sociallink->url = $request->get('Url');
            $Sociallink->real_name = $request->get('Name');
        }
        elseif (strtolower($request->input('Name')) == "twitter") {
            $Sociallink->name = $twitter;
            $Sociallink->url = $request->get('Url');
            $Sociallink->real_name = $request->get('Name');
        }
        elseif (strtolower($request->input('Name')) == "linkedin") {
            $Sociallink->name = $linkedin;
            $Sociallink->url = $request->get('Url');
            $Sociallink->real_name = $request->get('Name');
        }
        elseif (strtolower($request->input('Name')) == "pinterest") {
            $Sociallink->name = $pinterest;
            $Sociallink->url = $request->get('Url');
            $Sociallink->real_name = $request->get('Name');
        }
        elseif (strtolower($request->input('Name')) == "yahoo") {
            $Sociallink->name = $yahoo;
            $Sociallink->url = $request->get('Url');
            $Sociallink->real_name = $request->get('Name');
        }
        elseif (strtolower($request->input('Name')) == "telegram") {
            $Sociallink->name = $telegram;
            $Sociallink->url = $request->get('Url');
            $Sociallink->real_name = $request->get('Name');
        }
        elseif (strtolower($request->input('Name')) == "skype") {
            $Sociallink->name = $skype;
            $Sociallink->url = $request->get('Url');
            $Sociallink->real_name = $request->get('Name');
        }else {
            $notification = array([
                'message' => 'Please enter valid name',
                'alert_type' => 'danger',
            ]);
            return redirect()->to(route('admin.sociallinks.index'))->with($notification);
        }

        $Sociallink->save();

        return redirect()->to(route('admin.sociallinks.index'))->with('success', 'Sociallinks updated successfully!');

    }

    public function destroy(string $id)
    {
        $Sociallink =Sociallinks::find($id);
        $Sociallink->delete();
        return redirect()->to(route('admin.sociallinks.index'));

    }
}
