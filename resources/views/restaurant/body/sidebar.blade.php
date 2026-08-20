@php
use App\Models\Restaurant;
$rest_id = Restaurant::where('rest_role_id',$rest_role_id)->first();
use App\Models\RestaurantDesc;
$desc_count = RestaurantDesc::where('role_id', $rest_role_id)->get();
use App\Models\Catalog_image;
$cat_count = Catalog_image::where('role_id', $rest_role_id)->get();
@endphp
<div class="sidebar-wrapper" data-simplebar="true">
    <div class="sidebar-header">
        <div>
            <img src="{{ !empty($profile->photo) ? url('/uploads/restaurant_img/' . $profile->photo) : url('/uploads/no_profile.jpg') }}" class="logo-icon" alt="logo icon">
        </div>
        <div>
            <h4 class="logo-text">{{ $rest_id != null ? $rest_id->name : ''}}</h4>
        </div>
        <div class="toggle-icon ms-auto"><i class='bx bx-arrow-back'></i>
        </div>
    </div>
    <!--navigation-->
    <ul class="metismenu" id="menu">
        <li>
            <a href="{{ route('restaurant.dashboard.index') }}">
                <div class="parent-icon"><i class='bx bx-home-alt'></i>
                </div>
                <div class="menu-title">Dashboard</div>
            </a>

        </li>
        @if($rest_data == null || $rest_data->approval != '2')
        <li>
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon"><i class='bx bx-cart'></i>
                </div>
                <div class="menu-title">Your Details</div>
            </a>
            <ul>
                @if ($rest_id== null)
                <li> <a href="{{ route('restaurants.create') }}"><i class='bx bx-radio-circle'></i>Add
                        Details</a>
                </li>
                @elseif ($rest_id->rest_role_id == $rest_role_id)
                <li> <a href="{{ route('restaurants.index') }}"><i class='bx bx-radio-circle'></i>View
                        Details</a>
                </li>
                @endif
            </ul>
        </li>
        @if($rest_data && $rest_data->approval != '0')
        <li>
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon"><i class='bx bx-cart'></i>
                </div>
                <div class="menu-title">Description</div>
            </a>
            <ul>
                @if($desc_count->count() == 1)
                <li> <a href="{{ route('restaurant.description.index') }}"><i class='bx bx-radio-circle'></i>View Description</a>
                </li>
                @else
                <li> <a href="{{ route('restaurant.description.create') }}"><i class='bx bx-radio-circle'></i>Add Description</a>
                </li>
                @endif
            </ul>
        </li>
        <li>
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon"><i class='bx bx-cart'></i>
                </div>
                <div class="menu-title">Catalog Images</div>
            </a>
            <ul>
                @if($cat_count->count() >= 5)
                <li> <a href="{{ route('catalog.image.index') }}"><i class='bx bx-radio-circle'></i>View Catalog Images</a>
                </li>
                @else
                <li> <a href="{{ route('catalog.image.create') }}"><i class='bx bx-radio-circle'></i>Add Catalog Images</a>
                </li>
                <li> <a href="{{ route('catalog.image.index') }}"><i class='bx bx-radio-circle'></i>View Catalog Images</a>
                </li>
                @endif
            </ul>
        </li>
        <li>
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon"><i class='bx bx-cart'></i>
                </div>
                <div class="menu-title">Timing</div>
            </a>
            <ul>
                <li> <a href="{{ route('time.create') }}"><i class='bx bx-radio-circle'></i>Add Timing</a>
                </li>
                <li> <a href="{{ route('time.index') }}"><i class='bx bx-radio-circle'></i>View Timings</a>
                </li>
            </ul>
        </li>
        {{-- <li>
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon"><i class='bx bx-cart'></i>
                </div>
                <div class="menu-title">Seating Option</div>
            </a>
            <ul>
                <li> <a href="{{ route('seating.create') }}"><i class='bx bx-radio-circle'></i>Add Seating Option</a>
        </li>
        <li> <a href="{{ route('seating.index') }}"><i class='bx bx-radio-circle'></i>View Seating Options</a>
        </li>
    </ul>
    </li> --}}
    <li>
        <a href="javascript:;" class="has-arrow">
            <div class="parent-icon"><i class='bx bx-cart'></i>
            </div>
            <div class="menu-title">Virtual Tour Video</div>
        </a>
        <ul>
            <li> <a href="{{ route('virtualvideo.create') }}"><i class='bx bx-radio-circle'></i>Add video</a>
            </li>
            <li> <a href="{{ route('virtual.video.index') }}"><i class='bx bx-radio-circle'></i>View video</a>
            </li>
        </ul>
    </li>
    <li>
        <a href="javascript:;" class="has-arrow">
            <div class="parent-icon"><i class='bx bx-cart'></i>
            </div>
            <div class="menu-title">Table</div>
        </a>
        <ul>
            <li> <a href="{{ route('table.index') }}"><i class='bx bx-radio-circle'></i>view Tables</a>
            </li>

        </ul>
    </li>
    <li>
        <a href="javascript:;" class="has-arrow">
            <div class="parent-icon"><i class='bx bx-cart'></i>
            </div>
            <div class="menu-title">Menu</div>
        </a>
        <ul>
            <li> <a href="{{ route('menu.index') }}"><i class='bx bx-radio-circle'></i>view Menu</a>
            </li>

        </ul>
    </li>
    <li>
        <a href="javascript:;" class="has-arrow">
            <div class="parent-icon"><i class='bx bx-cart'></i>
            </div>
            <div class="menu-title">Popular Dishes</div>
        </a>
        <ul>
            <li> <a href="{{ route('dish.index') }}"><i class='bx bx-radio-circle'></i>view Dishes</a>
            </li>

        </ul>
    </li>
    {{-- <li>
        <a href="javascript:;" class="has-arrow">
            <div class="parent-icon"><i class='bx bx-cart'></i>
            </div>
            <div class="menu-title">Cuisines</div>
        </a>
        <ul>
            <li> <a href="{{ route('cuisine.index') }}"><i class='bx bx-radio-circle'></i>view Cuisines</a>
    </li>

    </ul>
    </li> --}}
    @endif
    @endif

    {{-- <li>
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon"><i class='bx bx-cart'></i>
                </div>
                <div class="menu-title">Chair</div>
            </a>
            <ul>
                <li> <a href="{{ route('chair.create') }}"><i class='bx bx-radio-circle'></i>Add Chair</a>
    </li>
    <li> <a href="{{ route('chair.index') }}"><i class='bx bx-radio-circle'></i>View Chairs</a>
    </li>

    </ul>
    </li> --}}
    {{-- <li>
        <a href="javascript:;" class="has-arrow">
            <div class="parent-icon"><i class='bx bx-cart'></i>
            </div>
            <div class="menu-title">Customers</div>
        </a>
        <ul>
            <li> <a href="{{ route('restaurant.customers.create') }}"><i class='bx bx-radio-circle'></i>Add
    Customer</a>
    </li>
    <li> <a href="{{ route('restaurant.customers.index') }}"><i class='bx bx-radio-circle'></i>View
            Customers</a>
    </li>

    </ul>
    </li> --}}







    </ul>
    <!--end navigation-->
</div>
