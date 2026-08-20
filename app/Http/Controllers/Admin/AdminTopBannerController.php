<?php

namespace App\Http\Controllers\Admin;

use App\Models\AdminTopBanner;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class AdminTopBannerController extends Controller
{
    public function topIndex(Request $request)
    {
        $top_banner = AdminTopBanner::get();
        return view('admin.top_banner.index', compact('top_banner'));
    }
    public function topCreate()
    {
        return view('admin.top_banner.create');
    }
    public function topStore(Request $request)
    {
        $request->validate([
            'top_banner' => 'required|mimes:jpg,jpeg,png|max:5000',
        ]);
        $filename = '';
        if ($request->hasFile('top_banner')) {
            $file = $request->file('top_banner');
            $filename = date('YmdHi') . $file->getClientOriginalName();
            $file->move(public_path('uploads/admin_images'), $filename);
        }
        AdminTopBanner::create([
            'top_banner' => $filename,
        ]);
        $notification = array(
            'message' => 'Top Banner Uploaded SuccessFully',
            'Alert-type' => 'success'
        );
        return redirect()->route('admin.top.banner.index')->with($notification);
    }



    // Show form to edit a restaurant
    public function topEdit($id)
    {
        $top_banner = AdminTopBanner::findOrFail($id);
        return view('admin.top_banner.edit', compact('top_banner'));
    }

    // Update a restaurant
    public function topUpdate(Request $request, $id)
    {
        // return $request;
        $request->validate([
            'top_banner' => 'required|mimes:jpg,jpeg,png|max:5000',
        ]);

        $top_banner = AdminTopBanner::find($id);

        $filename = '';
        if ($request->hasFile('top_banner')) {
            $file = $request->file('top_banner');
            @unlink(public_path('uploads/admin_images/' . $top_banner->top_banner));
            $filename = date('YmdHi') . $file->getClientOriginalName();
            $file->move(public_path('uploads/admin_images'), $filename);
        }

        $top_banner->top_banner = $filename;
        $top_banner->save();

        $notification = array(
            'message' => 'Top Banner Updated SuccessFully',
            'Alert-type' => 'success'
        );
        return redirect()->route('admin.top.banner.index')->with($notification);
    }

    // Delete a restaurant
    public function topDestroy($id)
    {
        $top_banner = AdminTopBanner::find($id);
        @unlink(public_path('uploads/admin_images/' . $top_banner->top_banner));
        $top_banner->delete();
        $notification = array(
            'message' => 'Top Banner Deleted Successfully',
            'Alert-type' => 'success'
        );

        return redirect()->route('admin.top.banner.index')->with($notification);
    }
}
