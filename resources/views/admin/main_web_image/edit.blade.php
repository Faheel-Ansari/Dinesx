@extends('admin.admin_dashboard')

@section('admin')
<div class="page-wrapper">
    <div class="page-content">
        <!--breadcrumb-->
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
            <div class="breadcrumb-title pe-3">Main Web Image</div>
            <div class="ps-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0">
                        <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a></li>
                        <li class="breadcrumb-item active" aria-current="page">Edit Main Image</li>
                    </ol>
                </nav>
            </div>
        </div>
        <!--end breadcrumb-->
        <div class="row">
            <div class="col-lg-12">
                <div class="border border-3 p-4 rounded">
                    <form method="POST" action="{{ route('admin.mainimage.update',$main_img->id) }}" enctype="multipart/form-data">
                        @csrf
                        @method('put')
                        <div class="card">
                            <div class="card-body p-4">
                                <h5 class="mb-4">Edit Main Image</h5>
                                <div class="row g-3">

                                    <!-- Restaurant Name -->
                                    <div class="col-md-12 mb-3">
                                        <label for="img" class="form-label mb-0">Select Image</label>
                                        <input type="file" value="{{ old('img') }}" class="form-control @error('img') is-invalid @enderror" id="img" name="img">
                                        <span class="text-danger">{{ $errors->first('img') }}</span>
                                    </div>

                                    <div class="col-md-12">
                                        <div class="d-md-flex d-grid align-items-center gap-3">
                                            <button type="submit" class="btn btn-primary px-4">Update</button>
                                        </div>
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
