@extends('frontend.body.head')
@section('title', 'DinesX | Search Restaurant')
@section('content')
@php
use Carbon\Carbon;
use App\Models\TimeSlot;
use App\Models\Booking;
use App\Models\Restaurant;
use App\Models\Table;
@endphp
<style>
    .expand {
        height: 18vh;
        overflow: hidden;
    }

</style>
<a href="#" id="back-to-top"></a>
<div id="de-loader"></div>
<div class="no-bottom no-top" id="content">

    <div id="top"></div>
    <section id="section_form" class="relative ">
        @if(session('date') || (session('locatSearchRest') && session('location')&& session('persons')))
        @php
        $locatSearchRest = session('locatSearchRest');
        $date = session('date');
        $location = session('location');
        $persons = session('persons');
        @endphp
        <div class="container">
            <form action="{{ route('dinesX.search') }}" method="POST" id="searchForm" class="">
                @csrf
                <input type="hidden" name="location" value="{{ $location }}">
                <input type="hidden" name="date" value="{{ $date }}">
                <input type="hidden" name="persons" value="{{ $persons }}">
                <div class="row d-flex justify-content-around">
                    <div class="d-flex flex-column col-md-3">

                        <label for="date">{{ __('msg.date') }}</label>
                        <span class="rounded-3 border-1 px-4 overflow-hidden d-flex justify-content-around align-items-center">
                            <i class="fa-solid fa-calendar-days"></i>
                            <input type="text" id="searchDate" class="py-2 text-center border-0 no-bg @error('date') is-invalid @enderror" value="{{\Carbon\Carbon::parse($date)->format('d M')}}">
                        </span>
                        <input type="hidden" name="date" id="hiddenDate" value="{{ $date }}">
                    </div>
                    <div class="d-flex flex-column col-md-3">

                        <label for="person">{{ __('msg.person') }}</label>
                        <span class="rounded-3 border-1 d-flex align-items-center justify-content-center">
                            <i class="fa-regular fa-user  fs-5 text-secondary"></i>
                            <select name="persons" id="person" class=" text-center col-10 py-2 border-0">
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
                        </span>
                    </div>
                    <div class="d-flex flex-column col-md-4 ">

                        <label for="location">{{ __('msg.location') }}</label>
                        {{-- @php
                                $location = '';
                                foreach ($locatSearchRest as $data) {
                                $location = $data->city;
                                }
                                echo $location;
                                @endphp --}}
                        <span class="col-12 border-1 rounded-3 d-flex gap-3 align-items-center  ps-2">
                            <i class="fa-solid fa-magnifying-glass fs-4 text-dark col-1"></i>
                            <input type="text" name="location" class="  py-2 no-bg border-0" value="{{$location}}">
                        </span>
                    </div>
                    <div class="d-flex flex-column justify-content-center pt-4 col-md-2 ">

                        <input type="submit" value="Search" class=" py-2 btn btn-danger border-1">
                    </div>
                </div>

                <div class="container pt-5">
                    <div class="row g-4 d-flex justify-content-between">
                        <!-- room begin -->
                        <div class="col-lg-3">
                            {{-- <div class="row seating_options border-bottom pb-3 ">
                                <div class="d-flex align-items-center mb-2 gap-2">
                                    <i class="fa-solid fa-chair"></i>
                                    <h5 class="mt-2">{{GoogleTranslate::trans('Seating Options',app()->getLocale())}}</h5>
                        </div>

                        <div class="d-flex align-items-start  gap-2 ">
                            <div class="form-check form-switch">
                                <input class="form-check-input" name="seating[]" value="bar" type="checkbox" id="flexSwitchCheckBar" {{ in_array('bar', old('seating', session('optionval', [])) ?? []) ? 'checked' : '' }}>
                                <label class="form-check-label" for="flexSwitchCheckBar">{{GoogleTranslate::trans('Bar',app()->getLocale())}}</label>
                            </div>
                            <div id="response"></div>
                        </div>

                        <div class="d-flex align-items-start  gap-2 ">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="seating[]" value="counter" id="flexSwitchCheckCounter" {{ in_array('counter', old('seating', session('optionval', [])) ?? []) ? 'checked' : '' }}>
                                <label class="form-check-label" for="flexSwitchCheckCounter">{{GoogleTranslate::trans('Counter',app()->getLocale())}}</label>
                            </div>
                        </div>
                        <div class="d-flex align-items-start  gap-2 ">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="seating[]" value="standard" id="flexSwitchCheckStandard" {{ in_array('standard', old('seating', session('optionval', [])) ?? []) ? 'checked' : '' }}>
                                <label class="form-check-label" for="flexSwitchCheckStandard">{{GoogleTranslate::trans('Standard',app()->getLocale())}}</label>
                            </div>
                        </div>
                        <div class="d-flex align-items-start  gap-2 ">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="seating[]" value="hightop" id="flexSwitchCheckHightop" {{ in_array('hightop', old('seating', session('optionval', [])) ?? []) ? 'checked' : '' }}>
                                <label class="form-check-label" for="flexSwitchCheckHightop">{{GoogleTranslate::trans('High Top',app()->getLocale())}}</label>
                            </div>
                        </div>
                        <div class="d-flex align-items-start  gap-2 ">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="seating[]" value="outdoor" id="flexSwitchCheckOutdoor" {{ in_array('outdoor', old('seating', session('optionval', [])) ?? []) ? 'checked' : '' }}>
                                <label class="form-check-label" for="flexSwitchCheckOutdoor">{{GoogleTranslate::trans('High Top',app()->getLocale())}}</label>
                            </div>
                        </div>

                    </div> --}}
                    <div class="row regions border-bottom pb-3">
                        <div class="d-flex align-items-center mb-2 gap-2">
                            <i class="fa-solid fa-location-dot"></i>
                            <h5 class="mt-2">{{ __('msg.region') }}</h5>
                        </div>
                        <div class="d-flex align-items-start  gap-2 ">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="region[]" value="cityoflondon" id="flexSwitchCheckCityoflondon" {{ in_array('cityoflondon', old('region', session('region', [])) ?? []) ? 'checked' : '' }}>
                                <label class="form-check-label" for="flexSwitchCheckCityoflondon">{{ __('msg.city_london') }} london</label>
                            </div>
                            {{-- <h5 class="bg-warning">Bar</h5> --}}
                        </div>
                        <div class="d-flex align-items-start  gap-2 ">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="region[]" value="northlondon" id="flexSwitchCheckNorthlondon" {{ in_array('northlondon', old('region', session('region', [])) ?? []) ? 'checked' : '' }}>
                                <label class="form-check-label" for="flexSwitchCheckNorthlondon">{{ __('msg.north') }} london</label>
                            </div>
                            {{-- <h5 class="bg-warning">Bar</h5> --}}
                        </div>
                        <div class="d-flex align-items-start  gap-2 ">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="region[]" value="northwestlondon" id="flexSwitchCheckNorthWestlondon" {{ in_array('northwestlondon', old('region', session('region', [])) ?? []) ? 'checked' : '' }}>
                                <label class="form-check-label" for="flexSwitchCheckNorthWestlondon">{{ __('msg.north_west') }} london</label>
                            </div>
                            {{-- <h5 class="bg-warning">Bar</h5> --}}
                        </div>
                        <div class="d-flex align-items-start  gap-2 ">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="region[]" value="southeastlondon" id="flexSwitchCheckSouthEastlondon" {{ in_array('southeastlondon', old('region', session('region', [])) ?? []) ? 'checked' : '' }}>
                                <label class="form-check-label" for="flexSwitchCheckSouthEastlondon">{{ __('msg.south_east') }} london</label>
                            </div>
                            {{-- <h5 class="bg-warning">Bar</h5> --}}
                        </div>
                        <div class="d-flex align-items-start  gap-2 ">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="region[]" value="southwestlondon" id="flexSwitchCheckSouthWestlondon" {{ in_array('southwestlondon', old('region', session('region', [])) ?? []) ? 'checked' : '' }}>
                                <label class="form-check-label" for="flexSwitchCheckSouthWestlondon">{{ __('msg.south_west') }} london</label>
                            </div>
                            {{-- <h5 class="bg-warning">Bar</h5> --}}
                        </div>
                        <div class="d-flex align-items-start  gap-2 ">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="region[]" value="westendlondon" id="flexSwitchCheckWestEndlondon" {{ in_array('westendlondon', old('region', session('region', [])) ?? []) ? 'checked' : '' }}>
                                <label class="form-check-label" for="flexSwitchCheckWestEndlondon">{{ __('msg.west_end') }} london</label>
                            </div>
                            {{-- <h5 class="bg-warning">Bar</h5> --}}
                        </div>
                    </div>
                    {{-- <div class="row neighborhoods border-bottom ">
                                        <div class="d-flex align-items-center  gap-2">
                                            <i class="fa-solid fa-city"></i>
                                            <h5 class="mt-3">Neighborhoods</h5>
                                        </div>
                                        <div class="expand" id="expandDiv">
                                            <div class="d-flex align-items-start  gap-2 ">
                                                <div class="form-check form-switch">
                                                    <input class="form-check-input" type="checkbox" id="flexSwitchCheckAldwych">
                                                    <label class="form-check-label" for="flexSwitchCheckAldwych">Aldwych</label>
                                                </div>
                                                
                                            </div>
                                            <div class="d-flex align-items-start  gap-2 ">
                                                <div class="form-check form-switch">
                                                    <input class="form-check-input" type="checkbox" id="flexSwitchCheckBank">
                                                    <label class="form-check-label" for="flexSwitchCheckBank">Bank</label>
                                                </div>
                                                
                                            </div>
                                            <div class="d-flex align-items-start  gap-2 ">
                                                <div class="form-check form-switch">
                                                    <input class="form-check-input" type="checkbox" id="flexSwitchCheckBelgravia">
                                                    <label class="form-check-label" for="flexSwitchCheckBelgravia">Belgravia</label>
                                                </div>
                                                
                                            </div>
                                            <div class="d-flex align-items-start  gap-2 ">
                                                <div class="form-check form-switch">
                                                    <input class="form-check-input" type="checkbox" id="flexSwitchCheckBlackfriars">
                                                    <label class="form-check-label" for="flexSwitchCheckBlackfriars">Blackfriars</label>
                                                </div>
                                                
                                            </div>
                                            <div class="d-flex align-items-start  gap-2 ">
                                                <div class="form-check form-switch">
                                                    <input class="form-check-input" type="checkbox" id="flexSwitchCheckBloomsbury">
                                                    <label class="form-check-label" for="flexSwitchCheckBloomsbury">Bloomsbury</label>
                                                </div>
                                                
                                            </div>
                                            <div class="d-flex align-items-start  gap-2 ">
                                                <div class="form-check form-switch">
                                                    <input class="form-check-input" type="checkbox" id="flexSwitchCheckChancerylane">
                                                    <label class="form-check-label" for="flexSwitchCheckChancerylane">Chancery Lane</label>
                                                </div>
                                                
                                            </div>
                                            <div class="d-flex align-items-start  gap-2 ">
                                                <div class="form-check form-switch">
                                                    <input class="form-check-input" type="checkbox" id="flexSwitchCheckCharingcross">
                                                    <label class="form-check-label" for="flexSwitchCheckCharingcross">Charing Cross</label>
                                                </div>
                                                
                                            </div>
                                            <div class="d-flex align-items-start  gap-2 ">
                                                <div class="form-check form-switch">
                                                    <input class="form-check-input" type="checkbox" id="flexSwitchCheckCoventgarden">
                                                    <label class="form-check-label" for="flexSwitchCheckCoventgarden">Covent Garden</label>
                                                </div>
                                                
                                            </div>
                                            <div class="d-flex align-items-start  gap-2 ">
                                                <div class="form-check form-switch">
                                                    <input class="form-check-input" type="checkbox" id="flexSwitchCheckEuston">
                                                    <label class="form-check-label" for="flexSwitchCheckEuston">Euston</label>
                                                </div>
                                                
                                            </div>
                                            <div class="d-flex align-items-start  gap-2 ">
                                                <div class="form-check form-switch">
                                                    <input class="form-check-input" type="checkbox" id="flexSwitchCheckFarringdon">
                                                    <label class="form-check-label" for="flexSwitchCheckFarringdon">Farringdon</label>
                                                </div>
                                                
                                            </div>
                                            <div class="d-flex align-items-start  gap-2 ">
                                                <div class="form-check form-switch">
                                                    <input class="form-check-input" type="checkbox" id="flexSwitchCheckFitzrovia">
                                                    <label class="form-check-label" for="flexSwitchCheckFitzrovia">Fitzrovia</label>
                                                </div>
                                                
                                            </div>
                                            <div class="d-flex align-items-start  gap-2 ">
                                                <div class="form-check form-switch">
                                                    <input class="form-check-input" type="checkbox" id="flexSwitchCheckFleetstreet">
                                                    <label class="form-check-label" for="flexSwitchCheckFleetstreet">Fleet Street</label>
                                                </div>
                                                
                                            </div>
                                            <div class="d-flex align-items-start  gap-2 ">
                                                <div class="form-check form-switch">
                                                    <input class="form-check-input" type="checkbox" id="flexSwitchCheckGreenpark">
                                                    <label class="form-check-label" for="flexSwitchCheckGreenpark">Green Park</label>
                                                </div>
                                                
                                            </div>
                                            <div class="d-flex align-items-start  gap-2 ">
                                                <div class="form-check form-switch">
                                                    <input class="form-check-input" type="checkbox" id="flexSwitchCheckHolborn">
                                                    <label class="form-check-label" for="flexSwitchCheckHolborn">Holborn</label>
                                                </div>
                                                
                                            </div>
                                            <div class="d-flex align-items-start  gap-2 ">
                                                <div class="form-check form-switch">
                                                    <input class="form-check-input" type="checkbox" id="flexSwitchCheckKnightsbridge">
                                                    <label class="form-check-label" for="flexSwitchCheckKnightsbridge">Knights Bridge</label>
                                                </div>
                                                
                                            </div>
                                            <div class="d-flex align-items-start  gap-2 ">
                                                <div class="form-check form-switch">
                                                    <input class="form-check-input" type="checkbox" id="flexSwitchCheckLambeth">
                                                    <label class="form-check-label" for="flexSwitchCheckLambeth">Lambeth</label>
                                                </div>
                                                
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-start ms-2  ">
                                            <p style="cursor: pointer;" class="text-primary" id="seeMore">+ More</p>
                                        </div>
                                    </div> --}}
                    {{-- <div class="row top-rated border-bottom ">
                                    <div class="d-flex align-items-center  gap-2">
                                        <i class="fa-solid fa-trophy"></i>
                                        <h5 class="mt-2">Top Rated</h5>
                                    </div>
                                    <div class="expand" id="expandDiv">
                                        <div class="d-flex align-items-start  gap-2 ">
                                            <div class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox" id="flexSwitchCheckCharming">
                                                <label class="form-check-label" for="flexSwitchCheckCharming">Charming</label>
                                            </div>
                                            
                                        </div>
                                        <div class="d-flex align-items-start  gap-2 ">
                                            <div class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox" id="flexSwitchCheckDogfriendly">
                                                <label class="form-check-label" for="flexSwitchCheckDogfriendly">Dog-friendly</label>
                                            </div>
                                            
                                        </div>
                                        <div class="d-flex align-items-start  gap-2 ">
                                            <div class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox" id="flexSwitchCheckFancy">
                                                <label class="form-check-label" for="flexSwitchCheckFancy">Fancy</label>
                                            </div>
                                            
                                        </div>
                                        <div class="d-flex align-items-start  gap-2 ">
                                            <div class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox" id="flexSwitchCheckGoodforbussinessmeals">
                                                <label class="form-check-label" for="flexSwitchCheckGoodforbussinessmeals">Good for bussiness meals</label>
                                            </div>
                                            
                                        </div>
                                        <div class="d-flex align-items-start  gap-2 ">
                                            <div class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox" id="flexSwitchCheckGoodforgroups">
                                                <label class="form-check-label" for="flexSwitchCheckGoodforgroups">Good for groups</label>
                                            </div>
                                            
                                        </div>
                                        <div class="d-flex align-items-start  gap-2 ">
                                            <div class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox" id="flexSwitchCheckGoodforspecialoccasions">
                                                <label class="form-check-label" for="flexSwitchCheckGoodforspecialoccasions">Good for special occasions</label>
                                            </div>
                                            
                                        </div>
                                        <div class="d-flex align-items-start  gap-2 ">
                                            <div class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox" id="flexSwitchCheckGreatforbrunch">
                                                <label class="form-check-label" for="flexSwitchCheckGreatforbrunch">Great for brunch</label>
                                            </div>
                                            
                                        </div>
                                        <div class="d-flex align-items-start  gap-2 ">
                                            <div class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox" id="flexSwitchCheckGreatforcraftbeer">
                                                <label class="form-check-label" for="flexSwitchCheckGreatforcraftbeer">Great for craft beer</label>
                                            </div>
                                            
                                        </div>
                                        <div class="d-flex align-items-start  gap-2 ">
                                            <div class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox" id="flexSwitchCheckGreatforfinewines">
                                                <label class="form-check-label" for="flexSwitchCheckGreatforfinewines">Great for fine wines</label>
                                            </div>
                                            
                                        </div>
                                        <div class="d-flex align-items-start  gap-2 ">
                                            <div class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox" id="flexSwitchCheckGreatforhappyhours">
                                                <label class="form-check-label" for="flexSwitchCheckGreatforhappyhours">Great for happy hours</label>
                                            </div>
                                            
                                        </div>
                                        <div class="d-flex align-items-start  gap-2 ">
                                            <div class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox" id="flexSwitchCheckGreatforlivemusic">
                                                <label class="form-check-label" for="flexSwitchCheckGreatforlivemusic">Great for live music</label>
                                            </div>
                                            
                                        </div>
                                        <div class="d-flex align-items-start  gap-2 ">
                                            <div class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox" id="flexSwitchCheckGreatforoutdoordinning">
                                                <label class="form-check-label" for="flexSwitchCheckGreatforoutdoordinning">Great for outdoor dinning</label>
                                            </div>
                                            
                                        </div>
                                        <div class="d-flex align-items-start  gap-2 ">
                                            <div class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox" id="flexSwitchCheckGreatforscenicview">
                                                <label class="form-check-label" for="flexSwitchCheckGreatforscenicview">Great for scenic view</label>
                                            </div>
                                            
                                        </div>
                                        <div class="d-flex align-items-start  gap-2 ">
                                            <div class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox" id="flexSwitchCheckHealthy">
                                                <label class="form-check-label" for="flexSwitchCheckHealthy">Healthy</label>
                                            </div>
                                            
                                        </div>
                                        <div class="d-flex align-items-start  gap-2 ">
                                            <div class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox" id="flexSwitchCheckHotspot">
                                                <label class="form-check-label" for="flexSwitchCheckHotspot">Hot spot</label>
                                            </div>
                                            
                                        </div>
                                        <div class="d-flex align-items-start  gap-2 ">
                                            <div class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox" id="flexSwitchCheckInnovative">
                                                <label class="form-check-label" for="flexSwitchCheckInnovative">Innovative</label>
                                            </div>
                                            
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-start ms-2  ">
                                        <p style="cursor: pointer;" class="text-primary" id="seeMore">+ More</p>
                                    </div>
                                </div> --}}
                </div>
            </form>
            <div class="col-lg-9 ">
                <div class="row d-flex justify-content-end gap-3">
                    {{-- @if(session('seating_option'))
                    @php
                    $seating_option = session('seating_option');
                    @endphp
                    @if($seating_option != null)
                    @foreach ($seating_option as $option)
                    @php
                    $restaurants = Restaurant::where('city',$location)->Where('id',$option->rest_id)->get();
                    @endphp

                    @foreach ($restaurants as $restaurant)
                    <div class="col-lg-11  rounded-1 border-1 p-4">
                        <form action="{{ route('dinesX.single.restaurant',$restaurant->id) }}" method="post">
                    @csrf
                    <input type="hidden" name="location" value="{{ $location }}">
                    <input type="hidden" name="date" value="{{ $date }}">
                    <input type="hidden" name="persons" value="{{ $persons }}">
                    <div class="row ">

                        <button type="submit" class="col-md-3 relative text-light border-0 no-bg p-0">
                            <img src="{{ asset('./uploads/restaurant_img/'.$restaurant->main_img) }}" width="130%" class="img-fluid rounded-1" alt="">

                        </button>
                        <div class="col-md-9">
                            <input type="submit" value="{{ $restaurant->name }}" class="fs-3 py-3 border-0 no-bg ">
                            <p>{{GoogleTranslate::trans($restaurant->city,app()->getLocale())}}</p>
                            <p>{{GoogleTranslate::trans($restaurant->b_address,app()->getLocale())}}</p>
                            @php
                            // $locatSearchTime = $locatSearchTime[$restaurant->id] ?? [];
                            $locatSearchBook = Booking::where('rest_id', $restaurant->id)->get();
                            $locatSearchTime = TimeSlot::where('rest_id', $restaurant->id)->get();

                            @endphp
                        </div>
                    </div>
                    </form>
                    <div class=" d-flex justify-content-between flex-wrap gap-4 mt-3 pt-3 border-top">
                        @foreach ($locatSearchTime as $time)
                        @php
                        $isAvailable = true;
                        @endphp
                        @foreach ($locatSearchBook as $booking)
                        @if ($booking->date == $date && $time->time_slot == $booking->time && $booking->paid == '1')
                        @php
                        $isAvailable = false;
                        @endphp
                        @endif
                        @endforeach
                        @if ($isAvailable)
                        <form action="{{ route('dinesX.table', $time->id) }}" method="post" class="col-2 d-flex justify-content-center">
                            @csrf
                            <input type="hidden" name="location" value="{{ $location }}">
                            <input type="hidden" name="date" value="{{ $date }}">
                            <input type="hidden" name="persons" value="{{ $persons }}">
                            <input type="submit" class="btn book-btn col-12 py-2 text-center btn-square border-1 btn-outline-secondary" value="{{ $time->time_slot }}">
                        </form>
                        @else
                        <input type="submit" class="btn book-btn col-2  py-2 text-center btn-square btn-danger" disabled value="{{ $time->time_slot }}">
                        @endif
                        @endforeach
                    </div>
                </div>
                @endforeach

                @endforeach
                @endif --}}
                @if(session('option') && session('optionRest'))
                @php
                $option = session('option');
                $optionRest = session('optionRest');
                $optionAvailable = false;
                @endphp
                @foreach ($optionRest as $restaurant)
                @if($restaurant->more_option_1 == $option->explore_more_name || $restaurant->more_option_2 == $option->explore_more_name || $restaurant->more_option_3 == $option->explore_more_name || $restaurant->more_option_4 == $option->explore_more_name || $restaurant->more_option_5 == $option->explore_more_name)
                @php
                $optionAvailable = true;
                @endphp
                <div class="col-lg-11 border-1 rounded-1 p-4">
                    <form action="{{ route('dinesX.single.restaurant',$restaurant->id) }}" method="post">
                        @csrf
                        <input type="hidden" name="location" value="{{ $location }}">
                        <input type="hidden" name="date" value="{{ $date }}">
                        <input type="hidden" name="persons" value="{{ $persons }}">
                        <div class="row">
                            <button type="submit" class="col-md-3 relative text-light border-0 no-bg p-0">
                                <img src="{{ asset('./uploads/restaurant_img/'.$restaurant->main_img) }}" width="130%" class="img-fluid rounded-1" alt="">
                            </button>
                            <div class="col-md-9 d-flex align-items-center justify-content-center no-bg">
                                <div class="col-6">
                                    <input type="submit" value="{{ $restaurant->name }}" class="fs-3 py-3 border-0 no-bg">
                                    <p>{{ $restaurant->city }}</p>
                                    <p>{{ $restaurant->b_address }}</p>
                                </div>
                                <div class="col-6 d-flex align-items-start justify-content-end">
                                    <input type="submit" class="btn btn-outline-danger" value="{{ __('msg.explore_rest') }}">
                                </div>

                            </div>
                        </div>
                    </form>

                </div>
                @endif
                @endforeach
                @if($optionAvailable == false)
                <h3 class="text-center"><i class="fa-solid fa-magnifying-glass fs-3"></i> {{ __('msg.not_found') }}</h3>
                @endif
                @elseif(session('cuisine') && session('cuisineRest'))
                @php
                $cuisine = session('cuisine');
                $cuisineRest = session('cuisineRest');
                $cuisineAvailable = false;
                @endphp
                @foreach ($cuisineRest as $restaurant)
                @if($restaurant->cuisine_option_1 == $cuisine->cuisine_name || $restaurant->cuisine_option_2 == $cuisine->cuisine_name || $restaurant->cuisine_option_3 == $cuisine->cuisine_name || $restaurant->cuisine_option_4 == $cuisine->cuisine_name || $restaurant->cuisine_option_5 == $cuisine->cuisine_name|| $restaurant->cuisine_option_6 == $cuisine->cuisine_name|| $restaurant->cuisine_option_7 == $cuisine->cuisine_name|| $restaurant->cuisine_option_8 == $cuisine->cuisine_name|| $restaurant->cuisine_option_9 == $cuisine->cuisine_name|| $restaurant->cuisine_option_10 == $cuisine->cuisine_name|| $restaurant->cuisine_option_11 == $cuisine->cuisine_name|| $restaurant->cuisine_option_12 == $cuisine->cuisine_name|| $restaurant->cuisine_option_13 == $cuisine->cuisine_name|| $restaurant->cuisine_option_14 == $cuisine->cuisine_name)
                @php
                $cuisineAvailable = true;
                @endphp
                <div class="col-lg-11 border-1 rounded-1 p-4">
                    <form action="{{ route('dinesX.single.restaurant',$restaurant->id) }}" method="post">
                        @csrf
                        <input type="hidden" name="location" value="{{ $location }}">
                        <input type="hidden" name="date" value="{{ $date }}">
                        <input type="hidden" name="persons" value="{{ $persons }}">
                        <div class="row">
                            <button type="submit" class="col-md-3 relative text-light border-0 no-bg p-0">
                                <img src="{{ asset('./uploads/restaurant_img/'.$restaurant->main_img) }}" width="130%" class="img-fluid rounded-1" alt="">
                            </button>
                            <div class="col-md-9 d-flex align-items-center justify-content-center no-bg">
                                <div class="col-6">
                                    <input type="submit" value="{{ $restaurant->name }}" class="fs-3 py-3 border-0 no-bg">
                                    <p>{{ $restaurant->city }}</p>
                                    <p>{{ $restaurant->b_address }}</p>
                                </div>
                                <div class="col-6 d-flex align-items-start justify-content-end">
                                    <input type="submit" class="btn btn-outline-danger" value="{{ __('msg.explore_rest') }}">
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                @endif
                @endforeach
                @if($cuisineAvailable == false)
                <h3 class="text-center"><i class="fa-solid fa-magnifying-glass fs-3"></i> {{ __('msg.not_found') }}</h3>
                @endif
                @elseif(session('region'))
                @php
                $region = session('region');
                $regionAvailable = false;
                @endphp
                @foreach ($region as $reg)
                @php
                $restaurants = Restaurant::where('city',$location)->Where('region',$reg)->get();
                @endphp
                @if($restaurants->isNotEmpty())
                @php
                $regionAvailable = true;
                @endphp
                @foreach ($restaurants as $restaurant)
                <div class="col-lg-11 border-1 rounded-1 p-4">
                    <form action="{{ route('dinesX.single.restaurant',$restaurant->id) }}" method="post">
                        @csrf
                        <input type="hidden" name="location" value="{{ $location }}">
                        <input type="hidden" name="date" value="{{ $date }}">
                        <input type="hidden" name="persons" value="{{ $persons }}">
                        <div class="row">
                            <button type="submit" class="col-md-3 relative text-light border-0 no-bg p-0">
                                <img src="{{ asset('./uploads/restaurant_img/'.$restaurant->main_img) }}" width="130%" class="img-fluid rounded-1" alt="">
                            </button>
                            <div class="col-md-9 d-flex align-items-center justify-content-center no-bg">
                                <div class="col-6">
                                    <input type="submit" value="{{ $restaurant->name }}" class="fs-3 py-3 border-0 no-bg">
                                    <p>{{ $restaurant->city }}</p>
                                    <p>{{ $restaurant->b_address }}</p>
                                </div>
                                <div class="col-6 d-flex align-items-start justify-content-end">
                                    <input type="submit" class="btn btn-outline-danger" value="{{ __('msg.explore_rest') }}">
                                </div>
                                @php
                                $locatSearchBook = Booking::where('rest_id', $restaurant->id)->get();
                                $locatSearchTime = TimeSlot::where('rest_id', $restaurant->id)->get();
                                $tables = Table::where('rest_id', $restaurant->id)->get();
                                @endphp
                            </div>
                        </div>
                    </form>
                    {{-- <div class=" d-flex justify-content-between flex-wrap gap-4 mt-3 pt-3 border-top">
                        @foreach ($locatSearchTime as $time)
                        @php
                        $totalTables = count($tables); // Total number of tables
                        $bookedTablesCount = Booking::where('rest_id', $restaurant->id)
                        ->where('date', $date)
                        ->where('time', $time->time_slot)
                        ->where('paid', '1') // Only count paid bookings
                        ->count();

                        $isAvailable = $bookedTablesCount < $totalTables; @endphp @if ($isAvailable) <form action="{{ route('dinesX.table', $time->id) }}" method="post" class="col-2 d-flex justify-content-center">
                            @csrf
                            <input type="hidden" name="location" value="{{ $location }}">
                            <input type="hidden" name="date" value="{{ $date }}">
                            <input type="hidden" name="persons" value="{{ $persons }}">
                            <input type="submit" class="btn book-btn col-12 py-2 text-center btn-square border-1 btn-outline-secondary" value="{{ $time->time_slot }}">
                            </form>
                            @else
                            <input type="submit" class="btn book-btn col-2 py-2 text-center btn-square btn-danger" disabled value="{{ $time->time_slot }}">
                            @endif
                            @endforeach
                    </div> --}}
                </div>
                @endforeach
                @endif
                @endforeach
                @if(!$regionAvailable)
                <h3 class="text-center"><i class="fa-solid fa-magnifying-glass fs-3"></i> {{ __('msg.not_found') }}</h3>
                @endif
                @else
                @foreach ($locatSearchRest as $restaurant)
                <div class="col-lg-11 border-1 rounded-1 p-4">
                    <form action="{{ route('dinesX.single.restaurant',$restaurant->id) }}" method="post">
                        @csrf
                        <input type="hidden" name="location" value="{{ $location }}">
                        <input type="hidden" name="date" value="{{ $date }}">
                        <input type="hidden" name="persons" value="{{ $persons }}">
                        <div class="row">
                            <button type="submit" class="col-md-3 relative text-light border-0 no-bg p-0">
                                <img src="{{ asset('./uploads/restaurant_img/'.$restaurant->main_img) }}" width="130%" class="img-fluid rounded-1" alt="">
                            </button>
                            <div class="col-md-9 d-flex align-items-center justify-content-center no-bg">
                                <div class="col-6">
                                    <input type="submit" value="{{ $restaurant->name }}" class="fs-3 py-3 border-0 no-bg">
                                    <p>{{ $restaurant->city}}</p>
                                    <p>{{ $restaurant->b_address}}</p>
                                </div>
                                <div class="col-6 d-flex align-items-start justify-content-end">
                                    <input type="submit" class="btn btn-outline-danger" value="{{ __('msg.explore_rest') }}">
                                </div>
                            </div>
                        </div>
                    </form>
                    <div class="d-flex justify-content-between flex-wrap gap-4 mt-3 pt-3 border-top">
                        @php
                        $locatSearchTime = TimeSlot::where('rest_id', $restaurant->id)->get();
                        $tables = Table::where('rest_id', $restaurant->id)->get();
                        $timezone = 'Asia/Karachi';

                        $selectedDate = Carbon::parse($date, $timezone);
                        $isToday = $selectedDate->toDateString() === Carbon::now($timezone)->toDateString();

                        $now = Carbon::now($timezone);
                        $now24 = $now->format('H:i');
                        @endphp

                        @foreach ($locatSearchTime as $time)
                        @php
                        // Convert DB time to full datetime on selected date
                        $slotTime = Carbon::createFromFormat('h:i A', $time->time_slot, $timezone)
                        ->setDate($selectedDate->year, $selectedDate->month, $selectedDate->day);

                        $slotTime24 = $slotTime->format('H:i');

                        // Skip past times if today
                        if ($isToday && $slotTime24 <= $now24) { continue; } $totalTables=$tables->count();
                            $bookedTablesCount = Booking::where('rest_id', $restaurant->id)
                            ->where('date', $date)
                            ->where('time', $time->time_slot)
                            ->where('paid', '1')
                            ->count();

                            $isAvailable = $bookedTablesCount < $totalTables; @endphp @if ($isAvailable) <form action="{{ route('dinesX.table', $time->id) }}" method="post" class="col-md-2 col-3 d-flex justify-content-center">
                                @csrf
                                <input type="hidden" name="location" value="{{ $location }}">
                                <input type="hidden" name="date" value="{{ $date }}">
                                <input type="hidden" name="persons" value="{{ $persons }}">
                                <input type="submit" class="btn book-btn col-12 py-2 text-center btn-square border-1 btn-outline-secondary" value="{{ $time->time_slot }}">
                                </form>
                                @else
                                <div class="col-md-2 col-3 d-flex justify-content-center">
                                    <input type="button" class="btn book-btn col-12 py-2 text-center btn-square btn-danger" disabled value="{{ $time->time_slot }}">
                                </div>
                                @endif
                                @endforeach
                    </div>

                    {{-- <div class="d-flex justify-content-between flex-wrap gap-4 mt-3 pt-3 border-top">
                @php
                $locatSearchBook = Booking::where('rest_id', $restaurant->id)->get();
                $locatSearchTime = TimeSlot::where('rest_id', $restaurant->id)->get();
                $tables = Table::where('rest_id', $restaurant->id)->get();
                @endphp
                @foreach ($locatSearchTime as $time)
                @php
                $totalTables = count($tables); // Total number of tables
                $bookedTablesCount = Booking::where('rest_id', $restaurant->id)
                ->where('date', $date)
                ->where('time', $time->time_slot)
                ->where('paid', '1') // Only count paid bookings
                ->count();

                $isAvailable = $bookedTablesCount < $totalTables; @endphp @if ($isAvailable) <form action="{{ route('dinesX.table', $time->id) }}" method="post" class="col-md-2 col-3 d-flex justify-content-center">
                    @csrf
                    <input type="hidden" name="location" value="{{ $location }}">
                    <input type="hidden" name="date" value="{{ $date }}">
                    <input type="hidden" name="persons" value="{{ $persons }}">
                    <input type="submit" class="btn book-btn col-12 py-2 text-center btn-square border-1 btn-outline-secondary" value="{{ $time->time_slot }}">
                    </form>
                    @else
                    <input type="submit" class="btn book-btn col-md-2 col-3 py-2 text-center btn-square btn-danger" disabled value="{{ $time->time_slot }}">
                    @endif
                    @endforeach
                </div> --}}
            </div>
            @endforeach

            @if($locatSearchRest == null || $locatSearchRest->isEmpty())
            <h3 class="text-center"><i class="fa-solid fa-magnifying-glass fs-3"></i> {{ __('msg.not_found') }}</h3>
            @endif
            @endif
            {{-- <pre>{{var_dump($locatSearchRest)}}</pre> --}}
        </div>
