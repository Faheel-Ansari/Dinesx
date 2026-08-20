@extends('frontend.body.head')
@section('title', 'DinesX | User login')
@section('content')
<a href="#" id="back-to-top"></a>
<div id="de-loader"></div>
<div class="no-bottom no-top" id="content">

    <div id="top"></div>

    {{-- <section id="subheader" class="relative jarallax text-light">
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
        <div class="container">
            <div class="row g-4 justify-content-center">
                <div class="col-lg-7">
                    <div id="contact_form_wrap" class="row gx-4">
                        @if (isset($status) && $status == 'suspend')
                        <div class="text-center mb-4 text-danger">
                            <p>Your account has been <strong>suspended</strong>. Please contact to your site admin.</p>
                        </div>
                        @endif
                        <form name="booking_form" id="contact_form" class="position-relative z1000" method="post" action="{{ route('dinesX.user.login') }}">
                            @csrf
                            <input type="hidden" name="location" value="{{ $location }}">
                            <input type="hidden" name="rest_name" value="{{ $rest_name }}">
                            <input type="hidden" name="rest_id" value="{{ $rest_id }}">
                            <input type="hidden" name="rest_contact" value="{{ $rest_contact }}">
                            <input type="hidden" name="time" value="{{ $time }}">
                            <input type="hidden" name="table_id" value="{{ $table_id }}">
                            <input type="hidden" name="table_name" value="{{ $table_name }}">
                            {{-- <input type="hidden" name="table_desc" value="{{ $table_desc }}"> --}}
                            {{-- <input type="hidden" name="no_chair" value="{{ $no_chair }}"> --}}
                            <input type="hidden" name="date" value="{{ $date }}">
                            <input type="hidden" name="persons" value="{{ $persons }}">
                            {{-- <input type="hidden" name="option" value="{{ $option }}"> --}}
                            {{-- <input type="hidden" name="price" value="{{ $price }}"> --}}
                            <input type="hidden" name="book_name" value="{{ $book_name }}">
                            <input type="hidden" name="book_email" value="{{ $book_email }}">
                            <input type="hidden" name="book_phone" value="{{ $book_phone }}">
                            <input type="hidden" name="occasion" value="{{ $occasion }}">
                            <input type="hidden" name="special_req" value="{{ $special_req }}">
                            <div class="col-lg-12 col-md-12 mb10">
                                <div class="field-set">
                                    <label for="email">{{GoogleTranslate::trans('Email Address',app()->getLocale())}}</label>
                                    <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="{{GoogleTranslate::trans('eg: example@gmail.com',app()->getLocale())}}" required>
                                    <span class="text-danger">{{GoogleTranslate::trans($errors->first('email'),app()->getLocale())}}</span>
                                </div>
                            </div>
                            <div class="col-lg-12 col-md-12 mb10">
                                <div class="field-set">
                                    <label for="password">{{GoogleTranslate::trans('Password',app()->getLocale())}}</label>
                                    <input type="password" name="password" id="password" class="form-control p-2 @error('password') is-invalid @enderror" value="{{ old('password') }}" placeholder="{{GoogleTranslate::trans('Enter your password',app()->getLocale())}}" required>
                                    <span class="text-danger">{{GoogleTranslate::trans($errors->first('password'),app()->getLocale())}}</span>
                                </div>
                            </div>
                            <div class="col-lg-12 mt-3 d-flex justify-content-center">
                                <div class="text-center">
                                    <input type='submit' value='{{GoogleTranslate::trans("Login",app()->getLocale())}}' class="btn-danger px-5 py-2 border-0 rounded-1">
                                </div>
                            </div>
                        </form>
                        <form action="{{ route('dinesX.user.signup.form') }}" method="post">
                            @csrf
                            <input type="hidden" name="location" value="{{ $location }}">
                            <input type="hidden" name="rest_name" value="{{ $rest_name }}">
                            <input type="hidden" name="rest_id" value="{{ $rest_id }}">
                            <input type="hidden" name="rest_contact" value="{{ $rest_contact }}">
                            <input type="hidden" name="time" value="{{ $time }}">
                            <input type="hidden" name="date" value="{{ $date }}">
                            <input type="hidden" name="persons" value="{{ $persons }}">
                            <input type="hidden" name="table_id" value="{{ $table_id }}">
                            <input type="hidden" name="table_name" value="{{ $table_name }}">
                            {{-- <input type="hidden" name="table_desc" value="{{ $table_desc }}">
                            <input type="hidden" name="no_chair" value="{{ $no_chair }}"> --}}
                            {{-- <input type="hidden" name="option" value="{{ $option }}"> --}}
                            {{-- <input type="hidden" name="price" value="{{ $price }}"> --}}
                            <input type="hidden" name="book_name" value="{{ $book_name }}">
                            <input type="hidden" name="book_email" value="{{ $book_email }}">
                            <input type="hidden" name="book_phone" value="{{ $book_phone }}">
                            <input type="hidden" name="occasion" value="{{ $occasion }}">
                            <input type="hidden" name="special_req" value="{{ $special_req }}">
                            <div class="d-flex align-items-center ">
                                <p class="mt-4">{{GoogleTranslate::trans("Don't have an account?",app()->getLocale())}}</p>
                                <input type="submit" class="ms-1 no-bg no-border text-danger" value="{{GoogleTranslate::trans('Sign-Up',app()->getLocale())}}">
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- <section class="relative lines-deco">
            </section> -->
</div>
@endsection
