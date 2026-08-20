<footer class="text-dark" style="background-color: rgb(226, 226, 226)">
    <div class="container">
        <div class="row  align-items-center">
            <div class="col-md-12">
                <div class=" d-lg-flex align-items-center justify-content-around gap-5 text-center">
                    <div class="col-lg-3 col-12">
                        <a href="{{route('dinesX.index')}}"><img src="{{ asset('/backend/assets/images/icons/dinesx-logo.jpg') }}" width="150" class="mb-3" alt="" srcset=""></a>
                        <hr class="my-0">
                        <div>
                            <p>@if($address != null)
                                {{$address->city}}<br>
                                {{$address->address}}
                                @endif
                            </p>
                        </div>
                        <hr class="my-0">
                        <div class="social-icons mb-sm-30 mt-4 ">
                            @foreach($sociallinks as $link)

                            <a href="{{$link->url}}" target="_blank" class="text-dark"><i class="fa-brands {{$link->name}}"></i></a>
                            @endforeach
                        </div>
                        <hr class="my-0">
                        <p class="mb-sm-30 mt-4">{{ __('footer.stripe') }}</p>
                    </div>
                    <div class="d-flex flex-column gap-4">
                        <div class="d-flex flex-column align-items-start justify-content-start">
                            <h3 class="fs-20">{{ __('footer.use_links') }}</h3>
                            <div class="d-flex flex-wrap gap-3">
                                <a class="all-links text-dark" href="{{ route('restaurant.signup.form') }}">{{ __('footer.for_rest') }}</a>
                                |
                                <a class="all-links text-dark" href="{{ route('dinesX.index') }}">{{ __('footer.home') }}</a>
                                |
                                <a class="all-links text-dark" href="{{ route('login') }}">{{ __('footer.sign_in') }}</a>
                                |
                                <a class="all-links text-dark" href="{{ route('restaurant.solution') }}">{{ __('footer.solution') }}</a>
                                |
                                <a class="all-links text-dark" href="{{ route('blog') }}">{{ __('footer.blog') }}</a>
                            </div>
                        </div>
                        <hr class="my-0">
                        <div class="d-flex flex-wrap gap-4">
                            <h3 class="fs-20">{{ __('footer.contact') }} :</h3>
                            <p>@if($contact != null)
                                {{$contact->contact}} | {{$contact->email}}</p>
                            @endif
                        </div>
                        <hr class="my-0">
                        <p class="text-wrap">{{ __('footer.footer_tagline') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="subfooter">
        <div class="container">
            <div class="row">
                <div class="col-md-12 text-center">Copyright &copy; 2025 - DinesX</div>
            </div>
        </div>
    </div>
</footer>
