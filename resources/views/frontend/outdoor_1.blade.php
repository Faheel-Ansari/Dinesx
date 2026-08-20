@extends('frontend.body.head')
@section('title', 'DinesX | Table Selection')
@section('content')
@php
use Carbon\Carbon;
@endphp
<a href="#" id="back-to-top"></a>

<!-- page preloader begin -->
<div id="de-loader"></div>
<div class="no-bottom no-top" id="content">
    <section id="" class="relative ">
        <div class="container-fluid forms-margin">
            <div class="row g-4 gx-5 d-flex justify-content-center">
                <div class="col-lg-10 ">
                    <h2 class="text-center">{{ $restaurantData->name }}</h2>
                    <div class="d-flex flex-wrap justify-content-center gap-4">
                        <div class="person d-flex"><i class="fa-solid fa-person fs-5 me-2 text-dark"></i>
                            <h6>{{ $persons . __('msg.person') }}</h6>
                        </div>
                        <div class="date d-flex"><i class="fa-solid fa-calendar-days fs-5 me-2 text-dark"></i>
                            <h6>{{ date('l, F j', strtotime($date)) }}</h6>
                        </div>
                        <div class="location d-flex "><i class="fa-solid fa-location-dot fs-5 me-2 text-dark"></i>
                            <h6>{{ $location }}</h6>
                        </div>
                        <div class="time d-flex"><i class="fa-solid fa-clock fs-5 me-2 text-dark"></i>
                            <h6>{{ $time }}</h6>
                        </div>
                    </div>
                    <div class="d-flex flex-column justify-content-center align-items-center">
                        <h3 class="text-danger  mt-5"><strong>{{__('msg.table_mapping')}}</strong></h3>
                        <h5 class="mb-4 mt-3">{{__('msg.out_door')}}</h5>
                    </div>
                    <div class="d-flex align-items-center justify-content-center" style="position: relative">
                        <div class="col-12 pt-4 px-0 d-flex align-items-center justify-content-center flex-column">
                            <form action="{{route('dinesX.table',$time_id)}}" method="POST">
                                @csrf
                                <input type="hidden" name="time" value="{{ $time }}">
                                <input type="hidden" name="date" value="{{ $date }}">
                                <input type="hidden" name="persons" value="{{ $persons }}">
                                <input type="hidden" name="location" value="{{ $location }}">
                                <button type="submit" class="m-4 border-0 px-4 py-2 btn-secondary">{{__('msg.back')}}</button>
                            </form>
                            <div class="col-lg-8 col-12 border rounded-4 border-dark d-flex align-items-center justify-content-center flex-wrap gap-3 p-4">
                                @foreach($outdoortables as $table)
                                <form action="{{ route('dinesX.booking.outdoor', $table->id) }}" method="post" class="col-5 py-5 rounded-4 text-center border border-dark fs-4 ">
                                    @csrf
                                    <input type="hidden" name="location" value="{{ $location }}">
                                    <input type="hidden" name="rest_name" value="{{ $restaurantData->name }}">
                                    <input type="hidden" name="rest_id" value="{{ $restaurantData->id }}">
                                    <input type="hidden" name="rest_contact" value="{{ $restaurantData->contact }}">
                                    <input type="hidden" name="time" value="{{ $time }}">
                                    <input type="hidden" name="date" value="{{ $date }}">
                                    <input type="hidden" name="persons" value="{{ $persons }}">
                                    <button type="submit" class="col-12 no-bg border-0 fs-4">{{$table->table_name}}</button>
                                </form>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
</div>
</section>
</div>
@endsection
