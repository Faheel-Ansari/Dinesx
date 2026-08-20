<div class="sidebar-wrapper" data-simplebar="true">
    <div class="sidebar-header">
        <div>
            <img src="{{ !empty($profileData->photo) ? url('/uploads/user_img/' . $profileData->photo) : url('/uploads/no_profile.jpg') }}" class="logo-icon" alt="logo icon">
        </div>
        <div>
            <h5 class="logo-text">{{ $profile->name }}</h5>
        </div>
        <div class="toggle-icon ms-auto"><i class='bx bx-arrow-back'></i>
        </div>
    </div>
    <!--navigation-->
    <ul class="metismenu" id="menu">
        <li>
            <a href="{{ route('user.dashboard.index') }}">
                <div class="parent-icon"><i class='bx bx-home-alt'></i>
                </div>
                <div class="menu-title">Dashboard</div>
            </a>

        </li>
        <li>
            <a href="{{ route('dinesX.index') }}">
                <div class="parent-icon"><i class='bx bx-home-alt'></i>
                </div>
                <div class="menu-title">Goto DinesX.com</div>
            </a>

        </li>
        {{-- <li>
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon"><i class='bx bx-cart'></i>
                </div>
                <div class="menu-title">History</div>
            </a>
            <ul>
                <li> <a href="javascript:;"><i class='bx bx-radio-circle'></i>View History</a>
                </li>
            </ul>
        </li> --}}







    </ul>
    <!--end navigation-->
</div>
