@extends('frontend.body.head')
@section('title' , 'DinesX | '.$singleSearchRest->name)
@section('content')
@php
use App\Models\User;
use App\Models\Booking;
use Carbon\Carbon;
@endphp
<a href="#" id="back-to-top"></a>
<div id="de-loader"></div>
<div class="no-bottom no-top" id="content">

    {{-- <div id="top"></div> --}}
    <section id="" class="pt-0  text-light ">
    </section>
    <section class="pt-4 sm-pt-40 no-bottom">
        <div class="owl-custom-nav menu-float" data-target="#gallery-carousel">
            <a class="btn-next"></a>
            <a class="btn-prev"></a>

            <div id="gallery-carousel" class="owl-3-cols-autowidth owl-carousel owl-theme">
                @foreach($catalog_images as $catalog_image)
                <img src="@if($catalog_image != null) {{ asset('./uploads/restaurant_img/'.$catalog_image->catalog_img)}} @endif" class="h-600px" alt="">
                @endforeach
            </div>
        </div>
    </section>

    <section>
        <div class="container">
            <div class="row g-4 gx-5">
                <div class="col-lg-7">
                    <h2>{{ $singleSearchRest->name }}</h2>
                    <p><i class="fa-solid fa-location-dot me-2"></i>{{$singleSearchRest->b_address}}</p>
                    <p><i class="fa-solid fa-phone me-2"></i>{{ $singleSearchRest->contact }}</p>
                    <p>@if($descp != null) {{GoogleTranslate::trans( $descp->descp ,app()->getLocale())}} @else No description found @endif </p>
                    <h3>{{ __('msg.menu') }}</h3>
                    <div id="carouselExampleControls" class="carousel slide" data-bs-ride="carousel">
                        <div class="carousel-inner">
                            @foreach($menu_images as $index => $image)
                            <div class="carousel-item @if($index == 0) active @endif">
                                <img src="{{ asset('uploads/restaurant_img/'.$image->menu_img)}}" class="d-block " height="100" alt="...">
                            </div>
                            @endforeach
                        </div>
                        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Previous</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Next</span>
                        </button>
                    </div>

                    <div class="d-flex flex-column text-wrap mt-4">
                        <h3>{{ __('msg.popular_dish') }}</h3>
                        <p>@foreach($popular_dishes as $index => $dish){{$dish->dish_name}}@if($index == count($popular_dishes) - 1). @else, @endif @endforeach</p>
                    </div>
                    <div class="d-flex flex-column text-wrap">
                        <h3>{{ __('msg.cuisine') }}</h3>
                        <div class="d-flex">
                            @if(isset($singleSearchRest->cuisine_option_1))
                            <p>{{$singleSearchRest->cuisine_option_1}}</p> &nbsp;
                            @endif
                            @if(isset($singleSearchRest->cuisine_option_2))
                            <p>{{$singleSearchRest->cuisine_option_2}}</p> &nbsp;
                            @endif
                            @if(isset($singleSearchRest->cuisine_option_3))
                            <p>{{$singleSearchRest->cuisine_option_3}}</p> &nbsp;
                            @endif
                            @if(isset($singleSearchRest->cuisine_option_4))
                            <p>{{$singleSearchRest->cuisine_option_4}}</p> &nbsp;
                            @endif
                            @if(isset($singleSearchRest->cuisine_option_5))
                            <p>{{$singleSearchRest->cuisine_option_5}}</p> &nbsp;
                            @endif
                            @if(isset($singleSearchRest->cuisine_option_6))
                            <p>{{$singleSearchRest->cuisine_option_6}}</p> &nbsp;
                            @endif
                            @if(isset($singleSearchRest->cuisine_option_7))
                            <p>{{$singleSearchRest->cuisine_option_7}}</p> &nbsp;
                            @endif
                            @if(isset($singleSearchRest->cuisine_option_8))
                            <p>{{$singleSearchRest->cuisine_option_8}}</p> &nbsp;
                            @endif
                            @if(isset($singleSearchRest->cuisine_option_9))
                            <p>{{$singleSearchRest->cuisine_option_9}}</p> &nbsp;
                            @endif
                            @if(isset($singleSearchRest->cuisine_option_10))
                            <p>{{$singleSearchRest->cuisine_option_10}}</p> &nbsp;
                            @endif
                            @if(isset($singleSearchRest->cuisine_option_11))
                            <p>{{$singleSearchRest->cuisine_option_11}}</p> &nbsp;
                            @endif
                            @if(isset($singleSearchRest->cuisine_option_12))
                            <p>{{$singleSearchRest->cuisine_option_12}}</p> &nbsp;
                            @endif
                            @if(isset($singleSearchRest->cuisine_option_13))
                            <p>{{$singleSearchRest->cuisine_option_13}}</p> &nbsp;
                            @endif
                            @if(isset($singleSearchRest->cuisine_option_14))
                            <p>{{$singleSearchRest->cuisine_option_14}}</p> &nbsp;
                            @endif
                        </div>
                    </div>
                </div>
                <div class="col-lg-5 ">
                    <div class="border-1 p-4 pt-5">
                        @if($not_logged_in)
                        <div class="d-flex justify-content-center text-wrap">
                            <h4 class="text-danger">{{ __('msg.please') }} <a href="{{route('login')}}" class="mailto">{{ __('msg.login') }}</a> {{ __('msg.or') }} <a href="{{route('signup')}}" class="mailto">{{ __('msg.sign_up') }}</a> {{ __('msg.started') }}</h4>
                        </div>
                        @elseif($rest_logged_in)
                        <div class="d-flex flex-column justify-content-center align-items-center">
                            <h5 class="text-danger">{{ __('msg.rest_logout') }} {{ __('msg.please') }} <a href="{{route('restaurant.logout')}}" class="mailto">{{ __('msg.logout') }}</a></h5>
                        </div>
                        @else
                        <div class="d-flex justify-content-center">
                            <div>
                                <h3 class="link-underline-dark">{{ __('msg.make_reserve') }}</h3>
                            </div>
                        </div>
                        <form action="{{ route('dinesX.single.restaurant',$singleSearchRest->id) }}" method="post" class="mb-4">
                            @csrf
                            <input type="hidden" name="location" value="{{ $location }}">
                            <div class="rounded-3 border-1 overflow-hidden d-flex justify-content-around align-items-center col-md-12 mb-2">
                                <i class="fa-solid fa-calendar-days col-3 d-flex justify-content-end "></i>
                                <input type="date" name="date" id="date" class="py-2 col-9 text-left ps-5 border-0  @error('date') is-invalid @enderror" value="{{$date}}">
                                {{-- <input type="hidden" name="date" id="hiddenDate" value="{{ $date }}"> --}}
                            </div>
                            <div class="row d-flex align-items-center ">

                                <div class=" col-lg-6 col-md-12">
                                    <select name="persons" id="persons" class="col-12 text-center py-3 bg-body-secondary btn btn-square border-2">
                                        <option value="1" {{ $persons == '1' ? 'selected' : '' }}>1 {{ __('msg.person') }}</option>
                                        <option value="2" {{ $persons == '2' ? 'selected' : '' }}>2 {{ __('msg.person') }}</option>
                                        <option value="3" {{ $persons == '3' ? 'selected' : '' }}>3 {{ __('msg.person') }}</option>
                                        <option value="4" {{ $persons == '4' ? 'selected' : '' }}>4 {{ __('msg.person') }}</option>
                                        <option value="5" {{ $persons == '5' ? 'selected' : '' }}>5 {{ __('msg.person') }}</option>
                                        <option value="6" {{ $persons == '6' ? 'selected' : '' }}>6 {{ __('msg.person') }}</option>
                                        <option value="7" {{ $persons == '7' ? 'selected' : '' }}>7 {{ __('msg.person') }}</option>
                                        <option value="8" {{ $persons == '8' ? 'selected' : '' }}>8 {{ __('msg.person') }}</option>
                                        <option value="9" {{ $persons == '9' ? 'selected' : '' }}>9 {{ __('msg.person') }}</option>
                                        <option value="10" {{ $persons == '10' ? 'selected' : '' }}>10 {{ __('msg.person') }}</option>
                                        <option value="11" {{ $persons == '11' ? 'selected' : '' }}>11 {{ __('msg.person') }}</option>
                                        <option value="12" {{ $persons == '12' ? 'selected' : '' }}>12 {{ __('msg.person') }}</option>
                                        <option value="13" {{ $persons == '13' ? 'selected' : '' }}>13 {{ __('msg.person') }}</option>
                                        <option value="14" {{ $persons == '14' ? 'selected' : '' }}>14 {{ __('msg.person') }}</option>
                                        <option value="15" {{ $persons == '15' ? 'selected' : '' }}>15 {{ __('msg.person') }}</option>
                                        <option value="16" {{ $persons == '16' ? 'selected' : '' }}>16 {{ __('msg.person') }}</option>
                                        <option value="17" {{ $persons == '17' ? 'selected' : '' }}>17 {{ __('msg.person') }}</option>
                                        <option value="18" {{ $persons == '18' ? 'selected' : '' }}>18 {{ __('msg.person') }}</option>
                                        <option value="19" {{ $persons == '19' ? 'selected' : '' }}>19 {{ __('msg.person') }}</option>
                                        <option value="20" {{ $persons == '20' ? 'selected' : '' }}>20 {{ __('msg.person') }}</option>
                                        <option value="larger_party" {{ $persons == 'larger_party' ? 'selected' : '' }}>{{ __('msg.larger_party') }}</option>
                                    </select>
                                </div>
                                <div class="d-flex flex-column justify-content-center  col-lg-6 col-md-12">
                                    <input type="submit" value="Search" class=" py-3 btn btn-secondary border-1">
                                </div>
                            </div>
                        </form>
                        <p>{{ __('msg.select_time') }}</p>
                        <div class=" d-flex justify-content-between flex-wrap gap-3">
                            @php
                            $timezone = 'Asia/Karachi';

                            $selectedDate = Carbon::parse($date, $timezone);
                            $isToday = $selectedDate->toDateString() === Carbon::now($timezone)->toDateString();

                            $now = Carbon::now($timezone);
                            $now24 = $now->format('H:i');
                            @endphp
                            @foreach ($locatSearchTime as $time)
                            @php
                            $slotTime = Carbon::createFromFormat('h:i A', $time->time_slot, $timezone)
                            ->setDate($selectedDate->year, $selectedDate->month, $selectedDate->day);

                            $slotTime24 = $slotTime->format('H:i');

                            // Skip past times if today
                            if ($isToday && $slotTime24 <= $now24) { continue; }; $totalTables=count($tables); $bookedTablesCount=Booking::where('rest_id', $singleSearchRest->id)
                                ->where('date', $date)
                                ->where('time', $time->time_slot)
                                ->where('paid', '1') // Only count paid bookings
                                ->count();


                                $isAvailable = $bookedTablesCount < $totalTables; @endphp @if ($isAvailable) <form action="{{ route('dinesX.table', $time->id) }}" method="post" class="col-3 d-flex justify-content-center ">
                                    @csrf
                                    <input type="hidden" name="location" value="{{ $location }}">
                                    <input type="hidden" name="date" value="{{ $date }}">
                                    <input type="hidden" name="persons" value="{{ $persons }}">
                                    <input type="submit" class="btn book-btn px-2 col-12 text-center btn-square btn-outline-secondary" value="{{ $time->time_slot }}">
                                    </form>
                                    @else
                                    <input type="submit" class="btn book-btn p-2 text-center btn-square btn-danger" disabled value="{{ $time->time_slot }}">
                                    @endif
                                    @endforeach
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            <div class="spacer-single"></div>

            <div class="row">
                <div class="review-wrapper">
                    <h5 class="mb-2">{{ $locatSearchRating->count() }} {{ __('msg.all_reviews') }}</h5>
                    @php
                    $avg = round($locatSearchRating->avg('rating'),1);
                    @endphp
                    <div class="g-4 ">
                        @for ($i = 1; $i <= 5; $i++) @php if ($avg>= $i) {
                            $isFullStar = true;
                            $isHalfStar = false;
                            } elseif ($avg >= ($i - 0.3) && $avg < $i) { $isFullStar=false; $isHalfStar=true; } else { $isFullStar=false; $isHalfStar=false; } @endphp @if ($isHalfStar) <i class="fa-solid fa-star-half-stroke ratingStar" star-value="{{ $i }}"></i>
                                @elseif ($isFullStar)
                                <i class="fa-solid fa-star ratingStar" star-value="{{ $i }}"></i>
                                @else
                                <i class="fa-regular fa-star ratingStar" star-value="{{ $i }}"></i>
                                @endif
                                @endfor

                                <input type="hidden" name="rating" class="form-control rating-input" id="ratingInput" value="{{ $avg }}">
                                <p>{{ $avg }} {{ __('msg.recent_rate') }}</p>
                    </div>
                    <hr>
                </div>
                @foreach ($locatSearchRating as $rating)
                @php
                $userProfile = User::where('id', $rating->user_id)->first();
                @endphp
                <div class="review-wrapper col-md-9">
                    <div class="d-flex justify-content-start align-items-start">
                        <div class="rounded-circle" style="overflow: hidden;">
                            <img src="{{ !empty($userProfile->photo) ? url('/uploads/user_img/' . $userProfile->photo) : url('/uploads/no_profile.jpg') }}" width="80" alt="User Profile Image">
                        </div>
                        <div class="d-flex flex-column justify-content-center mt-1 ps-3">
                            <h5>{{ $userProfile->name }}</h5>
                            <div class="d-flex align-items-start">
                                <div class="d-flex mt-1 gap-1 fs-6">
                                    <i class="fa-solid fa-star ratingStar" star-value="1"></i>
                                    <i class="fa-solid fa-star ratingStar" star-value="2"></i>
                                    <i class="fa-solid fa-star ratingStar" star-value="3"></i>
                                    <i class="fa-solid fa-star ratingStar" star-value="4"></i>
                                    <i class="fa-solid fa-star ratingStar" star-value="5"></i>
                                </div>
                                <!-- Add the rating-input class to target it in JavaScript -->
                                <input type="hidden" name="rating" class="form-control rating-input" id="ratingInput{{ $rating->id }}" value="{{ $rating->rating }}">
                                <p class="ms-3">{{ $rating->rating }}.0 {{ __('msg.rating') }}</p>
                            </div>
                        </div>
                    </div>
                    <p>{{$rating->comment}}</p>
                    <hr>
                </div>
                @endforeach
            </div>
        </div>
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

</script>
@endsection
