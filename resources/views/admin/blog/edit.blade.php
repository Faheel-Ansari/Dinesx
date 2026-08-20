@extends('admin.admin_dashboard')
@section('admin')
<div class="page-wrapper">
    <div class="page-content">
        <!--breadcrumb-->
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
            <div class="breadcrumb-title pe-3">Admin</div>
            <div class="ps-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0">
                        <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">Blog Category Add</li>
                    </ol>
                </nav>
            </div>
        </div>
        <!--end breadcrumb-->
        <div class="row  mt-2">
            <div class="col-lg-12 ">
                <div class="border border-1 p-4 rounded">
                    <form method="post" action="{{route('admin.blog.update',$blog->id)}}" enctype="multipart/form-data">
                        @csrf
                        <div class="card">
                            <div class="card-body p-4">
                                <div class="col-md-12 mb-3">
                                    <label for="cid" class="form-label mb-0">Select Category</label>
                                    <select class="form-control @error('cid') is-invalid @enderror" id="cid" name="cid">
                                        <option value="null">~~please select~~</option>
                                        @foreach($categories as $category)
                                        <option value="{{$category->id}}" @if($category->category == $blog->category->category) selected @endif>{{$category->category}}</option>
                                        @endforeach
                                    </select>
                                    <span class="text-danger">{{ $errors->first('cid') }}</span>
                                </div>
                                <div class="col-md-12 mb-3">
                                    <label for="title" class="form-label mb-0">Title</label>
                                    <input type="text" class="form-control @error('title') is-invalid @enderror" value="{{$blog->title}}" id="title" name="title">
                                    <span class="text-danger">{{ $errors->first('title') }}</span>
                                </div>
                                <div class="col-md-12 mb-3">
                                    <label for="img" class="form-label mb-0">Image</label>
                                    <input type="file" class="form-control @error('img') is-invalid @enderror" id="img" name="img">
                                    <span class="text-danger">{{ $errors->first('img') }}</span>
                                </div>
                                <div class="col-md-12 mb-3">
                                    <label for="descp" class="form-label mb-0">Details</label>
                                    <textarea class="form-control @error('descp') is-invalid @enderror" id="blogdescp" name="descp">{{$blog->descp}}</textarea>
                                    <span class="text-danger">{{ $errors->first('descp') }}</span>
                                </div>
                                <div class="col-md-12">
                                    <div class="d-md-flex d-grid align-items-center gap-3">
                                        <button type="submit" class="btn btn-primary px-4">Submit</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
