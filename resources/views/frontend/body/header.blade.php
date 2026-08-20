<header class="fixed bg-white">
    <div id="topbar">
        <div class="container-fluid padding">
            <div class="row top-bar-links">
                <div class="col-lg-12">
                    <div class="gap-4 d-flex  justify-content-end">
                        <a class="all-links text-dark" href="{{ route('restaurant.signup.form') }}">{{ __('header.business') }}</a>
                        <select id="languages" data-url-en="{{ LaravelLocalization::getLocalizedURL('en', null, [], true) }}" data-url-nl="{{ LaravelLocalization::getLocalizedURL('nl', null, [], true) }}">
                            <option value="">{{ __('header.language') }}</option>
                            <option value="en">English</option>
                            <option value="nl">Dutch</option>
                        </select>
                    </div>

                </div>
            </div>
            <div class="row  border-bottom d-flex justify-content-between">
                <div class="col-12  mobile-opt align-items-center justify-content-between">
                    <img src="{{ asset('/backend/assets/images/icons/dinesx-logo.jpg') }}" width="90" alt="" srcset="">
                    <span class="d-flex align-items-center justify-content-between gap-3">
                        <i class="fa-solid fa-magnifying-glass text-secondary fs-4"></i>
                        <button class="no-bg border-0 " type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight" aria-controls="offcanvasRight"><i class="fa-solid fa-bars text-secondary fs-4"></i></button>
                    </span>
                </div>

                <div class="col-2 lg-header gap-3 py-0 justify-content-between align-items-center ">
                    <a href="{{route('dinesX.index')}}"><img src="{{ asset('/backend/assets/images/icons/dinesx-logo.jpg') }}" width="90" alt="" srcset=""></a>
                    <form action="{{ route('dinesX.search') }}" id="header_location" method="POST">
                        @csrf
                        <input type="hidden" value="1" name="persons">
                        <select name="location" id="location_opt" class="no-bg border-0 p-0">
                            <option value="{{null}}">Location</option>
                            <option value="London">London</option>
                            <option value="Edinburgh">Edinburgh</option>
                            <option value="Birmingham">Birmingham</option>
                            <option value="Bradford">Bradford</option>
                            <option value="Kent">Kent</option>
                            <option value="Manchester">Manchester</option>
                        </select>
                    </form>

                </div>
                <div class="col-2  lg-header align-items-center gap-3  justify-content-end py-3 ">
                    @if(Auth::check())
                    @if(Auth::user()->role == 'user')
                    <a href="{{ route('user.dashboard.index') }}" class="px-3 py-1 text-white rounded-3 justify-content-center align-items-center bg-secondary">{{ __('header.dashboard') }}</a>
                    @endif
                    @if(Auth::user()->role == 'restaurant')
                    <a href="{{ route('restaurant.dashboard.index') }}" class="px-3 py-1 text-white rounded-3 justify-content-center align-items-center bg-secondary">{{ __('header.dashboard') }}</a>
                    @endif
                    @if(Auth::user()->role == 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="px-3 py-1 text-white rounded-3 justify-content-center align-items-center bg-secondary">{{ __('header.dashboard') }}</a>
                    @endif
                    @else
                    <a href="{{ route('login') }}" class="px-3 py-1 text-white rounded-3 justify-content-center align-items-center bg-danger">{{ __('header.sign_in') }}</a>

                    <a href="{{ route('signup') }}" class="px-3 py-1 text-white rounded-3 justify-content-center align-items-center bg-success">{{ __('header.sign_up') }}</a>
                    @endif
                    <span class="d-inline-block text-secondary fs-4"><i class="fa-solid fa-user"></i></span>
                </div>
            </div>
            <div class="clearfix"></div>
        </div>
    </div>

    <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasRight" aria-labelledby="offcanvasRightLabel">
        <div class="offcanvas-header border-bottom">
            <h5 class="offcanvas-title" id="offcanvasRightLabel">DinesX</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">
            <div class="row">
                <a href="{{ route('login') }}" class="text-center px-3 py-1 text-white rounded-3 bg-secondary">{{ __('header.sign_in') }}</a>
                <div class="border-bottom mb-4">&nbsp;</div>
                <span class=" d-flex align-items-center rounded-3 border-1">
                    <i class="col-1 px-0 fa-solid fa-globe text-secondary fs-2"></i>
                    <select id="mobilelanguages" data-url-en="{{ LaravelLocalization::getLocalizedURL('en', null, [], true) }}" data-url-nl="{{ LaravelLocalization::getLocalizedURL('nl', null, [], true) }}">
                        <option value="">{{ __('header.language') }}</option>
                        <option value="en">English</option>
                        <option value="nl">Dutch</option>
                    </select>
                </span>
                <div class="border-bottom mb-4">&nbsp;</div>
                <div class=""><a class="text-dark" href="{{ route('restaurant.signup.form') }}">{{ __('header.business') }}</a></div>
                <div class="border-bottom mb-4">&nbsp;</div>
                <p>{{ __('header.manage_tagline') }}</p>
            </div>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('#location_opt').forEach(e => {
                e.addEventListener('change', () => {
                    document.querySelector('#header_location').submit()
                })
            });

            $('#languages').on('change', function() {
                var lang = $(this).val();
                var url = $(this).data('url-' + lang);
                if (url) {
                    window.location.href = url;
                }
            });
            $('#mobilelanguages').on('change', function() {
                var lang = $(this).val();
                var url = $(this).data('url-' + lang);
                if (url) {
                    window.location.href = url;
                }
            });

        })

    </script>

</header>
