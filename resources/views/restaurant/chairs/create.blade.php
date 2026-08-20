@extends('restaurant.restaurant_dashboard')
@section('restaurant')
    <div class="page-wrapper">
        <div class="page-content">
            <!--breadcrumb-->
            <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
                <div class="breadcrumb-title pe-3">Chair</div>
                <div class="ps-3">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 p-0">
                            <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a></li>
                            <li class="breadcrumb-item active" aria-current="page">Add Chairs</li>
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
                                <div class="ms-auto"><a href="{{ route('restaurants.create') }}"
                                        class="btn btn-primary radius-30 mt-2 mt-lg-0">
                                        <i class="bx bxs-plus-square"></i>Add Restaurant details</a>
                                </div>
                            </div>
                        @elseif($tables->count() == 0)
                            <div class="alert d-flex alert-warning">
                                <p> Please add table first</p>
                                <div class="ms-auto"><a href="{{ route('table.create') }}"
                                        class="btn btn-primary radius-30 mt-2 mt-lg-0">
                                        <i class="bx bxs-plus-square"></i>Add Table</a>
                                </div>
                            </div>
                        @else
                            <form method="POST" action="{{ route('chair.store') }}">
                                @csrf
                                <div class="card">
                                    <div class="card-body p-4">
                                        <h5 class="mb-4">Add Chair</h5>
                                        <div class="row g-3">
                                            <input type="hidden" name="rest_id" value="{{ $role_id }}">
                                            {{-- <input type="hidden" name="table_id" value=""> --}}
                                            <!-- Restaurant Name -->
                                            <div class="col-md-12 mb-3">
                                                <label for="no_chair" class="form-label mb-0">No. of Chairs</label>
                                                <input type="text" value="{{ old('no_chair') }}"
                                                    class="form-control @error('no_chair') is-invalid @enderror"
                                                    id="no_chair" name="no_chair"
                                                    placeholder="Enter Number of Chairs per Table">
                                                <span class="text-danger">{{ $errors->first('no_chair') }}</span>
                                            </div>

                                            <!-- Table Capacity -->
                                            <div class="col-md-12 mb-3">
                                                <label for="table_name" class="form-label mb-0">Table Name</label>
                                                <select name="table_name"
                                                    class="form-control @error('table_name') is-invalid @enderror"
                                                    id="table_name">
                                                    <option value="{{ null }}">~~ Please select ~~</option>
                                                    @foreach ($tables as $table)
                                                        <option value="{{ $table->table_name }}">
                                                            {{ $table->table_name }}</option>
                                                    @endforeach

                                                </select>
                                                {{-- <input name="number" value="{{ old('table_name') }}" class="form-control @error('table_name') is-invalid @enderror" id="table_name" name="table_name" placeholder="Table name"> --}}
                                                <span class="text-danger">{{ $errors->first('table_name') }}</span>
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

                    {{-- <div class="col-lg-12">
                        <div class="border border-3 p-4 rounded">
                            <form method="POST" action="{{ route('admin.restaurants.store') }}">
                                @csrf
                                <div class="card">
                                    <div class="card-body p-4">
                                        <h5 class="mb-4">Add Restaurant</h5>
                                        <div class="row g-3">
                                            <div class="restaurants text-center">
                                                <h4>Seats Available</h4>
                                            </div>
                                            <div class="seats d-inline-flex">
                                                <ul class="">
                                                    <div class="box"></div>
                                                    <div class="box"></div>
                                                    <div class="box"></div>
                                                    <div class="box"></div>
                                                    <div class="box"></div>
                                                    <div class="box"></div>
                                                    <div class="box"></div>
                                                    <div class="box"></div>
                                                    <div class="box"></div>
                                                    <div class="box"></div>
                                                    <div class="box"></div>
                                                    <div class="box"></div>
                                                    <div class="box"></div>
                                                    <div class="box"></div>
                                                    <div class="box"></div>
                                                    <div class="box"></div>
                                                    <div class="box"></div>
                                                    <div class="box"></div>
                                                    <div class="box"></div>
                                                    <div class="box"></div>
                                                    <div class="box"></div>
                                                    <div class="box"></div>
                                                </ul>
                                            </div>



                                        </div>

                                    </div>
                                </div>
                            </form>
                        </div>


                    </div> --}}
                </div>

            </div>
        @endsection
