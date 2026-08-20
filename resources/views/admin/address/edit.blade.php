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
                        <li class="breadcrumb-item active" aria-current="page">Address</li>
                    </ol>
                </nav>
            </div>

        </div>
        <!--end breadcrumb-->
        <div class="row  mt-2">
            <div class="col-lg-12 ">
                <div class="border border-1 p-4 rounded">
                    <form method="post" action="{{route('admin.address.update',$address->id)}}">
                        @csrf
                        <div class="card ">
                            <div class="card-body p-4">
                                <h5 class="mb-4">Edit Address</h5>
                                <form class="row g-3 ">


                                    <div class="col-md-12 mb-3">
                                        <label for="city" class="form-label mb-0">City Name</label>
                                        <input type="text" value="{{ old('city',$address->city) }}" class="form-control @error('city') is-invalid @enderror" id="city" name="city" placeholder="Enter city">
                                        <span class="text-danger">{{ $errors->first('city') }}</span>
                                    </div>


                                    <div class="col-md-12 mb-3">
                                        <label for="address" class="form-label mb-0">Address</label>
                                        <input type="text" value="{{ old('address',$address->address) }}" class="form-control @error('address') is-invalid @enderror" id="address" name="address" placeholder="Enter Address">
                                        <span class="text-danger">{{ $errors->first('address') }}</span>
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
