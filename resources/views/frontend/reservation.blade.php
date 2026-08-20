@extends('frontend.body.head')
@section('title','DinesX | Restaurant-Reservation')
@section('content')
<a href="#" id="back-to-top"></a>
<div id="de-loader"></div>
<div class="no-bottom no-top" id="content">
    <section>
        <div class="container forms-margin">
            <div class="row g-4">
                <div class="col-lg-6 ">
                    <h2>{{ $timeReservation->rest_name }}</h2>
                    <div class="d-flex flex-wrap gap-4">
                        <div class="person d-flex"><i class="fa-solid fa-person fs-5 me-2 text-dark"></i>
                            <h6>{{GoogleTranslate::trans($persons.' Persons',app()->getLocale())}}</h6>
                        </div>
                        <div class="date d-flex"><i class="fa-solid fa-calendar-days fs-5 me-2 text-dark"></i>
                            <h6>{{ date('l, F j', strtotime($date)) }}</h6>
                        </div>
                        <div class="location d-flex "><i class="fa-solid fa-location-dot fs-5 me-2 text-dark"></i>
                            <h6>{{GoogleTranslate::trans($location,app()->getLocale())}}</h6>
                        </div>
                        <div class="time d-flex "><i class="fa-solid fa-clock fs-5 me-2 text-dark"></i>
                            <h6>{{GoogleTranslate::trans($time,app()->getLocale())}}</h6>
                        </div>
                    </div>
                    <h3 class="mb-2">{{GoogleTranslate::trans('Available seating options',app()->getLocale())}}</h3>
                    <div class="row g-2 ">
                        @foreach ($seating_options as $option)
                        <form action="{{ route('dinesX.table',$option->id) }}" method="post">
                            @csrf
                            <input type="hidden" name="location" value="{{ $location }}">
                            <input type="hidden" name="time" value="{{ $time }}">
                            <input type="hidden" name="date" value="{{ $date }}">
                            <input type="hidden" name="persons" value="{{ $persons }}">
                            <div class="col-md-12 d-flex justify-content-between align-items-center px-5 py-2">
                                <p class="mt-3">{{GoogleTranslate::trans($option->seating_option,app()->getLocale()) .' '.'($'.$option->price.')' }}</p>
                                <input type="submit" class="book-btn btn btn-danger px-4 py-2" value="Select">
                            </div>
                        </form>
                        @endforeach
                    </div>
                </div>
                <div class="col-lg-6 d-flex align-items-end justify-content-center">
                    @if($virtual_video == null)
                    <div class="rounded-1 overflow-hidden d-flex align-items-center justify-content-center">
                        <video width="100%" muted autoplay loop src="{{ asset('uploads/admin_videos/'.$admin_video->video) }}"></video>
                    </div>
                    @else
                    <div class="rounded-1 overflow-hidden d-flex align-items-center justify-content-center">
                        <video width="100%" muted autoplay loop src="{{ asset('uploads/restaurant_videos/'.$virtual_video->video) }}"></video>
                    </div>
                    @endif
                </div>

                {{-- <div class="col-lg-5">
                    <div class="border-1   p-5">
                        <div class="d-flex justify-content-center">
                            <div>
                                <h3 class="link-underline-dark">Reserve your Table</h3>
                            </div>
                        </div>
                        <div class=" d-flex justify-content-start gap-3 col-md-12 mt-3 flex-wrap">
                            <h3>Indoor</h3>
                            <div class="col-md-12 ">
                                <h6>Table </h6>
                                <div class="d-flex align-items-center">
                                    <div class="de-number text-center d-flex flex-wrap gap-1 ">

                                        <span class="fs-5 me-1 text-dark"><i class="fa-solid fa-chair"></i></span>

                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div> --}}
            </div>
        </div>

    </section>
</div>
@endsection
