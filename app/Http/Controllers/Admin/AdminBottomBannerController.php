<?php

namespace App\Http\Controllers\Admin;

use App\Models\AdminBottomBanner;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class AdminBottomBannerController extends Controller
{
    public function bottomIndex(Request $request)
    {
        $bottom_banner = AdminBottomBanner::get();
        return view('admin.bottom_banner.index', compact('bottom_banner'));
    }
    public function bottomCreate()
    {
        return view('admin.bottom_banner.create');
    }
    public function bottomStore(Request $request)
    {
        $request->validate([
            'bottom_banner' => 'required|mimes:jpg,jpeg,png|max:5000',
        ]);
        $filename = '';
        if ($request->hasFile('bottom_banner')) {
            $file = $request->file('bottom_banner');
            $filename = date('YmdHi') . $file->getClientOriginalName();
            $file->move(public_path('uploads/admin_images'), $filename);
        }
        AdminBottomBanner::create([
            'bottom_banner' => $filename,
        ]);
        $notification = array(
            'message' => 'Bottom Banner Uploaded SuccessFully',
            'Alert-type' => 'success'
        );
        return redirect()->route('admin.bottom.banner.index')->with($notification);
    }



    // Show form to edit a restaurant
    public function bottomEdit($id)
    {
        $bottom_banner = AdminBottomBanner::findOrFail($id);
        return view('admin.bottom_banner.edit', compact('bottom_banner'));
    }

    // Update a restaurant
    public function bottomUpdate(Request $request, $id)
    {
        // return $request;
        $request->validate([
            'bottom_banner' => 'required|mimes:jpg,jpeg,png|max:5000',
        ]);

        $bottom_banner = AdminBottomBanner::find($id);

        $filename = '';
        if ($request->hasFile('bottom_banner')) {
            $file = $request->file('bottom_banner');
            @unlink(public_path('uploads/admin_images/' . $bottom_banner->bottom_banner));
            $filename = date('YmdHi') . $file->getClientOriginalName();
            $file->move(public_path('uploads/admin_images'), $filename);
        }

        $bottom_banner->bottom_banner = $filename;
        $bottom_banner->save();

        $notification = array(
            'message' => 'Bottom Banner Updated SuccessFully',
            'Alert-type' => 'success'
        );
        return redirect()->route('admin.bottom.banner.index')->with($notification);
    }

    // Delete a restaurant
    public function bottomDestroy($id)
    {
        $bottom_banner = AdminBottomBanner::find($id);
        @unlink(public_path('uploads/admin_images/' . $bottom_banner->bottom_banner));
        $bottom_banner->delete();
        $notification = array(
            'message' => 'Bottom Banner Deleted Successfully',
            'Alert-type' => 'success'
        );

        return redirect()->route('admin.bottom.banner.index')->with($notification);
    }
}
