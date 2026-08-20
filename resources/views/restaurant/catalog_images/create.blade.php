@extends('restaurant.restaurant_dashboard')
@section('restaurant')
<div class="page-wrapper">
    <div class="page-content">
        <!--breadcrumb-->
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
            <div class="breadcrumb-title pe-3">Catalog Images</div>
            <div class="ps-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0">
                        <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a></li>
                        <li class="breadcrumb-item active" aria-current="page">Add Catalog Images</li>
                    </ol>
                </nav>
            </div>
        </div>
        <!--end breadcrumb-->
        <div class="row">
            <div class="col-lg-12">
                <div class="border border-3 p-4 rounded">
                    @if ($restaurant == null)
                    <div class="alert d-flex alert-warning">
                        <p> Please add your details first</p>
                        <div class="ms-auto"><a href="{{ route('restaurants.create') }}" class="btn btn-primary radius-30 mt-2 mt-lg-0">
                                <i class="bx bxs-plus-square"></i>Add Restaurant details</a>
                        </div>
                    </div>
                    @else
                    <form method="POST" action="{{ route('catalog.image.store') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="card">
                            <div class="card-body p-4">
                                <h5 class="mb-4">Add Catalog Images</h5>
                                <div class="row g-3">
                                    <input type="hidden" name="rest_id" value="{{ $restaurant->id }}">
                                    <input type="hidden" name="role_id" value="{{ $id }}">
                                    <!-- Restaurant Name -->
                                    <h4>You can only add 5 images.</h4>
                                    <div class="col-md-12 mb-3">
                                        <label for="catalog_img" class="form-label mb-0">Catalog Image</label>
                                        <input type="file" value="{{ old('catalog_img') }}" class="form-control @error('catalog_img') is-invalid @enderror" id="catalog_img" name="catalog_img" placeholder="Enter Number of Chairs per Table">
                                        <span class="text-danger">{{ $errors->first('catalog_img') }}</span>
                                    </div>
                                    {{-- <div class="col-md-12 mb-3">
                                        <label for="catalog_img_2" class="form-label mb-0">Catalog Image 2</label>
                                        <input type="file" value="{{ old('catalog_img_2') }}" class="form-control @error('catalog_img_2') is-invalid @enderror" id="catalog_img_2" name="catalog_img_2" placeholder="Enter Number of Chairs per Table">
                                        <span class="text-danger">{{ $errors->first('catalog_img_2') }}</span>
                                    </div>
                                    <div class="col-md-12 mb-3">
                                        <label for="catalog_img_3" class="form-label mb-0">Catalog Image 3</label>
                                        <input type="file" value="{{ old('catalog_img_3') }}" class="form-control @error('catalog_img_3') is-invalid @enderror" id="catalog_img_3" name="catalog_img_3" placeholder="Enter Number of Chairs per Table">
                                        <span class="text-danger">{{ $errors->first('catalog_img_3') }}</span>
                                    </div>
                                    <div class="col-md-12 mb-3">
                                        <label for="catalog_img_4" class="form-label mb-0">Catalog Image 4</label>
                                        <input type="file" value="{{ old('catalog_img_4') }}" class="form-control @error('catalog_img_4') is-invalid @enderror" id="catalog_img_4" name="catalog_img_4" placeholder="Enter Number of Chairs per Table">
                                        <span class="text-danger">{{ $errors->first('catalog_img_4') }}</span>
                                    </div>
                                    <div class="col-md-12 mb-3">
                                        <label for="catalog_img_5" class="form-label mb-0">Catalog Image 5</label>
                                        <input type="file" value="{{ old('catalog_img_5') }}" class="form-control @error('catalog_img_5') is-invalid @enderror" id="catalog_img_5" name="catalog_img_5" placeholder="Enter Number of Chairs per Table">
                                        <span class="text-danger">{{ $errors->first('catalog_img_5') }}</span>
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
                    @endif
                </div>


            </div>

        </div>
    </div>
</div>
@endsection
