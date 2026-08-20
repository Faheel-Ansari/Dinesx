@extends('frontend.body.head')
@section('title', 'DinesX.com')
@section('content')
@php
use App\Models\RatingAndReview;
@endphp
<a href="#" id="back-to-top"></a>

<!-- page preloader begin -->
<div id="de-loader"></div>
<div class="no-bottom no-top" id="content">
    <div class="container relative  pt-5 z-index-1000">
        <div class="col-sm-12  text-center  mt-5 pt-5">
            @if (session('status') == 'loginandsingup')
            <div class="text-center mb-4 ">
                <h4 class="text-danger">{{ __('msg.please') }} <a href="{{route('login')}}" class="mailto">{{ __('msg.login') }}</a> {{ __('msg.or') }} <a href="{{route('signup')}}" class="mailto">{{ __('msg.sign_up') }}</a> {{ __('msg.continue') }}</h4>
            </div>
            @elseif(session('status') == 'logout')
            <div class="text-center mb-4 ">
                <h4 class="text-danger">{{ __('msg.rest_logout') }} {{ __('msg.please') }} <a href="{{route('restaurant.logout')}}" class="mailto">{{ __('msg.logout') }}</a></h4>
            </div>
            @endif
            <form action="{{ route('dinesX.search') }}" method="post" class="row d-flex gap-2  justify-content-center align-items-center">
                @csrf
                <div class="d-flex flex-column text-center col-lg-2 col-md-3">

                    {{-- <label for="date">Date</label> --}}
                    <span class="rounded-3 border-1 px-4 overflow-hidden d-flex justify-content-around align-items-center">
                        <i class="fa-solid fa-calendar-days"></i>
                        <input type="text" id="customDate" class="py-2 text-center border-0 no-bg @error('date') is-invalid @enderror">
                    </span>
                    <!-- Hidden field to send formatted date -->
                    <input type="hidden" name="date" id="hiddenDate">
                    <span class="text-danger opacity-0">{{ $errors->first('location') }}</span>
                </div>
                {{-- <div class="d-flex flex-column col-lg-4">

                                    <label for="time">Time</label>
                                    <select class="form-control py-3 px-2 border-1 text-white no-bg" id="time_slot" name="time_slot">
                                        <option class="text-black" value="null">-- please select --</option>
                                        <option class="text-black" value="12:00AM">12:00 AM</option>
                                        <option class="text-black" value="12:15AM">12:15 AM</option>
                                        <option class="text-black" value="12:30AM">12:30 AM</option>
                                        <option class="text-black" value="12:45AM">12:45 AM</option>
                                        <option class="text-black" value="1:00AM">1:00 AM</option>
                                        <option class="text-black" value="1:15AM">1:15 AM</option>
                                        <option class="text-black" value="1:30AM">1:30 AM</option>
                                        <option class="text-black" value="1:45AM">1:45 AM</option>
                                        <option class="text-black" value="2:00AM">2:00 AM</option>
                                        <option class="text-black" value="2:15AM">2:15 AM</option>
                                        <option class="text-black" value="2:30AM">2:30 AM</option>
                                        <option class="text-black" value="2:45AM">2:45 AM</option>
                                        <option class="text-black" value="3:00AM">3:00 AM</option>
                                        <option class="text-black" value="3:15AM">3:15 AM</option>
                                        <option class="text-black" value="3:30AM">3:30 AM</option>
                                        <option class="text-black" value="3:45AM">3:45 AM</option>
                                        <option class="text-black" value="4:00AM">4:00 AM</option>
                                        <option class="text-black" value="4:15AM">4:15 AM</option>
                                        <option class="text-black" value="4:30AM">4:30 AM</option>
                                        <option class="text-black" value="4:45AM">4:45 AM</option>
                                        <option class="text-black" value="5:00AM">5:00 AM</option>
                                        <option class="text-black" value="5:15AM">5:15 AM</option>
                                        <option class="text-black" value="5:30AM">5:30 AM</option>
                                        <option class="text-black" value="5:45AM">5:45 AM</option>
                                        <option class="text-black" value="6:00AM">6:00 AM</option>
                                        <option class="text-black" value="6:15AM">6:15 AM</option>
                                        <option class="text-black" value="6:30AM">6:30 AM</option>
                                        <option class="text-black" value="6:45AM">6:45 AM</option>
                                        <option class="text-black" value="7:00AM">7:00 AM</option>
                                        <option class="text-black" value="7:15AM">7:15 AM</option>
                                        <option class="text-black" value="7:30AM">7:30 AM</option>
                                        <option class="text-black" value="7:45AM">7:45 AM</option>
                                        <option class="text-black" value="8:00AM">8:00 AM</option>
                                        <option class="text-black" value="8:15AM">8:15 AM</option>
                                        <option class="text-black" value="8:30AM">8:30 AM</option>
                                        <option class="text-black" value="8:45AM">8:45 AM</option>
                                        <option class="text-black" value="9:00AM">9:00 AM</option>
                                        <option class="text-black" value="9:15AM">9:15 AM</option>
                                        <option class="text-black" value="9:30AM">9:30 AM</option>
                                        <option class="text-black" value="9:45AM">9:45 AM</option>
                                        <option class="text-black" value="10:00AM">10:00 AM</option>
                                        <option class="text-black" value="10:15AM">10:15 AM</option>
                                        <option class="text-black" value="10:30AM">10:30 AM</option>
                                        <option class="text-black" value="10:45AM">10:45 AM</option>
                                        <option class="text-black" value="11:00AM">11:00 AM</option>
                                        <option class="text-black" value="11:15AM">11:15 AM</option>
                                        <option class="text-black" value="11:30AM">11:30 AM</option>
                                        <option class="text-black" value="11:45AM">11:45 AM</option>
                                        <option class="text-black" value="12:00PM">12:00 PM</option>
                                        <option class="text-black" value="12:15PM">12:15 PM</option>
                                        <option class="text-black" value="12:30PM">12:30 PM</option>
                                        <option class="text-black" value="12:45PM">12:45 PM</option>
                                        <option class="text-black" value="1:00PM">1:00 PM</option>
                                        <option class="text-black" value="1:15PM">1:15 PM</option>
                                        <option class="text-black" value="1:30PM">1:30 PM</option>
                                        <option class="text-black" value="1:45PM">1:45 PM</option>
                                        <option class="text-black" value="2:00PM">2:00 PM</option>
                                        <option class="text-black" value="2:15PM">2:15 PM</option>
                                        <option class="text-black" value="2:30PM">2:30 PM</option>
                                        <option class="text-black" value="2:45PM">2:45 PM</option>
                                        <option class="text-black" value="3:00PM">3:00 PM</option>
                                        <option class="text-black" value="3:15PM">3:15 PM</option>
                                        <option class="text-black" value="3:30PM">3:30 PM</option>
                                        <option class="text-black" value="3:45PM">3:45 PM</option>
                                        <option class="text-black" value="4:00PM">4:00 PM</option>
                                        <option class="text-black" value="4:15PM">4:15 PM</option>
                                        <option class="text-black" value="4:30PM">4:30 PM</option>
                                        <option class="text-black" value="4:45PM">4:45 PM</option>
                                        <option class="text-black" value="5:00PM">5:00 PM</option>
                                        <option class="text-black" value="5:15PM">5:15 PM</option>
                                        <option class="text-black" value="5:30PM">5:30 PM</option>
                                        <option class="text-black" value="5:45PM">5:45 PM</option>
                                        <option class="text-black" value="6:00PM">6:00 PM</option>
                                        <option class="text-black" value="6:15PM">6:15 PM</option>
                                        <option class="text-black" value="6:30PM">6:30 PM</option>
                                        <option class="text-black" value="6:45PM">6:45 PM</option>
                                        <option class="text-black" value="7:00PM">7:00 PM</option>
                                        <option class="text-black" value="7:15PM">7:15 PM</option>
                                        <option class="text-black" value="7:30PM">7:30 PM</option>
                                        <option class="text-black" value="7:45PM">7:45 PM</option>
                                        <option class="text-black" value="8:00PM">8:00 PM</option>
                                        <option class="text-black" value="8:15PM">8:15 PM</option>
                                        <option class="text-black" value="8:30PM">8:30 PM</option>
                                        <option class="text-black" value="8:45PM">8:45 PM</option>
                                        <option class="text-black" value="9:00PM">9:00 PM</option>  
                                        <option class="text-black" value="9:15PM">9:15 PM</option>
                                        <option class="text-black" value="9:30PM">9:30 PM</option>
                                        <option class="text-black" value="9:45PM">9:45 PM</option>
                                        <option class="text-black" value="10:00PM">10:00 PM</option>
                                        <option class="text-black" value="10:15PM">10:15 PM</option>
                                        <option class="text-black" value="10:30PM">10:30 PM</option>
                                        <option class="text-black" value="10:45PM">10:45 PM</option>
                                        <option class="text-black" value="11:00PM">11:00 PM</option>
                                        <option class="text-black" value="11:15PM">11:15 PM</option>
                                        <option class="text-black" value="11:30PM">11:30 PM</option>
                                        <option class="text-black" value="11:45PM">11:45 PM</option>
                                    </select>
                                     </div> --}}
                <div class="d-flex flex-column col-lg-2 col-md-3">

                    {{-- <label for="person">Persons</label> --}}
                    <span class="rounded-3 border-1">
                        <i class="fa-regular fa-user text-secondary"></i>
                        <select name="persons" name="person" id="person" class=" text-center py-2 border-0 no-bg">
                            <option value="1" class="text-black">1 {{ __('msg.person') }}</option>
                            <option value="2" class="text-black">2 {{ __('msg.person') }}</option>
                            <option value="3" class="text-black">3 {{ __('msg.person') }}</option>
                            <option value="4" class="text-black">4 {{ __('msg.person') }}</option>
                            <option value="5" class="text-black">5 {{ __('msg.person') }}</option>
                            <option value="6" class="text-black">6 {{ __('msg.person') }}</option>
                            <option value="7" class="text-black">7 {{ __('msg.person') }}</option>
                            <option value="8" class="text-black">8 {{ __('msg.person') }}</option>
                            <option value="9" class="text-black">9 {{ __('msg.person') }}</option>
                            <option value="10" class="text-black">10 {{ __('msg.person') }}</option>
                            <option value="11" class="text-black">11 {{ __('msg.person') }}</option>
                            <option value="12" class="text-black">12 {{ __('msg.person') }}</option>
                            <option value="13" class="text-black">13 {{ __('msg.person') }}</option>
                            <option value="14" class="text-black">14 {{ __('msg.person') }}</option>
                            <option value="15" class="text-black">15 {{ __('msg.person') }}</option>
                            <option value="16" class="text-black">16 {{ __('msg.person') }}</option>
                            <option value="17" class="text-black">17 {{ __('msg.person') }}</option>
                            <option value="18" class="text-black">18 {{ __('msg.person') }}</option>
                            <option value="19" class="text-black">19 {{ __('msg.person') }}</option>
                            <option value="20" class="text-black">20 {{ __('msg.person') }}</option>
                            <option value="larger_party" class="text-black">{{ __('msg.larger_party') }}</option>
                        </select>
                    </span>
                    <span class="text-danger opacity-0">{{ $errors->first('location') }}</span>
                </div>

                <div class="d-flex flex-column align-items-center col-lg-5 col-md-6">
                    <span class="col-12 border-1 rounded-3 d-flex ps-2">
                        <i class="fa-solid fa-magnifying-glass fs-4 pt-2 mt-1 text-dark col-1"></i>
                        <input type="text" name="location" class=" col-11 border-0 px-2 py-2 this_focus" placeholder="{{ __('msg.search') }}">
                    </span>
                    <span class="text-danger">{{ $errors->first('location') }}</span>
                </div>
                <div class="d-flex flex-column col-md-3 col-lg-2">
                    <span class="col-lg-12 btn-danger rounded-3">
                        {{-- <i class="fa-regular fa-paper-plane"></i> --}}
                        <i class="fa-solid fa-magnifying-glass fs-6"></i>
                        <input type="submit" value="{{ __('msg.lets_go') }}" class="text-white text-bold no-bg border-0 px-3 py-2 ">
                    </span>
                    <span class="text-danger opacity-0">{{$errors->first('location')}}</span>
                </div>
            </form>
        </div>
    </div>
    {{-- <div class="de-overlay"></div> --}}
    <div class="container mt-5 ">
        <div class="row ">
            <div id="carouselExampleAutoplaying" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner">
                    @foreach($top_banner as $index => $banner)
                    {{-- <p>{{$banner}}</p> --}}
                    <div class="carousel-item @if($index == 0) active @endif">
                        <img src="{{asset('./uploads/admin_images/'. $banner->top_banner)}}" class="d-block rounded-5" style="height: 50vh; object-fit: cover; object-position: center;" alt="...">
                    </div>
                    @endforeach
                </div>
                {{-- <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button> --}}
            </div>
            {{-- <img src="{{asset('/frontend/images/background/dinesXhomebanner2.jpeg')}}" class="rounded-5 main-banner" alt=""> --}}
        </div>
    </div>

    <section id="" class="relative ">
        <div class="container d-flex flex-column align-items-center">
            <div class="row hexagon-wrapper mb-5 col-12 d-flex flex-column align-items-center justify-content-center">
                <span class="d-flex justify-content-center">
                    <h2 class="">{{ __('msg.cuisine_head') }}</h2>
                </span>
                <div class="d-flex scroll-container cuisine_slider gap-4 justify-content-around">
                    <div class="cuisine_slider_inner d-flex gap-4">

                        @foreach ($cuisines as $cuisine)
                        <a href="{{route('dinesX.search.cuisine',$cuisine->id)}}" class="cuisine_anchor">
                            <span class="cuisine_circle rounded-circle text-white overflow-hidden d-flex align-items-center justify-content-center">
                                <img src="{{asset('/uploads/admin_images/'.$cuisine->cuisine_img)}}" width="110%" alt="">
                            </span>
                            <h4 class="cuisine_name mt-3 text-center">{{__('cuisine.' . strtolower($cuisine->cuisine_name))}}</h4>
                        </a>
                        @endforeach

                    </div>
                </div>
            </div>
            <div class="row hexagon-wrapper mb-5 col-12 d-flex flex-column align-items-center justify-content-center">
                <span class="d-flex justify-content-center">
                    <h2 class="">{{ __('msg.more_dinesx') }}</h2>
                </span>
                <div class="d-flex scroll-container more_slider justify-content-around">
                    <div class="more-slider col-12 d-flex gap-2">
                        @foreach ($explore_more as $card)
                        <a href="{{route('dinesX.search.option',$card->id)}}" class="more_anchor col-lg-3 col-md-4 col-12 d-flex justify-content-center rounded-4 py-3 px-2 gap-5 align-items-center flex-column border-2 border-secondary border">
                            <h4 class="more_name  text-center">{{__('more_dinesx.' . strtolower($card->explore_more_name))}}</h4>
                            <span class="rounded-bottom-4  rounded-top-1 text-white overflow-hidden d-flex align-items-center justify-content-center">
                                <img src="{{asset('/uploads/admin_images/'.$card->explore_more_img)}}" class="more_image" width="120%" alt="">
                            </span>
                        </a>
                        @endforeach


                    </div>
                </div>
            </div>


            <div class="container pt-5  d-flex justify-content-center">
                <div class="row spot-wrapper mt-5 col-12 d-flex flex-column align-items-center justify-content-center">
                    <span class="d-flex justify-content-center">
                        <h2 class="">{{ __('msg.spotlight') }}</h2>
                    </span>
                    <div class="d-flex spot-container scroll-container spotrest-container justify-content-around">
                        <div class="spot-slider d-flex col-12 gap-2">
                            @foreach ($spotRestaurants as $spotRestaurant)
                            @php
                            $spotRating = RatingAndReview::where('rest_id', $spotRestaurant->id)->get();
                            $avg = round($spotRating->avg('rating'),1);
                            @endphp

                            <form action="{{ route('dinesX.single.restaurant',$spotRestaurant->id) }}" class="col-lg-3 col-md-4 rounded-1 col-12 bg-body-tertiary spot-card border-1 p-2" method="post">
                                @csrf
                                <input type="hidden" name="location" value="{{ $spotRestaurant->city }}">
                                <button type="submit" class="bg-body-tertiary border-0 p-0">
                                    <div class="row d-flex align-items-center flex-column">
                                        <div class="col-11 text-light rounded-1 d-flex align-items-center justify-content-center overflow-hidden">
                                            <img src="{{ asset('./uploads/restaurant_img/'.$spotRestaurant->main_img) }}" width="110%" class="spotimg" alt="">
                                        </div>
                                        <div class="col-md-11 text-wrap d-flex flex-column justify-content-start align-items-start">
                                            <h4>{{$spotRestaurant->name}}</h4>
                                            <p>{{$spotRestaurant->city}}</p>
                                            <div class="review-wrapper d-flex align-items-start ">
                                                <div class=" ">
                                                    @for ($i = 1; $i <= 5; $i++) @php $isFullStar=false; $isHalfStar=false; if ($avg>= $i) {
                                                        $isFullStar = true;
                                                        }

                                                        elseif ($avg >= $i - 0.5 && $avg < $i) { $isHalfStar=true; } else { $isFullStar=false; $isHalfStar=false; } @endphp @if ($isHalfStar) <i class="fa-solid fa-star-half-stroke ratingStar" star-value="{{ $i }}"></i>
                                                            @elseif ($isFullStar)
                                                            <i class="fa-solid fa-star ratingStar" star-value="{{ $i }}"></i>
                                                            @else
                                                            <i class="fa-regular fa-star ratingStar" star-value="{{ $i }}"></i>
                                                            @endif
                                                            @endfor

                                                            <input type="hidden" name="rating" class="form-control rating-input" id="ratingInput" value="{{ $avg }}">
                                                </div>
                                                <p class="ms-3 ">{{ $avg }} {{ __('msg.rating') }}</p>
                                            </div>
                                        </div>
                                    </div>
                                </button>
                            </form>

                            @endforeach

                        </div>
                    </div>
                </div>
            </div>
            <div class="container pt-5 d-flex justify-content-center">
                <div class="row spot-wrapper mt-5 col-12 d-flex flex-column align-items-center justify-content-center">
                    <span class="d-flex justify-content-center">
                        <h2 class="">{{ __('msg.sponsor') }}</h2>
                    </span>
                    <h4>{{ __('msg.featured') }}</h4>
                    <div class="d-flex feature-container scroll-container gap-4 justify-content-around">
                        <div class="feature-slider d-flex col-12 gap-2">
                            @foreach ($featureRestaurants as $featureRestaurant)
                            <form action="{{ route('dinesX.single.restaurant',$featureRestaurant->id) }}" class="col-lg-3 col-md-4 col-12 rounded-1 bg-body-tertiary feature-card border-1 p-2" method="post">
                                @csrf
                                <input type="hidden" name="location" value="{{ $featureRestaurant->city }}">
                                <button type="submit" class="no-bg border-0 p-0">
                                    <div class="row d-flex align-items-center flex-column">
                                        <div class="col-11 text-light rounded-1 d-flex align-items-center justify-content-center overflow-hidden">
                                            <img src="{{ asset('./uploads/restaurant_img/'.$featureRestaurant->main_img) }}" width="110%" class="featureimg" alt="">

                                        </div>
                                        <div class="col-md-11 ms-2 text-wrap d-flex flex-column justify-content-start align-items-start">
                                            <h4>{{$featureRestaurant->name}}</h4>
                                            <p>{{$featureRestaurant->city}}</p>
                                        </div>
                                    </div>
                                </button>
                            </form>
                            @endforeach

                        </div>
                    </div>
                </div>
            </div>
            <div class="container pt-5 d-flex justify-content-center">
                <div class="row spot-wrapper mt-5 col-12 d-flex flex-column align-items-center justify-content-center">
                    <h4>{{ __('msg.budget') }}</h4>
                    <div class="budget-container scroll-container justify-content-around">
                        <div class="spot-slider d-flex col-12 gap-2">
                            @foreach ($budgetRestaurants as $budgetRestaurant)
                            <form action="{{ route('dinesX.single.restaurant',$budgetRestaurant->id) }}" class="col-lg-3 col-md-4 col-12 rounded-1 bg-body-tertiary budget-card border-1 p-2" method="post">
                                @csrf
                                <input type="hidden" name="location" value="{{ $budgetRestaurant->city }}">
                                <button type="submit" class="no-bg border-0 p-0">
                                    <div class="row d-flex align-items-center flex-column">
                                        <div class="col-11 text-light rounded-1 d-flex align-items-center justify-content-center overflow-hidden">
                                            <img src="{{ asset('./uploads/restaurant_img/'.$budgetRestaurant->main_img) }}" width="110%" class="budgetimg" alt="">
                                        </div>
                                        <div class="col-md-11 ms-2 text-wrap d-flex flex-column justify-content-start align-items-start">
                                            <h4>{{$budgetRestaurant->name}}</h4>
                                            <p>{{$budgetRestaurant->city}}</p>
                                        </div>
                                    </div>
                                </button>
                            </form>
                            @endforeach

                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="container mt-5 pt-3 ">
            <div class="py-3 border-bottom">
                <h3>{{ __('msg.explore_dinesx') }}</h3>
            </div>
            <div class="row mt-4 d-flex align-items-center gap-4 justify-content-between">
                <form action="{{ route('dinesX.search') }}" method="POST" class="col-md-3 ">
                    @csrf
                    <input type="hidden" name="persons" value="1">
                    <input type="submit" name="location" class="col-md-12 py-3 explore_widget btn rounded-4 btn-outline-danger border-dark" value="London" readonly>
                </form>
                <form action="{{ route('dinesX.search') }}" method="POST" class="col-md-3">
                    @csrf
                    <input type="hidden" name="persons" value="1">
                    <input type="submit" name="location" class="col-md-12 py-3 explore_widget btn rounded-4 btn-outline-danger border-dark" value="Birmingham" readonly>
                </form>
                <form action="{{ route('dinesX.search') }}" method="POST" class="col-md-3">
                    @csrf
                    <input type="hidden" name="persons" value="1">
                    <input type="submit" name="location" class="col-md-12 py-3 explore_widget btn rounded-4 btn-outline-danger border-dark" value="Glasgow" readonly>
                </form>
                <form action="{{ route('dinesX.search') }}" method="POST" class="col-md-3">
                    @csrf
                    <input type="hidden" name="persons" value="1">
                    <input type="submit" name="location" class="col-md-12 py-3 explore_widget btn rounded-4 btn-outline-danger border-dark" value="Liverpool" readonly>
                </form>
                <form action="{{ route('dinesX.search') }}" method="POST" class="col-md-3">
                    @csrf
                    <input type="hidden" name="persons" value="1">
                    <input type="submit" name="location" class="col-md-12 py-3 explore_widget btn rounded-4 btn-outline-danger border-dark" value="Bristol" readonly>
                </form>
                <form action="{{ route('dinesX.search') }}" method="POST" class="col-md-3">
                    @csrf
                    <input type="hidden" name="persons" value="1">
                    <input type="submit" name="location" class="col-md-12 py-3 explore_widget btn rounded-4 btn-outline-danger border-dark" value="Manchester" readonly>
                </form>
                <form action="{{ route('dinesX.search') }}" method="POST" class="col-md-3">
                    @csrf
                    <input type="hidden" name="persons" value="1">
                    <input type="submit" name="location" class="col-md-12 py-3 explore_widget btn rounded-4 btn-outline-danger border-dark" value="Sheffield" readonly>
                </form>
                <form action="{{ route('dinesX.search') }}" method="POST" class="col-md-3">
                    @csrf
                    <input type="hidden" name="persons" value="1">
                    <input type="submit" name="location" class="col-md-12 py-3 explore_widget btn rounded-4 btn-outline-danger border-dark" value="Leeds" readonly>
                </form>
                <form action="{{ route('dinesX.search') }}" method="POST" class="col-md-3">
                    @csrf
                    <input type="hidden" name="persons" value="1">
                    <input type="submit" name="location" class="col-md-12 py-3 explore_widget btn rounded-4 btn-outline-danger border-dark" value="Edinburgh" readonly>
                </form>
                <form action="{{ route('dinesX.search') }}" method="POST" class="col-md-3">
                    @csrf
                    <input type="hidden" name="persons" value="1">
                    <input type="submit" name="location" class="col-md-12 py-3 explore_widget btn rounded-4 btn-outline-danger border-dark" value="Leicester" readonly>
                </form>
                <form action="{{ route('dinesX.search') }}" method="POST" class="col-md-3">
                    @csrf
                    <input type="hidden" name="persons" value="1">
                    <input type="submit" name="location" class="col-md-12 py-3 explore_widget btn rounded-4 btn-outline-danger border-dark" value="Bradford" readonly>
                </form>
                <form action="{{ route('dinesX.search') }}" method="POST" class="col-md-3">
                    @csrf
                    <input type="hidden" name="persons" value="1">
                    <input type="submit" name="location" class="col-md-12 py-3 explore_widget btn rounded-4 btn-outline-danger border-dark" value="Belfast" readonly>
                </form>
                <form action="{{ route('dinesX.search') }}" method="POST" class="col-md-3">
                    @csrf
                    <input type="hidden" name="persons" value="1">
                    <input type="submit" name="location" class="col-md-12 py-3 explore_widget btn rounded-4 btn-outline-danger border-dark" value="Nottingham" readonly>
                </form>
                <form action="{{ route('dinesX.search') }}" method="POST" class="col-md-3">
                    @csrf
                    <input type="hidden" name="persons" value="1">
                    <input type="submit" name="location" class="col-md-12 py-3 explore_widget btn rounded-4 btn-outline-danger border-dark" value="Newcastle" readonly>
                </form>
                <form action="{{ route('dinesX.search') }}" method="POST" class="col-md-3">
                    @csrf
                    <input type="hidden" name="persons" value="1">
                    <input type="submit" name="location" class="col-md-12 py-3 explore_widget btn rounded-4 btn-outline-danger border-dark" value="Southampton" readonly>
                </form>
                <form action="{{ route('dinesX.search') }}" method="POST" class="col-md-3">
                    @csrf
                    <input type="hidden" name="persons" value="1">
                    <input type="submit" name="location" class="col-md-12 py-3 explore_widget btn rounded-4 btn-outline-danger border-dark" value="Derby" readonly>
                </form>
                <form action="{{ route('dinesX.search') }}" method="POST" class="col-md-3">
                    @csrf
                    <input type="hidden" name="persons" value="1">
                    <input type="submit" name="location" class="col-md-12 py-3 explore_widget btn rounded-4 btn-outline-danger border-dark" value="Kent" readonly>
                </form>
                <form action="{{ route('dinesX.search') }}" method="POST" class="col-md-3">
                    @csrf
                    <input type="hidden" name="persons" value="1">
                    <input type="submit" name="location" class="col-md-12 py-3 explore_widget btn rounded-4 btn-outline-danger border-dark" value="Cardiff" readonly>
                </form>
            </div>
        </div>
        <div class="container mt-5 ">
            <div class="row ">
                <div id="carouselExampleAutoplaying" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner">
                        @foreach($bottom_banner as $index => $banner)
                        <div class="carousel-item @if($index == 0) active @endif">
                            <img src="{{asset('./uploads/admin_images/'.$banner->bottom_banner)}}" class="d-block rounded-5" style="height: 50vh; object-fit: cover; object-position: center;" alt="...">
                        </div>
                        @endforeach
                    </div>
                    {{-- <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button> --}}
                    {{-- <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button> --}}
                </div>
                {{-- <img src="{{asset('/frontend/images/background/image1.png')}}" class="rounded-5 main-banner" alt=""> --}}
            </div>
        </div>
        {{-- <div class="container mt-5">
            <div class="row mt-4 rounded-5 py-5 ps-5 text-white">
                <div class="col-md-10 py-5 px-5">
                    <img src="{{asset('/frontend/images/background/dinesXhomebanner2.jpeg')}}" class="rounded-5 main-banner" alt=""> --}}
        {{-- <img src="{{asset('backend/assets/images/icons/dinesx-logo.jpg')}}" width="10" class="col-lg-2 col-md-3 col-4" alt=""> --}}
        {{-- <h2 class="mt-3 mb-0 fw-bold">Get the DinesX App now!</h2>
                    <h5 class="m-0">For best offers and discounts</h5> --}}
        {{-- </div>
            </div>
        </div> --}}
    </section>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        let ratingInputs = document.querySelectorAll('.rating-input');

        ratingInputs.forEach(ratingInput => {
            let ratingStars = ratingInput.closest('.review-wrapper').querySelectorAll('.ratingStar');
            let currentRating = ratingInput.value;

            if (currentRating) {
                for (let i = 0; i < currentRating; i++) {
                    ratingStars[i].classList.add('text-warning');
                }
            }
        });


    });

    const cuisineContainer = document.querySelector('.cuisine_slider.scroll-container');
    const cuisineItems = cuisineContainer.querySelectorAll('.cuisine_anchor');
    let cuisineIndex = 0;

    function getItemWidth() {
        const item = cuisineItems[0];
        const style = window.getComputedStyle(item);
        const margin = parseFloat(style.marginLeft) + parseFloat(style.marginRight);
        return item.offsetWidth + margin;
    }

    let itemWidth = getItemWidth();

    function scrollToItem(index, behavior = 'smooth') {
        cuisineContainer.scrollTo({
            left: index * itemWidth
            , behavior: behavior
        });
    }

    function autoScroll() {
        cuisineIndex++;
        if (cuisineIndex >= cuisineItems.length) {
            scrollToItem(0, 'auto');
            cuisineIndex = 0;

            // Slightly longer delay to ensure reset is processed
            setTimeout(() => {
                scrollToItem(cuisineIndex, 'smooth');
            }, 100);
        } else {
            scrollToItem(cuisineIndex);
        }
    }

    setInterval(autoScroll, 3000);



    // const moreContainer = document.querySelector('.more_slider.scroll-container');
    // const moreItems = moreContainer.querySelectorAll('.more_anchor');

    // let moreIndex = 0;

    // setInterval(() => {
    //     moreIndex++;

    //     if (moreIndex >= moreItems.length) {
    //         moreIndex = 0;
    //         // Instant jump back to the first item
    //         moreContainer.scrollTo({
    //             left: moreItems[moreIndex].offsetLeft
    //             , behavior: 'auto' // prevents slow scroll back
    //         });
    //     } else {
    //         // Smooth scroll to the next item
    //         moreContainer.scrollTo({
    //             left: moreItems[moreIndex].offsetLeft
    //             , behavior: 'smooth'
    //         });
    //     }
    // }, 3000);

    const spotrestContainer = document.querySelector('.scroll-container.spot-container');
    const spotItems = spotrestContainer.querySelectorAll('.spot-card');
    let spotIndex = 0;

    function getSpotItemWidth() {
        const item = spotItems[0];
        const style = window.getComputedStyle(item);
        const margin = parseFloat(style.marginLeft) + parseFloat(style.marginRight);
        return item.offsetWidth + margin;
    }

    let spotItemWidth = getSpotItemWidth();

    function scrollToSpotItem(index, behavior = 'smooth') {
        spotrestContainer.scrollTo({
            left: index * spotItemWidth
            , behavior: behavior
        });
    }

    function autoScrollSpots() {
        spotIndex++;
        if (spotIndex >= spotItems.length) {
            scrollToSpotItem(0, 'auto');
            spotIndex = 0;

            // Small delay to allow the hard reset to complete
            setTimeout(() => {
                scrollToSpotItem(spotIndex, 'smooth');
            }, 100);
        } else {
            scrollToSpotItem(spotIndex);
        }
    }

    setInterval(autoScrollSpots, 3000);


    const featurerestContainer = document.querySelector('.scroll-container.feature-container');
    const featureItems = featurerestContainer.querySelectorAll('.feature-card');

    let featureIndex = 0;

    setInterval(() => {
        featureIndex++;

        if (featureIndex >= featureItems.length) {
            featureIndex = 0;
            // Instant jump back to the first item
            featurerestContainer.scrollTo({
                left: featureItems[featureIndex].offsetLeft
                , behavior: 'auto' // prevents slow scroll back
            });
        } else {
            // Smooth scroll to the next item
            featurerestContainer.scrollTo({
                left: featureItems[featureIndex].offsetLeft
                , behavior: 'smooth'
            });
        }
    }, 3000);

    const budgetrestContainer = document.querySelector('.scroll-container.budget-container');
    const budgetItems = budgetrestContainer.querySelectorAll('.budget-card');

    let budgetIndex = 0;

    setInterval(() => {
        budgetIndex++;

        if (budgetIndex >= budgetItems.length) {
            budgetIndex = 0;
            // Instant jump back to the first item
            budgetrestContainer.scrollTo({
                left: budgetItems[budgetIndex].offsetLeft
                , behavior: 'auto' // prevents slow scroll back
            });
        } else {
            // Smooth scroll to the next item
            budgetrestContainer.scrollTo({
                left: budgetItems[budgetIndex].offsetLeft
                , behavior: 'smooth'
            });
        }
    }, 3000);

</script>

@endsection
