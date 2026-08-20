@extends('frontend.body.head')
@section('title', 'DinesX | Table Selection')
@section('content')
@php
use Carbon\Carbon;
@endphp
<a href="#" id="back-to-top"></a>

<div id="de-loader"></div>
<div class="no-bottom no-top" id="content">
    <section id="" class="relative ">
        <div class="container forms-margin">
            <div class="row g-4 gx-5">
                <div class="col-lg-12">
                    <h2>{{ $restaurantData->name }}</h2>
                    <div class="d-flex flex-wrap gap-4">
                        <div class="person d-flex"><i class="fa-solid fa-person fs-5 me-2 text-dark"></i>
                            <h6>{{ GoogleTranslate::trans($persons . ' Persons', app()->getLocale()) }}</h6>
                        </div>
                        <div class="date d-flex"><i class="fa-solid fa-calendar-days fs-5 me-2 text-dark"></i>
                            <h6>{{ date('l, F j', strtotime($date)) }}</h6>
                        </div>
                        <div class="location d-flex "><i class="fa-solid fa-location-dot fs-5 me-2 text-dark"></i>
                            <h6>{{ GoogleTranslate::trans($location, app()->getLocale()) }}</h6>
                        </div>
                        <div class="time d-flex"><i class="fa-solid fa-clock fs-5 me-2 text-dark"></i>
                            <h6>{{ $time }}</h6>
                        </div>

                    </div>
                    <div class="d-flex flex-column justify-content-center align-items-center">
                        {{-- <h3 class="text-danger  mt-5"><strong>{{ GoogleTranslate::trans('Table Mapping', app()->getLocale()) }}</strong></h3> --}}
                        <h5 class="mb-4 mt-3">{{ GoogleTranslate::trans('Select Table', app()->getLocale()) }}</h5>
                    </div>
                    <div class="d-flex flex-wrap align-items-center gap-4 justify-content-center">
                        @foreach ($tableData as $data)
                        @php
                        $isAvailable = true;
                        @endphp
                        @foreach ($bookingData as $booking)
                        @if ($booking->rest_id == $data->rest_id && $data->table_name == $booking->table_name && $date == $booking->date&& $time == $booking->time)
                        @php
                        $isAvailable = false;
                        @endphp
                        @endif
                        @endforeach
                        @if ($isAvailable)
                        <form name="booking_form" id="booking_form" class="position-relative z1000 col-lg-5 col-12 d-flex border-1 gap-2 rounded-4" method="post" action="{{ route('dinesX.booking', $data->id) }}">
                            @csrf
                            <input type="hidden" name="location" value="{{ $location }}">
                            <input type="hidden" name="rest_name" value="{{ $restaurantData->name }}">
                            <input type="hidden" name="rest_id" value="{{ $restaurantData->id }}">
                            <input type="hidden" name="rest_contact" value="{{ $restaurantData->contact }}">
                            <input type="hidden" name="time" value="{{ $time }}">
                            <input type="hidden" name="date" value="{{ $date }}">
                            <input type="hidden" name="persons" value="{{ $persons }}">
                            {{-- <input type="hidden" name="option" value="{{ $option }}">
                            <input type="hidden" name="price" value="{{ $price }}"> --}}
                            <button type="submit" class="col-12 p-4 d-flex flex-wrap no-bg border-0">

                                <div class="col-12 p-3 text-wrap">
                                    <h3 class="mb-0">{{ GoogleTranslate::trans('Table '.$data->table_name, app()->getLocale()) }}</h3>
                                    {{-- <p class="mb-0">{{ GoogleTranslate::trans('Chairs '.$data->no_chair, app()->getLocale()) }}</p> --}}
                                    {{-- <p class="mb-0">{{ GoogleTranslate::trans('Price £ '.$data->price, app()->getLocale()) }}</p> --}}
                                    {{-- <p class="mb-0">{{ GoogleTranslate::trans($data->table_desc, app()->getLocale()) }}</p> --}}
                                </div>
                                {{-- <div class="col-lg-7 col-md-4 col-12 d-flex overflow-hidden rounded-end-4 rounded-start-2">
                                    <img src="{{ asset('uploads/restaurant_img/' . $data->table_img) }}" height="250" width="100%" alt="">
                    </div> --}}
                    </button>
                    </form>
                    @else
                    <form name="booking_form" id="contact_form" class="position-relative z1000 col-lg-5 col-12 d-flex border-1 overflow-hidden border-danger gap-2 rounded-4">
                        <button disabled class="col-12 p-4 d-flex flex-wrap border-0">

                            <div class="col-12 p-3 text-wrap">
                                <h3>{{ GoogleTranslate::trans('Table '.$data->table_name, app()->getLocale()) }}</h3>
                                <h5 class="text-danger">{{GoogleTranslate::trans('Booked for '.$time.' slot', app()->getLocale()) }}</h5>
                                {{-- <p>{{ $data->table_desc }}</p> --}}
                            </div>
                            {{-- <div class="col-lg-7 col-md-4 col-12 d-flex overflow-hidden object-fit-none rounded-end-4 rounded-start-2">
                                    <img src="{{ asset('uploads/restaurant_img/' . $data->table_img) }}" height="250" width="100%" alt="">
                </div> --}}
                </button>
                </form>

                @endif
                @endforeach
            </div>
        </div>
</div>
</div>
</section>
</div>
@endsection
