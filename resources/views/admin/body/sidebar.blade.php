<div class="sidebar-wrapper" data-simplebar="true">
    <div class="sidebar-header">
        <div>
            <img src="{{ asset('uploads/admin_images/'.$profile->photo) }}" class="logo-icon" alt="logo icon">
        </div>
        <div>
            <h4 class="logo-text">{{ $profile->name }}</h4>
        </div>
        <div class="toggle-icon ms-auto"><i class='bx bx-arrow-back'></i>
        </div>
    </div>
    <!--navigation-->
    <ul class="metismenu" id="menu">
        <li>
            <a href="{{ route('admin.dashboard') }}">
                <div class="parent-icon"><i class='bx bx-home-alt'></i>
                </div>
                <div class="menu-title">Dashboard</div>
            </a>
            {{-- <ul>
                <li> <a href="index.html"><i class='bx bx-radio-circle'></i>Default</a>
                </li>
                <li> <a href="index2.html"><i class='bx bx-radio-circle'></i>Alternate</a>
                </li>
                <li> <a href="index3.html"><i class='bx bx-radio-circle'></i>Graphical</a>
                </li>
            </ul> --}}
        </li>
        <li>
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon"><i class="bx bx-category"></i>
                </div>
                <div class="menu-title">Restaurants</div>
            </a>
            <ul>
                <li> <a href="{{ route('admin.restaurants.create') }}"><i class='bx bx-radio-circle'></i>Add Resturent</a>
                </li>
                <li> <a href="{{ route('admin.restaurants.index') }}"><i class='bx bx-radio-circle'></i>View Resturents</a>
                </li>

            </ul>
        </li>
        <li>
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon"><i class="bx bx-category"></i>
                </div>
                <div class="menu-title">Customers</div>
            </a>
            <ul>
                <li> <a href="{{ route('admin.customers.index') }}"><i class='bx bx-radio-circle'></i>View Customers</a>
                </li>
            </ul>
        </li>
        {{-- <li>
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon"><i class="bx bx-category"></i>
                </div>
                <div class="menu-title">Main Web Image</div>
            </a>
            <ul>
                @if($main_img == null)
                <li> <a href="{{ route('admin.main.image.create') }}"><i class='bx bx-radio-circle'></i>Add Image</a>
                </li>
                @else
                <li> <a href="{{ route('admin.main.image.index') }}"><i class='bx bx-radio-circle'></i>View Image</a>
                </li>
                @endif

            </ul>
        </li> --}}
        {{-- <li>
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon"><i class="bx bx-category"></i>
                </div>
                <div class="menu-title">Tables</div>
            </a>
            <ul>
                <li> <a href="{{ route('admin.table.create') }}"><i class='bx bx-radio-circle'></i>Add Table</a>
        </li>
        <li> <a href="{{ route('admin.table.index') }}"><i class='bx bx-radio-circle'></i>View Table</a>
        </li>

    </ul>
    </li> --}}
    <li>
        <a href="javascript:;" class="has-arrow">
            <div class="parent-icon"><i class="bx bx-category"></i>
            </div>
            <div class="menu-title">Cuisine</div>
        </a>
        <ul>
            <li> <a href="{{ route('admin.cuisine.create') }}"><i class='bx bx-radio-circle'></i>Add Cuisine</a>
            </li>
            <li> <a href="{{ route('admin.cuisine.index') }}"><i class='bx bx-radio-circle'></i>View Cuisine</a>
            </li>

        </ul>
    </li>
    <li>
        <a href="javascript:;" class="has-arrow">
            <div class="parent-icon"><i class="bx bx-category"></i>
            </div>
            <div class="menu-title">Explore More Cards</div>
        </a>
        <ul>
            <li> <a href="{{ route('admin.explore.create') }}"><i class='bx bx-radio-circle'></i>Add Card</a>
            </li>
            <li> <a href="{{ route('admin.explore.index') }}"><i class='bx bx-radio-circle'></i>View Cards</a>
            </li>

        </ul>
    </li>
    <li>
        <a href="javascript:;" class="has-arrow">
            <div class="parent-icon"><i class="bx bx-category"></i>
            </div>
            <div class="menu-title">Virtual Video</div>
        </a>
        <ul>
            <li> <a href="{{ route('admin.virtualvideo.create') }}"><i class='bx bx-radio-circle'></i>Add Virtual Video</a>
            </li>
            <li> <a href="{{ route('admin.virtual.video.index') }}"><i class='bx bx-radio-circle'></i>View Virtual Video</a>
            </li>

        </ul>
    </li>
    <li>
        <a href="javascript:;" class="has-arrow">
            <div class="parent-icon"><i class="bx bx-category"></i>
            </div>
            <div class="menu-title">Sponsored Restaurants</div>
        </a>
        <ul>
            <li> <a href="{{ route('admin.sponsor.restaurants') }}"><i class='bx bx-radio-circle'></i>View Restaurants</a>
            </li>

        </ul>
    </li>
    {{-- <li>
        <a href="javascript:;" class="has-arrow">
            <div class="parent-icon"><i class="bx bx-category"></i>
            </div>
            <div class="menu-title">Explore City Widgets</div>
        </a>
        <ul>
            <li> <a href="{{ route('admin.explore.city.create') }}"><i class='bx bx-radio-circle'></i>Add City Widget</a>
    </li>
    <li> <a href="{{ route('admin.explore.city.index') }}"><i class='bx bx-radio-circle'></i>View City Widgets</a>
    </li>

    </ul>
    </li> --}}
    <li>
        <a href="javascript:;" class="has-arrow">
            <div class="parent-icon"><i class="bx bx-category"></i>
            </div>
            <div class="menu-title">Frontend</div>
        </a>
        <ul>
            <li>
                <a href="{{ route('admin.sociallinks.index') }}">
                    <i class='bx bx-radio-circle'></i> View Social links
                </a>
            </li>
            <li>
                <a href="{{ route('admin.address.index') }}">
                    <i class='bx bx-radio-circle'></i> View Address
                </a>
            </li>
            <li>
                <a href="{{ route('admin.contact.index') }}">
                    <i class='bx bx-radio-circle'></i> View Contact
                </a>
            </li>
            <li>
                <a href="{{ route('admin.top.banner.index') }}">
                    <i class='bx bx-radio-circle'></i> Top Banner
                </a>
            </li>
            <li>
                <a href="{{ route('admin.bottom.banner.index') }}">
                    <i class='bx bx-radio-circle'></i> Bottom Banner
                </a>
            </li>
        </ul>
    </li>

    {{-- <li>
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon"><i class='bx bx-cart'></i>
                </div>
                <div class="menu-title">Customers</div>
            </a>
            <ul>
                <li> <a href="{{ route('admin.customers.create') }}"><i class='bx bx-radio-circle'></i>Add Customer</a>
    </li>
    <li> <a href="{{ route('admin.customers.index') }}"><i class='bx bx-radio-circle'></i>View Customers</a>
    </li>

    </ul>
    </li> --}}







    </ul>
    <!--end navigation-->
</div>
