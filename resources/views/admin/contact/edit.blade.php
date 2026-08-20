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
                        <li class="breadcrumb-item active" aria-current="page">Contact</li>
                    </ol>
                </nav>
            </div>

        </div>
        <!--end breadcrumb-->
        <div class="row  mt-2">
            <div class="col-lg-12 ">
                <div class="border border-1 p-4 rounded">
                    <form method="post" action="{{route('admin.contact.update',$contact->id)}}">
                        @csrf
                        <div class="card ">
                            <div class="card-body p-4">
                                <h5 class="mb-4">Edit Contact</h5>
                                <form class="row g-3 ">
                                    <div class="col-md-12 mb-3">
                                        <label for="contact" class="form-label mb-0">contact Number</label>
                                        <input type="text" value="{{ old('contact',$contact->contact) }}" class="form-control @error('contact') is-invalid @enderror" id="contact" name="contact" placeholder="Enter contact number">
                                        <span class="text-danger">{{ $errors->first('contact') }}</span>
                                    </div>
                                    <div class="col-md-12 mb-3">
                                        <label for="email" class="form-label mb-0">Email Address</label>
                                        <input type="text" value="{{ old('email',$contact->email) }}" class="form-control @error('email') is-invalid @enderror" id="email" name="email" placeholder="Enter email address">
                                        <span class="text-danger">{{ $errors->first('email') }}</span>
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
