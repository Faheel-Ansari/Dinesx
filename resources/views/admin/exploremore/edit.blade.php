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
                        <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a></li>
                        <li class="breadcrumb-item active" aria-current="page">Explore More Cards</li>
                    </ol>
                </nav>
            </div>
        </div>
        <!--end breadcrumb-->
        <div class="row">
            <div class="col-lg-12">
                <div class="border border-3 p-4 rounded">
                    <form method="POST" action="{{ route('admin.explore.update',$explore_more->id) }}" enctype="multipart/form-data">
                        @csrf
                        @method('put')
                        <div class="card">
                            <div class="card-body p-4">
                                <h5 class="mb-4">Edit Card</h5>
                                <div class="row g-3">

                                    <!-- Restaurant Name -->
                                    <div class="col-md-12 mb-3">
                                        <label for="explore_more_name" class="form-label mb-0">Card Name</label>
                                        <input type="text" value="{{ old('explore_more_name',$explore_more->explore_more_name) }}" class="form-control @error('explore_more_name') is-invalid @enderror" id="explore_more_name" name="explore_more_name" placeholder="Enter Card name">
                                        <span class="text-danger">{{ $errors->first('explore_more_name') }}</span>
                                    </div>
                                    <div class="col-md-12 mb-3">
                                        <label for="explore_more_img" class="form-label mb-0">Card Image</label>
                                        <input type="file" value="{{ old('explore_more_img', $explore_more->explore_more_img) }}" class="form-control @error('explore_more_img') is-invalid @enderror" id="explore_more_img" name="explore_more_img">
                                        <span class="text-danger">{{ $errors->first('explore_more_img') }}</span>
                                    </div>

                                    <div class="col-md-12">
                                        <div class="d-md-flex d-grid align-items-center gap-3">
                                            <button type="submit" class="btn btn-primary px-4">Submit</button>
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
