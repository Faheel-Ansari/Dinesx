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
    {{-- <div id="top"></div>
            <section id="subheader" class="relative jarallax text-light">
                @if ($main_img != null)
                <img src="{{ asset('uploads/admin_images/'.$main_img->main_web_img) }}" class="jarallax-img" alt="">
    @else
    <div class="de-overlay"></div>
    @endif
    <div class="container relative z-index-1000">
        <div class="row justify-content-center">
            <div class="col-lg-6 text-center ">
                <div class="bg-dark py-5 px-3">

                    <h1>Dine's X.com</h1>
                    <p class="mt-3 lead">YONDER CARD</p>
                </div>
            </div>
        </div>
    </div>
    </section> --}}
    <section id="" class="relative ">
        <div class="container-fluid forms-margin">
            <div class="row g-4 gx-5 d-flex justify-content-center">
                <div class="col-lg-10 ">
                    <h2 class="text-center">{{ $restaurantData->name }}</h2>
                    <div class="d-flex flex-wrap justify-content-center gap-4">
                        <div class="person d-flex"><i class="fa-solid fa-person fs-5 me-2 text-dark"></i>
                            <h6>{{$persons. __('msg.person') }}</h6>
                        </div>
                        <div class="date d-flex"><i class="fa-solid fa-calendar-days fs-5 me-2 text-dark"></i>
                            <h6>{{ date('l, F j', strtotime($date)) }}</h6>
                        </div>
                        <div class="location d-flex "><i class="fa-solid fa-location-dot fs-5 me-2 text-dark"></i>
                            <h6>{{$location }}</h6>
                        </div>
                        <div class="time d-flex"><i class="fa-solid fa-clock fs-5 me-2 text-dark"></i>
                            <h6>{{ $time }}</h6>
                        </div>
                    </div>
                    <div class="d-flex flex-column justify-content-center align-items-center">
                        <h3 class="text-danger  mt-5"><strong>{{__('msg.table_mapping')}}</strong></h3>
                        <h5 class="mb-4 mt-3">{{__('msg.select_table')}}</h5>
                    </div>
                    <div class="d-flex align-items-center justify-content-center" style="position: relative">
                        @php
                        $table_names = [];
                        $table_id = [];
                        $table_availability = [];
                        @endphp
                        @foreach ($tableData as $data)
                        @php
                        $table_names[] = $data->table_name;
                        $table_id[] = $data->id;

                        $isAvailable = true;
                        foreach ($bookingData as $booking) {
                        if (
                        $booking->date == $date &&
                        $booking->time == $time &&
                        $booking->rest_id == $data->rest_id &&
                        $booking->table_name == $data->table_name
                        ) {
                        $isAvailable = false;
                        break;
                        }
                        }

                        $table_availability[] = $isAvailable;
                        @endphp
                        @endforeach
                        {{-- <form name="booking_form" id="contact_form" class="position-relative z1000 col-lg-5 col-12 d-flex  border-1 gap-2 rounded-4" method="post" action="{{ route('dinesX.booking', $data->id) }}"> --}}

                        {{-- <input type="hidden" name="option" value="{{ $option }}">
                        <input type="hidden" name="price" value="{{ $price }}"> --}}
                        <div class="row rounded-3 pt-4 px-0 border  border-dark">
                            <div class="row p-0 m-0">
                                <div class="col-lg-6 col-md-12 border-end border-dark">
                                    <div class="col-lg-12 col-md-8 col-12 d-flex rounded-top-3 border  border-bottom border-dark">
                                        <div class="col-3 py-2 text-center border-end border-dark">{{__('msg.level1')}}</div>
                                        <div class="col-3 py-2 text-center border-end border-dark">
                                            <form action="{{route('dinesX.table.lowerfloor',$time_id)}}" method="POST">
                                                @csrf
                                                <input type="hidden" name="time" value="{{ $time }}">
                                                <input type="hidden" name="date" value="{{ $date }}">
                                                <input type="hidden" name="persons" value="{{ $persons }}">
                                                <input type="hidden" name="location" value="{{ $location }}">
                                                <button type="submit" class="no-bg border-0">{{__('msg.lower_floor')}}</button>
                                            </form>
                                        </div>
                                        <div class="col-3 py-2 text-center border-end border-dark">
                                            <form action="{{route('dinesX.table.rooftop',$time_id)}}" method="POST">
                                                @csrf
                                                <input type="hidden" name="time" value="{{ $time }}">
                                                <input type="hidden" name="date" value="{{ $date }}">
                                                <input type="hidden" name="persons" value="{{ $persons }}">
                                                <input type="hidden" name="location" value="{{ $location }}">
                                                <button type="submit" class="no-bg border-0">{{__('msg.roof_top')}}</button>
                                            </form>
                                        </div>
                                        <div class="col-3 py-2 text-center ">
                                            <form action="{{route('dinesX.table.outdoor',$time_id)}}" method="POST">
                                                @csrf
                                                <input type="hidden" name="time" value="{{ $time }}">
                                                <input type="hidden" name="date" value="{{ $date }}">
                                                <input type="hidden" name="persons" value="{{ $persons }}">
                                                <input type="hidden" name="location" value="{{ $location }}">
                                                <button type="submit" class="no-bg border-0">{{__('msg.out_door')}}</button>
                                            </form>
                                        </div>
                                    </div>
                                    <div class="col-lg-11 col-md-11 col-11 border-bottom  border-dark p-4"></div>
                                    <div class="col-lg-11 d-flex justify-content-evenly align-items-center p-3">
                                        @if ($table_availability[0])
                                        <span class="col-lg-3 col-md-4 col-5 text-center">
                                            <form action="{{ route('dinesX.booking', $table_id[0]) }}" method="post" class="col-12 rounded-3 ">
                                                @csrf
                                                <input type="hidden" name="location" value="{{ $location }}">
                                                <input type="hidden" name="rest_name" value="{{ $restaurantData->name }}">
                                                <input type="hidden" name="rest_id" value="{{ $restaurantData->id }}">
                                                <input type="hidden" name="rest_contact" value="{{ $restaurantData->contact }}">
                                                <input type="hidden" name="time" value="{{ $time }}">
                                                <input type="hidden" name="date" value="{{ $date }}">
                                                <input type="hidden" name="persons" value="{{ $persons }}">
                                                <button type="submit" class="col-12 bg-transparent p-4">{{$table_names[0]}}</button>
                                            </form>
                                            <p>4 Paks</p>
                                        </span>
                                        @else
                                        <span class="col-lg-3 col-md-4 col-5 text-center">
                                            <form class="col-12 rounded-3">
                                                @csrf
                                                <input type="hidden" name="location" value="{{ $location }}">
                                                <input type="hidden" name="rest_name" value="{{ $restaurantData->name }}">
                                                <input type="hidden" name="rest_id" value="{{ $restaurantData->id }}">
                                                <input type="hidden" name="rest_contact" value="{{ $restaurantData->contact }}">
                                                <input type="hidden" name="time" value="{{ $time }}">
                                                <input type="hidden" name="date" value="{{ $date }}">
                                                <input type="hidden" name="persons" value="{{ $persons }}">
                                                <button class="col-12 btn-danger p-4" disabled>{{$table_names[0]}}</button>
                                            </form>
                                            <p class="text-danger">4 Paks</p>
                                        </span>
                                        @endif
                                        @if ($table_availability[1])
                                        <span class="col-lg-3 col-md-4 col-5 text-center">
                                            <form action="{{ route('dinesX.booking', $table_id[1]) }}" method="post" class="col-12 rounded-3 ">
                                                @csrf
                                                <input type="hidden" name="location" value="{{ $location }}">
                                                <input type="hidden" name="rest_name" value="{{ $restaurantData->name }}">
                                                <input type="hidden" name="rest_id" value="{{ $restaurantData->id }}">
                                                <input type="hidden" name="rest_contact" value="{{ $restaurantData->contact }}">
                                                <input type="hidden" name="time" value="{{ $time }}">
                                                <input type="hidden" name="date" value="{{ $date }}">
                                                <input type="hidden" name="persons" value="{{ $persons }}">
                                                <button type="submit" class="col-12 bg-transparent p-4">{{$table_names[1]}}</button>
                                            </form>
                                            <p>6 Paks</p>
                                        </span>
                                        @else
                                        <span class="col-lg-3 col-md-4 col-5 text-center">
                                            <form class="col-12 rounded-3 ">
                                                @csrf
                                                <input type="hidden" name="location" value="{{ $location }}">
                                                <input type="hidden" name="rest_name" value="{{ $restaurantData->name }}">
                                                <input type="hidden" name="rest_id" value="{{ $restaurantData->id }}">
                                                <input type="hidden" name="rest_contact" value="{{ $restaurantData->contact }}">
                                                <input type="hidden" name="time" value="{{ $time }}">
                                                <input type="hidden" name="date" value="{{ $date }}">
                                                <input type="hidden" name="persons" value="{{ $persons }}">
                                                <button class="col-12 btn-danger p-4" disabled>{{$table_names[1]}}</button>
                                            </form>
                                            <p class="text-danger">6 Paks</p>
                                        </span>
                                        @endif
                                    </div>
                                    <div class="col-lg-11 d-flex justify-content-evenly align-items-center p-3">
                                        @if ($table_availability[2])
                                        <span class="col-lg-3 col-md-4 col-5 text-center">
                                            <form action="{{ route('dinesX.booking', $table_id[2]) }}" method="post" class="col-12 rounded-3 ">
                                                @csrf
                                                <input type="hidden" name="location" value="{{ $location }}">
                                                <input type="hidden" name="rest_name" value="{{ $restaurantData->name }}">
                                                <input type="hidden" name="rest_id" value="{{ $restaurantData->id }}">
                                                <input type="hidden" name="rest_contact" value="{{ $restaurantData->contact }}">
                                                <input type="hidden" name="time" value="{{ $time }}">
                                                <input type="hidden" name="date" value="{{ $date }}">
                                                <input type="hidden" name="persons" value="{{ $persons }}">
                                                <button type="submit" class="col-12 bg-transparent p-4">{{$table_names[2]}}</button>
                                            </form>
                                            <p>4 Paks</p>
                                        </span>
                                        @else
                                        <span class="col-lg-3 col-md-4 col-5 text-center">
                                            <form class="col-12 rounded-3 ">
                                                @csrf
                                                <input type="hidden" name="location" value="{{ $location }}">
                                                <input type="hidden" name="rest_name" value="{{ $restaurantData->name }}">
                                                <input type="hidden" name="rest_id" value="{{ $restaurantData->id }}">
                                                <input type="hidden" name="rest_contact" value="{{ $restaurantData->contact }}">
                                                <input type="hidden" name="time" value="{{ $time }}">
                                                <input type="hidden" name="date" value="{{ $date }}">
                                                <input type="hidden" name="persons" value="{{ $persons }}">
                                                <button class="col-12 btn-danger p-4" disabled>{{$table_names[2]}}</button>
                                            </form>
                                            <p class="text-danger">6 Paks</p>
                                        </span>
                                        @endif
                                        @if ($table_availability[3])
                                        <span class="col-lg-3 col-md-4 col-5 text-center">
                                            <form action="{{ route('dinesX.booking', $table_id[3]) }}" method="post" class="col-12 rounded-3 ">
                                                @csrf
                                                <input type="hidden" name="location" value="{{ $location }}">
                                                <input type="hidden" name="rest_name" value="{{ $restaurantData->name }}">
                                                <input type="hidden" name="rest_id" value="{{ $restaurantData->id }}">
                                                <input type="hidden" name="rest_contact" value="{{ $restaurantData->contact }}">
                                                <input type="hidden" name="time" value="{{ $time }}">
                                                <input type="hidden" name="date" value="{{ $date }}">
                                                <input type="hidden" name="persons" value="{{ $persons }}">
                                                <button type="submit" class="col-12 bg-transparent p-4">{{$table_names[3]}}</button>
                                            </form>
                                            <p>8 Paks</p>
                                        </span>
                                        @else
                                        <span class="col-lg-3 col-md-4 col-5 text-center">
                                            <form class="col-12 rounded-3 ">
                                                @csrf
                                                <input type="hidden" name="location" value="{{ $location }}">
                                                <input type="hidden" name="rest_name" value="{{ $restaurantData->name }}">
                                                <input type="hidden" name="rest_id" value="{{ $restaurantData->id }}">
                                                <input type="hidden" name="rest_contact" value="{{ $restaurantData->contact }}">
                                                <input type="hidden" name="time" value="{{ $time }}">
                                                <input type="hidden" name="date" value="{{ $date }}">
                                                <input type="hidden" name="persons" value="{{ $persons }}">
                                                <button class="col-12 btn-danger p-4" disabled>{{$table_names[3]}}</button>
                                            </form>
                                            <p class="text-danger">8 Paks</p>
                                        </span>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-12">
                                    <div class="col-lg-11 d-flex justify-content-evenly align-items-center p-3">
                                        @if ($table_availability[4])
                                        <span class="col-lg-3 col-md-4 col-5 text-center">
                                            <form action="{{ route('dinesX.booking', $table_id[4]) }}" method="post" class="col-12 rounded-3 ">
                                                @csrf
                                                <input type="hidden" name="location" value="{{ $location }}">
                                                <input type="hidden" name="rest_name" value="{{ $restaurantData->name }}">
                                                <input type="hidden" name="rest_id" value="{{ $restaurantData->id }}">
                                                <input type="hidden" name="rest_contact" value="{{ $restaurantData->contact }}">
                                                <input type="hidden" name="time" value="{{ $time }}">
                                                <input type="hidden" name="date" value="{{ $date }}">
                                                <input type="hidden" name="persons" value="{{ $persons }}">
                                                <button type="submit" class="col-12 bg-transparent p-4">{{$table_names[4]}}</button>
                                            </form>
                                            <p>10 Paks</p>
                                        </span>
                                        @else
                                        <span class="col-lg-3 col-md-4 col-5 text-center">
                                            <form class="col-12 rounded-3 ">
                                                @csrf
                                                <input type="hidden" name="location" value="{{ $location }}">
                                                <input type="hidden" name="rest_name" value="{{ $restaurantData->name }}">
                                                <input type="hidden" name="rest_id" value="{{ $restaurantData->id }}">
                                                <input type="hidden" name="rest_contact" value="{{ $restaurantData->contact }}">
                                                <input type="hidden" name="time" value="{{ $time }}">
                                                <input type="hidden" name="date" value="{{ $date }}">
                                                <input type="hidden" name="persons" value="{{ $persons }}">
                                                <button class="col-12 btn-danger p-4" disabled>{{$table_names[4]}}</button>
                                            </form>
                                            <p class="text-danger">10 Paks</p>
                                        </span>
                                        @endif
                                        @if ($table_availability[5])
                                        <form action="{{ route('dinesX.booking', $table_id[5]) }}" method="post" class="col-lg-3 col-md-4 col-5 rounded-3 ">
                                            @csrf
                                            <input type="hidden" name="location" value="{{ $location }}">
                                            <input type="hidden" name="rest_name" value="{{ $restaurantData->name }}">
                                            <input type="hidden" name="rest_id" value="{{ $restaurantData->id }}">
                                            <input type="hidden" name="rest_contact" value="{{ $restaurantData->contact }}">
                                            <input type="hidden" name="time" value="{{ $time }}">
                                            <input type="hidden" name="date" value="{{ $date }}">
                                            <input type="hidden" name="persons" value="{{ $persons }}">
                                            <button type="submit" class="col-12 bg-transparent p-4">{{$table_names[5]}}</button>
                                        </form>
                                        @else
                                        <form class="col-lg-3 col-md-4 col-5 rounded-3 ">
                                            <input type="hidden" name="location" value="{{ $location }}">
                                            <input type="hidden" name="rest_name" value="{{ $restaurantData->name }}">
                                            <input type="hidden" name="rest_id" value="{{ $restaurantData->id }}">
                                            <input type="hidden" name="rest_contact" value="{{ $restaurantData->contact }}">
                                            <input type="hidden" name="time" value="{{ $time }}">
                                            <input type="hidden" name="date" value="{{ $date }}">
                                            <input type="hidden" name="persons" value="{{ $persons }}">
                                            <button class="col-12 btn-danger p-4" disabled>{{$table_names[5]}}</button>
                                        </form>
                                        @endif
                                    </div>
                                    <div class="col-lg-11 d-flex justify-content-evenly align-items-center p-3">
                                        @if ($table_availability[6])
                                        <form action="{{ route('dinesX.booking', $table_id[6]) }}" method="post" class="col-lg-3 col-md-4 col-5 rounded-3 ">
                                            @csrf
                                            <input type="hidden" name="location" value="{{ $location }}">
                                            <input type="hidden" name="rest_name" value="{{ $restaurantData->name }}">
                                            <input type="hidden" name="rest_id" value="{{ $restaurantData->id }}">
                                            <input type="hidden" name="rest_contact" value="{{ $restaurantData->contact }}">
                                            <input type="hidden" name="time" value="{{ $time }}">
                                            <input type="hidden" name="date" value="{{ $date }}">
                                            <input type="hidden" name="persons" value="{{ $persons }}">
                                            <button type="submit" class="col-12 bg-transparent p-4">{{$table_names[6]}}</button>
                                        </form>
                                        @else
                                        <form class="col-lg-3 col-md-4 col-5 rounded-3 ">
                                            <input type="hidden" name="location" value="{{ $location }}">
                                            <input type="hidden" name="rest_name" value="{{ $restaurantData->name }}">
                                            <input type="hidden" name="rest_id" value="{{ $restaurantData->id }}">
                                            <input type="hidden" name="rest_contact" value="{{ $restaurantData->contact }}">
                                            <input type="hidden" name="time" value="{{ $time }}">
                                            <input type="hidden" name="date" value="{{ $date }}">
                                            <input type="hidden" name="persons" value="{{ $persons }}">
                                            <button class="col-12 btn-danger p-4" disabled>{{$table_names[6]}}</button>
                                        </form>
                                        @endif
                                        @if ($table_availability[7])
                                        <form action="{{ route('dinesX.booking', $table_id[7]) }}" method="post" class="col-lg-3 col-md-4 col-5 rounded-3 ">
                                            @csrf
                                            <input type="hidden" name="location" value="{{ $location }}">
                                            <input type="hidden" name="rest_name" value="{{ $restaurantData->name }}">
                                            <input type="hidden" name="rest_id" value="{{ $restaurantData->id }}">
                                            <input type="hidden" name="rest_contact" value="{{ $restaurantData->contact }}">
                                            <input type="hidden" name="time" value="{{ $time }}">
                                            <input type="hidden" name="date" value="{{ $date }}">
                                            <input type="hidden" name="persons" value="{{ $persons }}">
                                            <button type="submit" class="col-12 bg-transparent p-4">{{$table_names[7]}}</button>
                                        </form>
                                        @else
                                        <form class="col-lg-3 col-md-4 col-5 rounded-3 ">
                                            <input type="hidden" name="location" value="{{ $location }}">
                                            <input type="hidden" name="rest_name" value="{{ $restaurantData->name }}">
                                            <input type="hidden" name="rest_id" value="{{ $restaurantData->id }}">
                                            <input type="hidden" name="rest_contact" value="{{ $restaurantData->contact }}">
                                            <input type="hidden" name="time" value="{{ $time }}">
                                            <input type="hidden" name="date" value="{{ $date }}">
                                            <input type="hidden" name="persons" value="{{ $persons }}">
                                            <button class="col-12 btn-danger p-4" disabled>{{$table_names[7]}}</button>
                                        </form>
                                        @endif
                                    </div>
                                    <div class="col-lg-11 d-flex justify-content-evenly align-items-center p-3">
                                        @if ($table_availability[8])
                                        <form action="{{ route('dinesX.booking', $table_id[8]) }}" method="post" class="col-lg-3 col-md-4 col-5 rounded-3 ">
                                            @csrf
                                            <input type="hidden" name="location" value="{{ $location }}">
                                            <input type="hidden" name="rest_name" value="{{ $restaurantData->name }}">
                                            <input type="hidden" name="rest_id" value="{{ $restaurantData->id }}">
                                            <input type="hidden" name="rest_contact" value="{{ $restaurantData->contact }}">
                                            <input type="hidden" name="time" value="{{ $time }}">
                                            <input type="hidden" name="date" value="{{ $date }}">
                                            <input type="hidden" name="persons" value="{{ $persons }}">
                                            <button type="submit" class="col-12 bg-transparent p-4">{{$table_names[8]}}</button>
                                        </form>
                                        @else
                                        <form class="col-lg-3 col-md-4 col-5 rounded-3 ">
                                            <input type="hidden" name="location" value="{{ $location }}">
                                            <input type="hidden" name="rest_name" value="{{ $restaurantData->name }}">
                                            <input type="hidden" name="rest_id" value="{{ $restaurantData->id }}">
                                            <input type="hidden" name="rest_contact" value="{{ $restaurantData->contact }}">
                                            <input type="hidden" name="time" value="{{ $time }}">
                                            <input type="hidden" name="date" value="{{ $date }}">
                                            <input type="hidden" name="persons" value="{{ $persons }}">
                                            <button class="col-12 btn-danger p-4" disabled>{{$table_names[8]}}</button>
                                        </form>
                                        @endif
                                        @if ($table_availability[9])
                                        <form action="{{ route('dinesX.booking', $table_id[9]) }} " method="post" class="col-lg-3 col-md-4 col-5 rounded-3 ">
                                            @csrf
                                            <input type="hidden" name="location" value="{{ $location }}">
                                            <input type="hidden" name="rest_name" value="{{ $restaurantData->name }}">
                                            <input type="hidden" name="rest_id" value="{{ $restaurantData->id }}">
                                            <input type="hidden" name="rest_contact" value="{{ $restaurantData->contact }}">
                                            <input type="hidden" name="time" value="{{ $time }}">
                                            <input type="hidden" name="date" value="{{ $date }}">
                                            <input type="hidden" name="persons" value="{{ $persons }}">
                                            <button type="submit" class="col-12 bg-transparent p-4">{{$table_names[9]}}</button>
                                        </form>
                                        @else
                                        <form class="col-lg-3 col-md-4 col-5 rounded-3 ">
                                            <input type="hidden" name="location" value="{{ $location }}">
                                            <input type="hidden" name="rest_name" value="{{ $restaurantData->name }}">
                                            <input type="hidden" name="rest_id" value="{{ $restaurantData->id }}">
                                            <input type="hidden" name="rest_contact" value="{{ $restaurantData->contact }}">
                                            <input type="hidden" name="time" value="{{ $time }}">
                                            <input type="hidden" name="date" value="{{ $date }}">
                                            <input type="hidden" name="persons" value="{{ $persons }}">
                                            <button class="col-12 btn-danger p-4" disabled>{{$table_names[9]}}</button>
                                        </form>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="row m-0 p-0">
                                <div class="col-lg-4 col-md-4 col-6 d-flex align-items-center justify-content-center pe-5">
                                    @if ($table_availability[10])
                                    <span class="col-lg-4 col-md-10 col-12 text-center">
                                        <form action="{{ route('dinesX.booking', $table_id[10]) }} " method="post" class="col-12 rounded-3 ">
                                            @csrf
                                            <input type="hidden" name="location" value="{{ $location }}">
                                            <input type="hidden" name="rest_name" value="{{ $restaurantData->name }}">
                                            <input type="hidden" name="rest_id" value="{{ $restaurantData->id }}">
                                            <input type="hidden" name="rest_contact" value="{{ $restaurantData->contact }}">
                                            <input type="hidden" name="time" value="{{ $time }}">
                                            <input type="hidden" name="date" value="{{ $date }}">
                                            <input type="hidden" name="persons" value="{{ $persons }}">
                                            <button type="submit" class="col-12 bg-transparent p-4">{{$table_names[10]}}</button>
                                        </form>
                                        <p>2 Paks</p>
                                    </span>
                                    @else
                                    <span class="col-lg-4 col-md-10 col-12 text-center">
                                        <form class="col-12 rounded-3 ">
                                            <input type="hidden" name="location" value="{{ $location }}">
                                            <input type="hidden" name="rest_name" value="{{ $restaurantData->name }}">
                                            <input type="hidden" name="rest_id" value="{{ $restaurantData->id }}">
                                            <input type="hidden" name="rest_contact" value="{{ $restaurantData->contact }}">
                                            <input type="hidden" name="time" value="{{ $time }}">
                                            <input type="hidden" name="date" value="{{ $date }}">
                                            <input type="hidden" name="persons" value="{{ $persons }}">
                                            <button class="col-12 btn-danger p-4" disabled>{{$table_names[10]}}</button>
                                        </form>
                                        <p class="text-danger">2 Paks</p>
                                    </span>
                                    @endif
                                </div>
                                <div class="col-lg-8 col-md-7 col-6 p-0">
                                    <div class="col-lg-8 rounded-3 border border-dark m-0 p-4">{{__('msg.bar')}}</div>
                                </div>
                            </div>
                            <div class="row m-0 mt-3 p-0">
                                <div class="col-lg-4 col-md-4 col-6 d-flex align-items-center justify-content-center pe-5">
                                    @if ($table_availability[11])
                                    <span class="col-lg-4 col-md-10 col-12 text-center">
                                        <form action="{{ route('dinesX.booking', $table_id[11]) }}" method="post" class="col-12 rounded-3 ">
                                            @csrf
                                            <input type="hidden" name="location" value="{{ $location }}">
                                            <input type="hidden" name="rest_name" value="{{ $restaurantData->name }}">
                                            <input type="hidden" name="rest_id" value="{{ $restaurantData->id }}">
                                            <input type="hidden" name="rest_contact" value="{{ $restaurantData->contact }}">
                                            <input type="hidden" name="time" value="{{ $time }}">
                                            <input type="hidden" name="date" value="{{ $date }}">
                                            <input type="hidden" name="persons" value="{{ $persons }}">
                                            <button type="submit" class="col-12 bg-transparent p-4">{{$table_names[11]}}</button>
                                        </form>
                                        <p>2 Paks</p>
                                    </span>
                                    @else
                                    <span class="col-lg-4 col-md-10 col-12 text-center">
                                        <form class="col-12 rounded-3 ">
                                            <input type="hidden" name="location" value="{{ $location }}">
                                            <input type="hidden" name="rest_name" value="{{ $restaurantData->name }}">
                                            <input type="hidden" name="rest_id" value="{{ $restaurantData->id }}">
                                            <input type="hidden" name="rest_contact" value="{{ $restaurantData->contact }}">
                                            <input type="hidden" name="time" value="{{ $time }}">
                                            <input type="hidden" name="date" value="{{ $date }}">
                                            <input type="hidden" name="persons" value="{{ $persons }}">
                                            <button class="col-12 btn-danger p-4" disabled>{{$table_names[11]}}</button>
                                        </form>
                                        <p class="text-danger">2 Paks</p>
                                    </span>
                                    @endif
                                </div>
                                <div class="col-lg-8 col-md-7 col-6 p-0">
                                    <div class="col-lg-8 rounded-3 border border-dark m-0 p-4">{{__('msg.down_stairs')}}</div>
                                </div>
                            </div>
                            <div class="row d-flex align-items-center justify-content-center mt-5 pt-5">
                                <div class="col-lg-2 col-md-3 col-5 rounded-top-3 border  border-bottom-0 border-dark p-3">{{__('msg.enterance')}}</div>
                                <div class="col-lg-2 col-md-3 col-5 rounded-top-3 border  border-bottom-0 border-dark p-3">{{__('msg.enterance')}}</div>
                            </div>
                        </div>
                        {{-- @else
                        <form name="booking_form" id="contact_form" class="position-relative z1000 col-lg-5 col-12 d-flex border-1 overflow-hidden border-danger gap-2 rounded-4">
                            <button disabled class="col-12 p-4 d-flex flex-wrap border-0">

                                <div class="col-md-8 col-12 p-3 text-wrap">
                                    <h3>Table {{ $data->table_name }}</h3>
                        <h5 class="text-danger">Booked for {{$time}} slot</h5>
                        <p>{{ $data->table_desc }}</p>
                    </div>
                    <div class="col-md-4 col-12 d-flex overflow-hidden object-fit-none rounded-end-4 rounded-start-2">
                        <img src="{{ asset('uploads/restaurant_img/' . $data->table_img) }}" height="250" width="100%" alt="">
                    </div>
                    </button>
                    </form>

                    @endif --}}

                </div>
            </div>
        </div>
</div>
</section>
</div>
@endsection
