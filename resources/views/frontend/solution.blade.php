@extends('frontend.body.head')
@section('title', 'DinesX | Solution')
@section('content')
<a href="#" id="back-to-top"></a>
<div id="de-loader"></div>
<div class=" no-top" id="content">
    <div id="top"></div>
    <section class="  pt-0">
    </section>
    <div class="container add-restaurant">
        <div class="gap-5 d-flex align-items-center fs-6 justify-content-center">
            <div><a href="" class="add-links">{{__('msg.solution')}}</a></div>
            <div><a href="" class="add-links">{{__('msg.pricing')}}</a></div>
            <div><a href="" class="add-links">{{__('msg.serve')}}</a></div>
        </div>
    </div>
    <div class="container-fluid text-white mt-4 relative z-index-1000" style="background-color: #DC3545">
        <div class="row  justify-content-center">
            <div class="col-lg-6">
                <div class="pt-5 pb-4 px-3">
                    <p class="fs-1 " style="font-weight: 600">{{__('solutions.online_dining')}}</p>
                    <p class="mt-3" style="text-align: justify">{{__('solutions.online_dining_p1')}}</p>
                    <p class="mt-3" style="text-align: justify">{{__('solutions.online_dining_p2')}}</p>
                </div>
            </div>
        </div>
    </div>
    <div class="container text-white rounded-5 border border-4 mt-4 relative z-index-1000">
        <div class="row text-dark justify-content-between">
            <div class="col-lg-6">
                <div class=" pt-5 px-3">
                    <p class="fs-2 text-secondary lh-sm">{{__('solutions.market_main')}}</p>
                    <p class="mt-3 ">{{__('solutions.market_main_p1')}}</p>
                    <p class="mt-3 ">{{__('solutions.market_main_p2')}}</p>
                </div>
            </div>
            <div class="col-lg-6 py-4">
                <img src="{{asset('frontend/images/innerpages/p3-solution.jpeg')}}" class="rounded-4" width="100%" alt="">
            </div>
        </div>
    </div>
    <div class="container text-white rounded-5 border border-4 mt-4 relative z-index-1000">
        <div class="row text-dark justify-content-between">
            <div class="col-lg-6 py-4 d-flex align-items-end">
                <img src="{{asset('frontend/images/innerpages/p2-solution.jpeg')}}" class="rounded-4" width="100%" alt="">
            </div>
            <div class="col-lg-6">
                <div class=" pt-5 px-3">
                    <p class="fs-2 text-secondary lh-sm">{{__('solutions.social_market')}}</p>
                    <p class="mt-3 ">{{__('solutions.social_market_p1')}}</p>
                    <p class="mt-3 ">{{__('solutions.social_market_p2')}}</p>
                </div>
            </div>
        </div>
    </div>
    <div class="container text-white rounded-5 border border-4 mt-4 relative z-index-1000">
        <div class="row text-dark justify-content-between">
            <div class="col-lg-6">
                <div class=" pt-4 px-3">
                    <p class="fs-2 text-secondary lh-sm">{{__('solutions.table_map')}}</p>
                    <p class="mt-3 ">{{__('solutions.table_map_p1')}}</p>
                    <p class="mt-3 ">{{__('solutions.table_map_p2')}}</p>
                    <p class="fs-3 text-secondary lh-sm">{{__('solutions.key_feature')}}</p>
                    <ul>
                        <li class="mt-2"><b>{{__('solutions.table_select')}} </b> {{__('solutions.table_select_p')}}</li>
                        <li class="mt-2"><b>{{__('solutions.dining_experience')}} </b>  {{__('solutions.dining_experience_p')}}</li>
                        <li class="mt-2"><b>{{__('solutions.seamless_booking')}} </b>  {{__('solutions.seamless_booking_p')}}</li>
                        <li class="mt-2"><b>{{__('solutions.trusted')}} </b>  {{__('solutions.trusted_p')}}</li>
                    </ul>

                </div>
            </div>
            <div class="col-lg-6 py-4 d-flex align-items-start">
                <img src="{{asset('frontend/images/innerpages/table-mapping.png')}}" class="rounded-4" width="100%" alt="">
            </div>
            <div class="col-lg-12">
                <div class=" pt-4 px-3">
                    <p class="fs-3 text-secondary lh-sm">{{__('solutions.avail')}}</p>
                    <p class="mt-2">{{__('solutions.avail_p')}} <a href="mailto:customersupport@dinesx.co.uk" target="_blank" class="mailto">customersupport@dinesx.co.uk</a></p>
                </div>
            </div>
        </div>
    </div>
    <div class="container text-white rounded-5 border border-4 mt-4 relative z-index-1000">
        <div class="row text-dark justify-content-between">
            <div class="col-lg-6 py-4 d-flex align-items-start">
                <img src="{{asset('frontend/images/innerpages/virtual-tour.png')}}" class="rounded-4" width="100%" alt="">
            </div>
            <div class="col-lg-6">
                <div class=" pt-4 px-3">
                    <p class="fs-2 text-secondary lh-sm">{{__('solutions.virtual_tour')}}</p>
                    <p class="mt-3 ">{{__('solutions.virtual_tour_p1')}}</p>
                    <p class="mt-3 ">{{__('solutions.virtual_tour_p2')}}</p>
                    <p class="fs-3 text-secondary lh-sm">{{__('solutions.key_feature')}}</p>
                    <ul>
                        <li class="mt-2"><b>{{__('solutions.360_experience')}} </b>  {{__('solutions.360_experience_p')}}</li>
                        <li class="mt-2"><b>{{__('solutions.ambiance')}} </b>  {{__('solutions.ambiance_p')}}</li>
                        <li class="mt-2"><b>{{__('solutions.build_trust')}} </b>  {{__('solutions.build_trust_p')}}</li>
                        <li class="mt-2"><b>{{__('solutions.integrate')}} </b>  {{__('solutions.integrate_p')}}</li>
                    </ul>

                </div>
            </div>
            <div class="col-lg-12">
                <div class=" pt-4 px-3">
                    <p class="fs-3 text-secondary lh-sm">{{__('solutions.started')}}</p>
                    <p class="mt-2">{{__('solutions.started_p')}} <a href="mailto:customersupport@dinesx.co.uk" target="_blank" class="mailto">customersupport@dinesx.co.uk</a></p>
                </div>
            </div>
        </div>
    </div>

    <!-- <section class="relative lines-deco">
            </section> -->
</div>
@endsection
