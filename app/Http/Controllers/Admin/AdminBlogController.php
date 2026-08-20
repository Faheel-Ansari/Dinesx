<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\BlogMainPage;
use Illuminate\Http\Request;

class AdminBlogController extends Controller
{
    public function blogCategory()
    {
        $categories = BlogCategory::orderBy('id', 'desc')->paginate(15);
        return view('admin.blog.category.index', compact('categories'));
    }
    public function blogCategoryCreate()
    {
        return view('admin.blog.category.add');
    }
    public function blogCategoryStore(Request $request)
    {
        $request->validate([
            'category' => 'required|unique:blog_category,category'
        ]);
        BlogCategory::create([
            'category' => $request->category
        ]);
        return redirect(route('admin.blog.category.index'));
    }
    public function blogCategoryEdit($id)
    {
        $category = BlogCategory::find($id);
        return view('admin.blog.category.edit', compact('category'));
    }
    public function blogCategoryUpdate(Request $request, $id)
    {
        $request->validate([
            'category' => 'required'
        ]);
        $category = BlogCategory::find($id);
        $category->category = $request->category;
        $category->save();
        return redirect(route('admin.blog.category.index'));
    }
    public function blogCategorydestroy($id)
    {
        $category = BlogCategory::find($id);
        $category->delete();
        return redirect(route('admin.blog.category.index'));
    }



    public function blog()
    {
        $blogs = Blog::with('category')->orderBy('id', 'desc')->paginate(15);
        return view('admin.blog.index', compact('blogs'));
    }
    public function blogCreate()
    {
        $categories = BlogCategory::get();
        return view('admin.blog.add', compact('categories'));
    }
    public function blogStore(Request $request)
    {
        $request->validate([
            'cid' => 'required',
            'title' => 'required',
            'img' => 'required',
            'descp' => 'required',
        ]);

        if ($request->file('img')) {
            $file = $request->file('img');
            $filename = date('YmdHi') . $file->getClientOriginalName();
            $file->move(public_path('uploads/admin_images'), $filename);
        }

        Blog::create([
            'cid' => $request->cid,
            'title' => $request->title,
            'img' => $filename,
            'descp' => $request->descp,
        ]);
        return redirect(route('admin.blog.index'));
    }
    public function blogEdit($id)
    {
        $blog = Blog::find($id);
        $categories = BlogCategory::get();
        return view('admin.blog.edit', compact('categories', 'blog'));
    }
    public function blogUpdate(Request $request, $id)
    {
        $request->validate([
            'cid' => 'required',
            'title' => 'required',
            'descp' => 'required',
        ]);
        $blog = Blog::find($id);

        if ($request->file('img')) {
            $file = $request->file('img');
            @unlink(public_path('uploads/admin_images/' . $blog->img));
            $filename = date('YmdHi') . $file->getClientOriginalName();
            $file->move(public_path('uploads/admin_images'), $filename);
        }

        $blog->cid = $request->cid;
        $blog->title = $request->title;
        if ($request->file('img')){
            $blog->img = $filename;
        }
        $blog->descp = $request->descp;
        $blog->save();
        return redirect(route('admin.blog.index'));
    }
    public function blogdestroy($id)
    {
        $blog = Blog::find($id);
        @unlink(public_path('uploads/admin_images/' . $blog->img));
        $blog->delete();
        return redirect(route('admin.blog.index'));
    }






    public function blogmainpage()
    {
        $data = BlogMainPage::first();
        return view('admin.blog.main_page.index', compact('data'));
    }
    public function blogmainpageCreate()
    {
        return view('admin.blog.main_page.add');
    }
    public function blogmainpageStore(Request $request)
    {
        $request->validate([
            'heading' => 'required',
            'title' => 'required',
            'image' => 'required',
        ]);

        if ($request->file('image')) {
            $file = $request->file('image');
            $filename = date('YmdHi') . $file->getClientOriginalName();
            $file->move(public_path('uploads/admin_images'), $filename);
        }

        BlogMainPage::create([
            'heading' => $request->heading,
            'title' => $request->title,
            'image' => $filename,
        ]);
        return redirect(route('admin.blog.main.page'));
    }
    public function blogmainpageEdit($id)
    {
        $data = BlogMainPage::find($id);
        return view('admin.blog.main_page.edit', compact( 'data'));
    }
    public function blogmainpageUpdate(Request $request, $id)
    {
         $request->validate([
            'heading' => 'required',
            'title' => 'required',
        ]);
        $data = BlogMainPage::find($id);

        if ($request->file('image')) {
            $file = $request->file('image');
            @unlink(public_path('uploads/admin_images/' . $data->image));
            $filename = date('YmdHi') . $file->getClientOriginalName();
            $file->move(public_path('uploads/admin_images'), $filename);
        }

        $data->heading = $request->heading;
        $data->title = $request->title;
        if ($request->file('image')){
            $data->image = $filename;
        }
        $data->save();
        return redirect(route('admin.blog.main.page'));
    }
}
