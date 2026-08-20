@extends('restaurant.restaurant_dashboard')
@section('restaurant')
<div class="page-wrapper">
    <div class="page-content">
        <!--breadcrumb-->
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
            <div class="breadcrumb-title pe-3">Table</div>
            <div class="ps-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0">
                        <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a></li>
                        <li class="breadcrumb-item active" aria-current="page">Add Restaurant and Customer</li>
                    </ol>
                </nav>
            </div>
        </div>
        <!--end breadcrumb-->
        <div class="row">
            <div class="col-lg-12">
                <div class="border border-3 p-4 rounded">
                    <form method="POST" action="{{ route('table.update',$table->id) }}" enctype="multipart/form-data">
                        @csrf
                        @method('put')
                        <div class="card">
                            <div class="card-body p-4">
                                <h5 class="mb-4">Add Table</h5>
                                <div class="row g-3">
                                    <input type="hidden" name="role_id" value="{{ $role_id }}">
                                    <!-- Restaurant Name -->
                                    <div class="col-md-12 mb-3">
                                        <label for="table_name" class="form-label mb-0">Table Name</label>
                                        <input type="text" value="{{ old('table_name',$table->table_name) }}" class="form-control @error('table_name') is-invalid @enderror" id="table_name" name="table_name" placeholder="Enter table name">
                                        <span class="text-danger">{{ $errors->first('table_name') }}</span>
                                    </div>
                                    {{-- <div class="col-md-12 mb-3">
                                        <label for="price" class="form-label mb-0">Price</label>
                                        <input type="text" value="{{old('price',$table->price)}}" id="price" name="price" class="form-control @error('price') is-invalid @enderror" placeholder="Enter Table Pricing">
                                        <span class="text-danger">{{ $errors->first('price') }}</span>
                                    </div>
                                    <div class="col-md-12 mb-3">
                                        <label for="no_chair" class="form-label mb-0">No of Chairs</label>
                                        <input type="text" value="{{ old('no_chair',$table->no_chair) }}" class="form-control @error('no_chair') is-invalid @enderror" id="no_chair" name="no_chair" placeholder="Enter table name">
                                        <span class="text-danger">{{ $errors->first('no_chair') }}</span>
                                    </div>
                                    <div class="col-md-12 mb-3">
                                        <label for="table_desc" class="form-label mb-0">Table Description</label>
                                        <input type="text" value="{{old('table_desc',$table->table_desc)}}" id="table_desc" name="table_desc" class="form-control @error('table_desc') is-invalid @enderror" placeholder="Enter Table Description">
                                        <span class="text-danger">{{ $errors->first('table_desc') }}</span>
                                    </div>
                                    <div class="col-md-12 mb-3">
                                        <label for="table_img" class="form-label mb-0">Table Image</label>
                                        <input type="file" value="{{old('table_img',$table->table_img)}}" id="table_img" name="table_img" class="form-control @error('table_img') is-invalid @enderror">
                                        <span class="text-danger">{{ $errors->first('table_img') }}</span>
                                    </div> --}}
                                    <!-- Table Capacity -->
                                    {{-- <div class="col-md-12 mb-3">
                                        <label for="table_type" class="form-label mb-0">Table Type</label>
                                        <select name="table_type" class="form-control @error('table_type') is-invalid @enderror" id="table_type">
                                            <option value="0">~~ Please select ~~</option>
                                            <option value="solo" {{ $table->table_type == 'solo' ? 'selected' : '' }}>Solo</option>
                                            <option value="family" {{ $table->table_type == 'family' ? 'selected' : '' }}>Family</option>
                                            <option value="bussiness" {{ $table->table_type == 'bussiness' ? 'selected' : '' }}>Bussiness</option>
                                        </select>
                                        <span class="text-danger">{{ $errors->first('table_type') }}</span>
                                    </div> --}}
                                    {{-- <div class="col-md-12 mb-3">
                                        <label for="table_category" class="form-label mb-0">Table Category</label>
                                        <select name="table_category" class="form-control @error('table_category') is-invalid @enderror" id="table_category">
                                            <option value="0">~~ Please select ~~</option>
                                            <option value="indoor" {{ $table->table_category == 'indoor' ? 'selected' : '' }}>Indoor</option>
                                            <option value="outdoor" {{ $table->table_category == 'outdoor' ? 'selected' : '' }}>Outdoor</option>
                                        </select>
                                        <span class="text-danger">{{ $errors->first('table_category') }}</span>
                                    </div> --}}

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
