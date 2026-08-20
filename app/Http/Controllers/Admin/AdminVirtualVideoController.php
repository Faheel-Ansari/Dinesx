<?php

namespace App\Http\Controllers\Admin;

use App\Models\AdminVideo;
use App\Models\VirtualVideo;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class AdminVirtualVideoController extends Controller
{
    public function virtualVideoIndex(Request $request)
    {
        $virtual_video = AdminVideo::first();
        return view('admin.virtual_video.index', compact('virtual_video'));
    }
    public function virtualVideoCreate()
    {
        return view('admin.virtual_video.create');
    }
    public function virtualVideoStore(Request $request)
    {
        $request->validate([
            'video' => 'required|mimes:mp4,avi,mkv|max:102400',
        ]);
        $filename = '';
        if ($request->hasFile('video')) {
            $file = $request->file('video');
            $filename = date('YmdHi') . $file->getClientOriginalName();
            $file->move(public_path('uploads/admin_videos'), $filename);
        }
        AdminVideo::create([
            'video' => $filename,
        ]);
        $notification = array(
            'message' => 'Video Uploaded SuccessFully',
            'Alert-type' => 'success'
        );
        return redirect()->route('admin.virtual.video.index')->with($notification);
    }



    // Show form to edit a restaurant
    public function virtualVideoEdit($id)
    {
        $virtual_video = AdminVideo::findOrFail($id);
        return view('admin.virtual_video.edit', compact('virtual_video'));
    }

    // Update a restaurant
    public function virtualVideoUpdate(Request $request, $id)
    {
        // return $request;
        $request->validate([
            'video' => 'required|mimes:mp4,avi,mkv|max:102400',
        ]);

        $virtual_video = AdminVideo::find($id);

        $filename = '';
        if ($request->hasFile('video')) {
            $file = $request->file('video');
            @unlink(public_path('uploads/admin_videos/' . $virtual_video->video));
            $filename = date('YmdHi') . $file->getClientOriginalName();
            $file->move(public_path('uploads/admin_videos'), $filename);
        }

        $virtual_video->video = $filename;
        $virtual_video->save();

        $notification = array(
            'message' => 'Video Updated SuccessFully',
            'Alert-type' => 'success'
        );
        return redirect()->route('admin.virtual.video.index')->with($notification);
    }

    // Delete a restaurant
    public function virtualVideoDestroy($id)
    {
        $virtual_video = AdminVideo::find($id);
        @unlink(public_path('uploads/admin_videos/' . $virtual_video->video));
        $virtual_video->delete();
        $notification = array(
            'message' => 'Video Deleted Successfully',
            'Alert-type' => 'success'
        );

        return redirect()->route('admin.virtual.video.index')->with($notification);
        ;
    }
}