</div>
</div>
</div>
@endif

</div>
</section>
<!-- <section class="relative lines-deco">
            </section> -->
</div>
<script>
    let expandDivs = document.querySelectorAll('#expandDiv');
    let seeMoreButtons = document.querySelectorAll('#seeMore');

    seeMoreButtons.forEach((s, index) => {
        s.addEventListener('click', (e) => {
            let expandDiv = expandDivs[index];

            if (expandDiv.classList.contains('expand')) {
                expandDiv.classList.remove('expand');
                e.target.textContent = '- Less';
            } else {
                expandDiv.classList.add('expand');
                e.target.textContent = '+ More';
            }
        });
    });

    document.addEventListener('DOMContentLoaded', () => {
        let options = document.querySelectorAll('input[name="seating[]"]');
        let regions = document.querySelectorAll('input[name="region[]"]');
        // console.log(regions);

        options.forEach(e => {
            e.addEventListener('change', () => {
                document.getElementById('searchForm').submit();
            })
        });
        regions.forEach(e => {
            e.addEventListener('change', () => {
                document.getElementById('searchForm').submit();

            })
        });
    });

    flatpickr("#searchDate", {
        dateFormat: "d M"
        , onChange: updateHiddenDate
        , onReady: updateHiddenDate
    });

    function updateHiddenDate(selectedDates) {
        if (selectedDates.length > 0) {
            const date = selectedDates[0];
            const yyyy = date.getFullYear();
            const mm = String(date.getMonth() + 1).padStart(2, '0');
            const dd = String(date.getDate()).padStart(2, '0');
            hiddenInput.value = `${yyyy}-${mm}-${dd}`;
        }
    }

</script>

@endsection
