@extends('frontend.body.head')
@section('title', 'DinesX | Booking Restaurant')
@section('content')
<a href="#" id="back-to-top"></a>

<!-- page preloader begin -->
<div id="de-loader"></div>
<div class="no-bottom no-top" id="content">
    {{-- <div id="top"></div>
            <section id="subheader" class="relative jarallax text-light">
                @if($main_img != null)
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
        <div class="container forms-margin">
            <div class="row g-4 gx-5">
                <div class="col-lg-6">
                    <h2>{{ $restaurantData->name }}</h2>
                    <div class="d-flex flex-wrap gap-4">
                        <div class="person d-flex"><i class="fa-solid fa-person fs-5 me-2 text-dark"></i>
                            <h6>{{$persons.__('msg.person')}}</h6>
                        </div>
                        <div class="date d-flex"><i class="fa-solid fa-calendar-days fs-5 me-2 text-dark"></i>
                            <h6>{{ date('l, F j', strtotime($date)) }}</h6>
                        </div>
                        <div class="location d-flex "><i class="fa-solid fa-location-dot fs-5 me-2 text-dark"></i>
                            <h6>{{$location}}</h6>
                        </div>
                        <div class="time d-flex "><i class="fa-solid fa-clock fs-5 me-2 text-dark"></i>
                            <h6>{{$time}}</h6>
                        </div>

                        {{-- <div class="price d-flex"><i class="fa-solid fa-money-bill-1 me-2 text-dark"></i>
                            <h6>£ {{$price}}</h6>
                        </div> --}}
                        <div class="table_name d-flex"><i class="fa-solid fa-dice-d6 me-2 text-dark"></i>
                            <h6>Table {{$table_name}}</h6>
                        </div>
                        {{-- <div class="table_name d-flex"><i class="fa-solid fa-chair me-2 text-dark"></i>
                            <h6>No of Chairs {{$no_chair}}</h6>
                        </div> --}}
                        {{-- <div class="table_name d-flex"><i class="fa-solid fa-newspaper me-2 text-dark"></i>
                            <h6>{{$table_desc}}</h6>
                        </div> --}}
                    </div>
                    <h3 class="mb-4 mt-5">{{__('msg.diner_details')}}</h3>
                    <form name="booking_form" id="contact_form" class="position-relative z1000" method="post" action="{{ route('dinesX.user.login.form') }}">
                        @csrf
                        <input type="hidden" name="location" value="{{ $location }}">
                        <input type="hidden" name="rest_name" value="{{ $restaurantData->name }}">
                        <input type="hidden" name="rest_id" value="{{ $restaurantData->id }}">
                        <input type="hidden" name="rest_contact" value="{{ $restaurantData->contact }}">
                        <input type="hidden" name="time" value="{{ $time }}">
                        <input type="hidden" name="date" value="{{ $date }}">
                        <input type="hidden" name="persons" value="{{ $persons }}">
                        <input type="hidden" name="table_id" value="{{ $table_id }}">
                        <input type="hidden" name="table_name" value="{{ $table_name }}">
                        {{-- <input type="hidden" name="no_chair" value="{{ $no_chair }}"> --}}
                        {{-- <input type="hidden" name="table_desc" value="{{ $table_desc }}"> --}}
                        {{-- <input type="hidden" name="option" value="{{ $option }}"> --}}
                        {{-- <input type="hidden" name="price" value="{{ $price }}"> --}}
                        <div id="contact_form_wrap" class="row gx-4">
                            <div class="col-lg-12 col-md-12 mb10">
                                <div class="field-set">
                                    <input type="text" name="phone_no" id="phone_no" value="{{ old('phone_no') }}" oninput="updatePhoneNumber()" placeholder="{{__('msg.phone_no')}}" class="form-control @error('phone_no') is-invalid @enderror" required>
                                    <span class="text-danger">{{GoogleTranslate::trans($errors->first('phone_no'),app()->getLocale())}}</span>
                                </div>
                            </div>
                            <div class="col-lg-12 col-md-12 mb10">
                                <div class="field-set">
                                    <input type="text" name="f_name" id="f_name" class="form-control @error('f_name') is-invalid @enderror" value="{{ old('f_name') }}" placeholder="{{__('msg.full_name')}}" required>
                                    <span class="text-danger">{{GoogleTranslate::trans($errors->first('f_name'),app()->getLocale())}}</span>
                                </div>
                            </div>
                            <div class="col-lg-12 col-md-12 mb10">
                                <div class="field-set">
                                    <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="{{__('msg.example_email')}}" required>
                                    <span class="text-danger">{{GoogleTranslate::trans($errors->first('email'),app()->getLocale())}}</span>
                                </div>
                            </div>
                        </div>
                        {{-- <h3 class="mb-4 ">Diner Details</h3> --}}
                        <div id="contact_form_wrap" class="row gx-4">
                            <input type="hidden" name="form_action" id="form_action" value="login">
                            <div class="col-lg-6 col-md-6 mb10">
                                <div class="field-set">
                                    <select name="occasion" id="occasion" class="form-control">
                                        <option value="null">{{__('msg.select_occassion')}}</option>
                                        <option value="birthday">{{__('msg.occ_birthday')}}</option>
                                        <option value="aniversary">{{__('msg.occ_aniversary')}}</option>
                                        <option value="date_night">{{__('msg.occ_datenight')}}</option>
                                        <option value="bussiness_meal">{{__('msg.occ_businessmeal')}}</option>
                                        <option value="celebration">{{__('msg.occ_celebration')}}</option>
                                    </select>
                                    <span class="text-danger">{{GoogleTranslate::trans($errors->first('occasion'),app()->getLocale())}}</span>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 mb10">
                                <div class="">
                                    <textarea type="text" name="special_req" id="special_req" placeholder="{{__('msg.special_request')}}" cols="1" class="form-control @error('special_req') is-invalid @enderror">{{ old('special_req') }}</textarea>
                                    <span class="text-danger">{{GoogleTranslate::trans($errors->first('special_req'),app()->getLocale())}}</span>
                                </div>
                            </div>
                            <div class="col-lg-12 d-flex justify-content-center">
                                <div class="text-center">
                                    <input type="submit" value="{{__('msg.complete_reservation')}}" class="btn-danger border-0 px-5 py-2 rounded-1">
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="col-lg-6 d-flex align-items-center justify-content-center">
                    @if($virtual_video != null)
                    <div class=" overflow-hidden d-flex flex-column align-items-center justify-content-center">
                        <h3 class="fs-2">{{ $restaurantData->name }} : {{__('msg.virtual_tour')}}</h3>
                        <video width="100%" class="rounded-1" muted autoplay loop src="{{ asset('uploads/restaurant_videos/'.$virtual_video->video) }}"></video>
                    </div>
                    @else
                    <div class="overflow-hidden d-flex flex-column align-items-center justify-content-center">
                        <h3 class="fs-2"><span class="text-danger">DinesX </span>{{__('msg.ad_here')}}</h3>
                        <video width="100%" class="rounded-1" muted autoplay loop src="{{ asset('uploads/admin_videos/'.$admin_video->video) }}"></video>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
