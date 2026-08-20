<?php

namespace App\Http\Controllers\Restaurant;

use App\Models\Restaurant;
use App\Models\VirtualVideo;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class RestaurantVirtualVideoController extends Controller
{
    public function virtualVideoIndex(Request $request)
    {
        $role_id = Auth::user()->id;
        $virtual_video = VirtualVideo::where('rest_role_id', $role_id)->first();
        return view('restaurant.virtual_video.index', compact('virtual_video'));
    }
    public function virtualVideoCreate()
    {
        $role_id = Auth::user()->id;
        $restaurant = Restaurant::where('rest_role_id', $role_id)->first();
        return view('restaurant.virtual_video.create', compact('restaurant', 'role_id'));
    }
    public function virtualVideoStore(Request $request)
    {
        $request->validate([
            'rest_id' => 'required',
            'rest_role_id' => 'required',
            'video' => 'required|mimes:mp4,avi,mkv|max:102400',
        ]);
        $filename = '';
        if ($request->hasFile('video')) {
            $file = $request->file('video');
            $filename = date('YmdHi') . $file->getClientOriginalName();
            $file->move(public_path('uploads/restaurant_videos'), $filename);
        }
        VirtualVideo::create([
            'rest_id' => $request->rest_id,
            'rest_role_id' => $request->rest_role_id,
            'video' => $filename,
        ]);
        $notification = array(
            'message' => 'Video Uploaded SuccessFully',
            'Alert-type' => 'success'
        );
        return redirect()->route('virtual.video.index')->with($notification);
    }



    // Show form to edit a restaurant
    public function virtualVideoEdit($id)
    {
        $virtual_video = VirtualVideo::findOrFail($id);
        return view('restaurant.virtual_video.edit', compact('virtual_video'));
    }

    // Update a restaurant
    public function virtualVideoUpdate(Request $request, $id)
    {
        // return $request;
        $request->validate([
            'video' => 'required|mimes:mp4,avi,mkv|max:102400',
        ]);

        $virtual_video = VirtualVideo::find($id);

        $filename = '';
        if ($request->hasFile('video')) {
            $file = $request->file('video');
            @unlink(public_path('uploads/restaurant_videos/' . $virtual_video->video));
            $filename = date('YmdHi') . $file->getClientOriginalName();
            $file->move(public_path('uploads/restaurant_videos'), $filename);
        }

        $virtual_video->video = $filename;
        $virtual_video->save();

        $notification = array(
            'message' => 'Video Updated SuccessFully',
            'Alert-type' => 'success'
        );
        return redirect()->route('virtual.video.index')->with($notification);
    }

    // Delete a restaurant
    public function virtualVideoDestroy($id)
    {
        $virtual_video = VirtualVideo::find($id);
        @unlink(public_path('uploads/restaurant_videos/' . $virtual_video->video));
        $virtual_video->delete();
        $notification = array(
            'message' => 'Video Deleted Successfully',
            'Alert-type' => 'success'
        );
        return redirect()->route('virtual.video.index')->with($notification);
    }
}
