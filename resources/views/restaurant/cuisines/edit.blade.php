@extends('restaurant.restaurant_dashboard')
@section('restaurant')
<div class="page-wrapper">
    <div class="page-content">
        <!--breadcrumb-->
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
            <div class="breadcrumb-title pe-3">Restaurant</div>
            <div class="ps-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0">
                        <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a></li>
                        <li class="breadcrumb-item active" aria-current="page">Edit Cuisine</li>
                    </ol>
                </nav>
            </div>
        </div>
        <!--end breadcrumb-->
        <div class="row">
            <div class="col-lg-12">
                <div class="border border-3 p-4 rounded">
                    <form method="POST" action="{{ route('cuisine.update',$cuisine->id) }}">
                        @csrf
                        @method('put')
                        <div class="card">
                            <div class="card-body p-4">
                                <h5 class="mb-4">Edit Cuisine Name</h5>
                                <div class="row g-3">
                                    <input type="hidden" name="rest_id" value="{{ $restaurant->id }}">
                                    <input type="hidden" name="role_id" value="{{ $role_id }}">
                                    <div class="col-md-12 mb-3">
                                        <label for="cuisine_name" class="form-label mb-0">Cuisine Name</label>
                                        <input type="text" value="{{ old('cuisine_name',$cuisine->cuisine_name) }}" class="form-control @error('cuisine_name') is-invalid @enderror" id="cuisine_name" name="cuisine_name" placeholder="Enter Cuisine Name">
                                        <span class="text-danger">{{ $errors->first('cuisine_name') }}</span>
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
