@extends('resturent.resturent_dashboard')

@section('resturent')
<div class="page-wrapper">
    <div class="page-content">
        <!--breadcrumb-->
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
            <div class="breadcrumb-title pe-3">Store</div>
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
                    <form method="POST" action="{{ route('resturent.customers.update',$customer->id) }}">
                        @csrf
                        @method('put')
                        <div class="card">
                            <div class="card-body p-4">
                                <h5 class="mb-4">Add Customer</h5>
                                <div class="row g-3">
                                    <!-- Customer Name -->
                                    <div class="col-md-12 mb-3">
                                        <label for="name" class="form-label mb-0">Customer Name</label>
                                        <input type="text" value="{{ old('name',$customer->name) }}" class="form-control @error('name') is-invalid @enderror" id="name" name="name" placeholder="Customer Name">
                                        <span class="text-danger">{{ $errors->first('name') }}</span>
                                    </div>

                                    <!-- Customer Address -->
                                    <div class="col-md-12 mb-3">
                                        <label for="address" class="form-label mb-0">Customer Address</label>
                                        <input type="text" value="{{ old('address',$customer->address) }}" class="form-control @error('address') is-invalid @enderror" id="address" name="address" placeholder="Customer Address">
                                        <span class="text-danger">{{ $errors->first('address') }}</span>
                                    </div>

                                    <!-- Customer Contact Number -->
                                    <div class="col-md-12 mb-3">
                                        <label for="contact_no" class="form-label mb-0">Customer Contact Number</label>
                                        <input type="text" value="{{ old('contact_no',$customer->contact_no) }}" class="form-control @error('contact_no') is-invalid @enderror" id="contact_no" name="contact_no" placeholder="Customer Contact Number">
                                        <span class="text-danger">{{ $errors->first('contact_no') }}</span>
                                    </div>

                                    <!-- Restaurant Association -->
                                    <div class="col-md-12 mb-3">
                                        <label for="restaurant_id" class="form-label mb-0">Restaurant</label>
                                        <select class="form-control @error('restaurant_id') is-invalid @enderror" id="restaurant_id" name="restaurant_id">
                                            <option value="">Select Restaurant</option>
                                            @foreach($restaurants as $restaurant)
                                                <option value="{{ $restaurant->name }}" {{ old('restaurant_id',$restaurant->restaurant_id) == $restaurant->id ? 'selected' : '' }}>
                                                    {{ $restaurant->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <span class="text-danger">{{ $errors->first('restaurant_id') }}</span>
                                    </div>
                                    @php
                                    $time = $customer->time; // Yeh static value hai, isko $customer->time se replace karein
                                    // $time = $customer->time;
                                    $BreakingTime = explode(' to ', $time); // "to" ke aas paas spaces ko bhi consider karein

                                    $StartTime = trim($BreakingTime[0]); // Pehla Time
                                    $LastTime = trim($BreakingTime[1]); // Dusra Time
                                @endphp

                                <div class="col-md-12 mb-3">
                                    <label for="address" class="form-label mb-0">Time</label>

                                    <div class="input-group mb-3">
                                        <span class="input-group-text" id="basic-addon1">Starting Time</span>
                                        <input type="time" name="time"
                                            class="form-control @error('time') is-invalid @enderror"
                                            value="{{ old('time', $StartTime) }}" aria-label="Start Time"
                                            aria-describedby="basic-addon1">

                                        <span class="input-group-text" id="basic-addon1">Time End</span>
                                        <input type="time" name="lasttime"
                                            class="form-control @error('lasttime') is-invalid @enderror"
                                            value="{{ old('lasttime', $LastTime) }}" aria-label="End Time"
                                            aria-describedby="basic-addon1">
                                    </div>

                                    <span class="text-danger">{{ $errors->first('time') }}</span>
                                    <span class="text-danger">{{ $errors->first('lasttime') }}</span>
                                </div>

                                <div class="col-md-12 mb-3">
                                    <label for="contact_no" class="form-label mb-0">Table</label>
                                    <input type="text" value="{{ old('table',$customer->table) }}" class="form-control @error('table') is-invalid @enderror" id="table" name="table" placeholder="Customer Table">
                                    <span class="text-danger">{{ $errors->first('table') }}</span>
                                </div>

                                <div class="col-md-12 mb-3">
                                    <label for="contact_no" class="form-label mb-0">Chair</label>
                                    <input type="text" value="{{ old('chair',$customer->table) }}" class="form-control @error('chair') is-invalid @enderror" id="chair" name="chair" placeholder="Customer Chair">
                                    <span class="text-danger">{{ $errors->first('chair') }}</span>
                                </div>

                                <div class="col-md-12 mb-3">
                                    <label for="contact_no" class="form-label mb-0">Day </label>
                                    <input type="date" value="{{ old('day',$customer->table) }}" class="form-control @error('day') is-invalid @enderror" id="day" name="day" placeholder="Customer day">
                                    <span class="text-danger">{{ $errors->first('day') }}</span>
                                </div>

                                </div>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="col-md-12">
                            <div class="d-md-flex d-grid align-items-center gap-3">
                                <button type="submit" class="btn btn-primary px-4">Submit</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>


        </div>
    </div>
</div>
@endsection
