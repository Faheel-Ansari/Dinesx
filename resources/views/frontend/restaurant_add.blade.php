@extends('frontend.body.head')
@section('title', 'DinesX | Restaurant-Solutions')
@section('content')
<a href="#" id="back-to-top"></a>
<div id="de-loader"></div>
<div class="no-bottom no-top" id="content">
    <div id="top"></div>
    <section class="  pt-0">
    </section>
    <div class="container add-restaurant">
        <div class="gap-5 d-flex align-items-center fs-6 justify-content-center">
            <div><a href="{{route('restaurant.solution')}}" class="add-links">{{ __('msg.solution') }}</a></div>
            <div><a href="{{route('restaurant.pricing')}}" class="add-links">{{ __('msg.pricing') }}</a></div>
            <div><a href="{{route('restaurant.serve')}}" class="add-links">{{ __('msg.serve') }}</a></div>
        </div>
    </div>
    <div class="container-fluid text-white bg-danger relative z-index-1000">
        <div class="row  justify-content-center">
            <div class="col-lg-6 text-center ">
                <div class=" pt-5 px-3">
                    <p class="fs-1 ">{{ __('msg.join_dinesx') }}</p>
                    <p class="mt-3 ">{{ __('msg.join_tagline') }}</p>
                </div>
            </div>
        </div>
    </div>
    <div class="container  pt-5">
        <div class="row rounded-4 g-4 gx-5 joining-form text-dark d-flex justify-content-center">
            <div class="col-lg-7 text-wrap d-flex align-items-center flex-column">
                <h2>{{ __('msg.get_started') }}</h2>
                <p class="mb-4 mt-5">{{ __('msg.get_started_line') }}</p>
                <form name="booking_form" id="contact_form" class="position-relative z1000" method="post" action="{{ route('restaurant.signup') }}">
                    @csrf
                    <div id="contact_form_wrap" class="row gx-4">
                        <div class="col-lg-12 col-md-12 mb10">
                            <div class="field-set">
                                <label for="f_name" class="">{{ __('msg.full_name') }}</label>
                                <input type="text" name="f_name" id="f_name" class="form-control   @error('f_name') is-invalid @enderror" value="{{old('f_name')}}">
                                <span class="text-danger">{{$errors->first('f_name')}}</span>
                            </div>
                        </div>
                        <div class="col-lg-12 col-md-12 mb10">
                            <div class="field-set">
                                <label for="phone_no" class="">{{ __('msg.phone_no') }}</label>
                                <input type="text" name="phone_no" id="phone_no" value="{{old('phone_no')}}" oninput="updatePhoneNumber()" class="form-control   @error('phone_no') is-invalid @enderror">
                                <span class="text-danger">{{$errors->first('phone_no')}}</span>
                            </div>
                        </div>
                        <div class="col-lg-12 col-md-12 mb10">
                            <div class="field-set">
                                <label for="email" class="">{{ __('msg.email') }}</label>
                                <input type="email" name="email" id="email" class="form-control   @error('email') is-invalid @enderror" value="{{old('email')}}">
                                <span class="text-danger">{{$errors->first('email')}}</span>
                            </div>
                        </div>
                        <div class="col-lg-12 col-md-12 mb10">
                            <div class="field-set">
                                <label for="password" class="">{{ __('msg.acc_password') }}</label>
                                <input type="password" name="password" id="password" class="form-control no-bg   @error('password') is-invalid @enderror" value="{{old('password')}}">
                                <span class="text-danger">{{$errors->first('password')}}</span>
                            </div>
                        </div>
                        <div class="col-lg-12 col-md-12 mb10">
                            <div class="field-set">
                                <label for="job_title" class="">{{ __('msg.job_title') }}</label>
                                <select name="job_title" id="job_title" class="form-control   @error('job_title') is-invalid @enderror">
                                    <option value="null">-- {{ __('msg.please_select') }} --</option>
                                    <option value="gm_owner_president">{{ __('msg.gm_owner') }}</option>
                                    <option value="finance_accounting">{{ __('msg.finance') }}</option>
                                    <option value="sales_marketing">{{ __('msg.sales') }}</option>
                                    <option value="operations_administrative">{{ __('msg.operation') }}</option>
                                    <option value="other_manager">{{ __('msg.manager') }}</option>
                                    <option value="other_non-manager">{{ __('msg.non_manager') }}</option>
                                </select>
                                <span class="text-danger">{{$errors->first('job_title')}}</span>
                            </div>
                        </div>
                        <div class="col-lg-12 col-md-12 mb10">
                            <div class="field-set">
                                <label for="no_rest_locations" class="">{{ __('msg.no_restaurant') }}</label>
                                <select name="no_rest_locations" id="no_rest_locations" class="form-control   @error('no_rest_locations') is-invalid @enderror">
                                    <option value="null">-- {{ __('msg.please_select') }} --</option>
                                    <option value="1">1</option>
                                    <option value="2-19">2-19</option>
                                    <option value="20+">20+</option>
                                </select>
                                <span class="text-danger">{{$errors->first('no_rest_locations')}}</span>
                            </div>
                        </div>
                        <div class="col-lg-12 col-md-12 mb10">
                            <div class="field-set">
                                <label for="why_contact" class="">{{ __('msg.why_contact') }}</label>
                                <select name="why_contact" id="why_contact" class="form-control   @error('why_contact') is-invalid @enderror">
                                    <option value="null">-- {{ __('msg.please_select') }} --</option>
                                    <option value="learn_opentable">{{ __('msg.learn_dinesx') }}</option>
                                    <option value="book_reservation">{{ __('msg.book_reserve') }}</option>
                                    <option value="learn_opentable">{{ __('msg.current_customer') }}</option>
                                </select>
                                <span class="text-danger">{{$errors->first('why_contact')}}</span>
                            </div>
                        </div>
                        <div class="col-lg-12 d-flex mb-4 justify-content-center">
                            <div class="text-center">
                                <input type="submit" value='{{__('msg.submit')}}' class="btn-danger border-0 fs-6 text-bold px-5 py-2 rounded-1">
                            </div>
                        </div>
                        <p>{{ __('msg.privacy_policy') }}</p>
                        <p>{{ __('msg.dinesx_news') }}</p>
                        </p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
