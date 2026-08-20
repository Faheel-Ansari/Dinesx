@extends('restaurant.restaurant_dashboard')
@section('restaurant')
<div class="page-wrapper">
    <div class="page-content">
        <!--breadcrumb-->
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
            <div class="breadcrumb-title pe-3">Seating option</div>
            <div class="ps-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0">
                        <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a></li>
                        <li class="breadcrumb-item active" aria-current="page">Add Seating Options</li>
                    </ol>
                </nav>
            </div>
        </div>
        <!--end breadcrumb-->
        <div class="row">
            <div class="col-lg-12">
                <div class="border border-3 p-4 rounded">
                    @if($restaurant == NULL)
                    <div class="alert d-flex alert-warning">
                        <p> Please add your details first</p>
                        <div class="ms-auto"><a href="{{ route('restaurants.create') }}" class="btn btn-primary radius-30 mt-2 mt-lg-0">
                                <i class="bx bxs-plus-square"></i>Add Restaurant details</a>
                        </div>
                    </div>
                    @else
                    <form method="POST" action="{{ route('seating.store') }}">
                        @csrf
                        <div class="card">
                            <div class="card-body p-4">
                                <h5 class="mb-4">Add Options</h5>
                                <div class="row g-3">
                                    <input type="hidden" name="rest_id" value="{{ $restaurant->id }}">
                                    <input type="hidden" name="role_id" value="{{ $role_id }}">
                                    <input type="hidden" name="rest_name" value="{{ $restaurant->name }}">
                                    <div class="show_item">
                                        <div class="row mb-3 gap-4 d-flex align-items-end">
                                            <div class="col-md-9">
                                                <label for="seating_option" class="form-label mb-0">Seating Options</label>
                                                <select class="form-control @error('seating_option') is-invalid @enderror" id="seating_option" name="seating_option">
                                                    <option value="null">-- please select --</option>
                                                    <option value="bar">Bar</option>
                                                    <option value="counter">Counter</option>
                                                    <option value="standard">Standard</option>
                                                    <option value="hightop">High Top</option>
                                                    <option value="outdoor">Outdoor</option>

                                                </select>
                                                <span class="text-danger">{{ $errors->first('seating_option') }}</span>
                                            </div>
                                            <div class="col-md-9">
                                                <label for="price" class="form-label mb-0">Price</label>
                                                <input type="number" class="form-control @error('price') is-invalid @enderror" id="price" name="price">
                                                <span class="text-danger">{{ $errors->first('price') }}</span>
                                            </div>
                                        </div>
                                        {{-- append elements..  --}}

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

                    @endif
                </div>


            </div>

        </div>
    </div>
</div>


@endsection
