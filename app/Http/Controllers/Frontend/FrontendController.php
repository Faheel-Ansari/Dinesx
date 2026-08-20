<?php

namespace App\Http\Controllers\Frontend;

use App;
use Hash;
use Carbon\Carbon;
use App\Models\Blog;
use App\Models\User;
use App\Models\Chair;
use App\Models\Table;
use App\Models\Address;
use App\Models\Booking;
use App\Models\Contact;
use App\Models\Cuisine;
use App\Models\OutDoor;
use App\Models\RoofTop;
use App\Models\TimeSlot;
use App\Models\AdminVideo;
use App\Models\CityWidget;
use App\Models\LowerFloor;
use App\Models\Restaurant;
use App\Models\ExploreMore;
use App\Models\Sociallinks;
use App\Models\BlogMainPage;
use App\Models\VirtualVideo;
use Illuminate\Http\Request;
use App\Models\Catalog_image;
use App\Models\SeatingOption;
use App\Models\AdminTopBanner;
use App\Models\RestaurantDesc;
use App\Models\RestaurantMenu;
use App\Models\StructureImage;
use App\Models\RatingAndReview;
use App\Models\RestaurantDishes;
use App\Models\AdminBottomBanner;
use App\Models\RestaurantCuisines;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use function PHPUnit\Framework\isEmpty;

class FrontendController extends Controller
{
    public function index()
    {
        $cuisines = Cuisine::get();
        $sociallinks = Sociallinks::get();
        $address = Address::first();
        $contact = Contact::first();
        $explore_more = ExploreMore::get();
        $top_banner = AdminTopBanner::get();
        $bottom_banner = AdminBottomBanner::get();
        $spotRestaurants = Restaurant::with('ratings_and_reviews')
            ->select('restaurant.*', \DB::raw('AVG(ratings_and_reviews.rating) as avg_rating'))
            ->leftJoin('ratings_and_reviews', 'ratings_and_reviews.rest_id', '=', 'restaurant.id')
            ->groupBy('restaurant.id', 'restaurant.rest_role_id', 'restaurant.name', 'restaurant.city', 'restaurant.b_address', 'restaurant.contact', 'restaurant.url', 'restaurant.license_no', 'restaurant.approval', 'restaurant.max_seating', 'restaurant.main_img', 'restaurant.created_at', 'restaurant.updated_at', 'restaurant.status', 'restaurant.sponsor', 'restaurant.mapping', 'restaurant.region', 'restaurant.more_option_1', 'restaurant.more_option_2', 'restaurant.more_option_3', 'restaurant.more_option_4', 'restaurant.more_option_5', 'restaurant.cuisine_option_1', 'restaurant.cuisine_option_2', 'restaurant.cuisine_option_3', 'restaurant.cuisine_option_4', 'restaurant.cuisine_option_5', 'restaurant.cuisine_option_6', 'restaurant.cuisine_option_7', 'restaurant.cuisine_option_8', 'restaurant.cuisine_option_9', 'restaurant.cuisine_option_10', 'restaurant.cuisine_option_11', 'restaurant.cuisine_option_12', 'restaurant.cuisine_option_13', 'restaurant.cuisine_option_14')
            ->orderByDesc('avg_rating')
            ->where('status', '1')
            ->get();
        // return $banner_rest;
        $featureRestaurants = Restaurant::where('status', '1')->where('sponsor', '1')->get();
        $budgetRestaurants = Restaurant::where('status', '1')->get();

        return view('frontend.index', compact('cuisines', 'top_banner', 'bottom_banner', 'spotRestaurants', 'sociallinks', 'address', 'contact', 'featureRestaurants', 'budgetRestaurants', 'explore_more'));
    }
    public function langChange(Request $request)
    {
        App::setLocale($request->lang);
        session()->put('locale', $request->lang);

        if ($request->ajax()) {
            return response()->json(['status' => 'success']);
        }
    }
    public function search(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->back()->with('status', 'loginandsingup');
        }

        if (Auth::user()->role !== null && Auth::user()->role === 'restaurant') {
            return redirect()->back()->with('status', 'logout');
        }
        // return 'hello';
        $request->validate([
            'location' => 'required',
            // 'date' => 'required'
        ], [
            'location.required' => 'Enter location first',
            // 'date.required' => 'Select Date first',
        ]);
        $persons = $request->persons;
        $date = '';
        if ($request->date) {
            $date = $request->date;
        }
        $location = $request->location;
        // $seating_option = null;
        // $optionval = null;
        // if ($request->seating) {
        //     $seating_option = SeatingOption::where('seating_option', $request->seating)->get();
        //     $optionval = $request->seating;
        // }
        $option = null;
        $cuisine = null;
        $region = null;
        if ($request->region) {
            $region = $request->region;
        }
        $locatSearchRest = Restaurant::where('city', $location)
            ->where('max_seating', '>=', $persons)
            ->where('status', '1')
            ->get();
        return redirect()->route('dinesX.search.restaurant')->with([
            'locatSearchRest' => $locatSearchRest,
            // 'seating_option' => $seating_option,
            // 'optionval' => $optionval,
            'region' => $region,
            'option' => $option,
            'cuisine' => $cuisine,
            'date' => $date,
            'location' => $location,
            'persons' => $persons,
        ]);
    }

    public function searchRestaurant()
    {
        return view('frontend.searchrestaurant');
    }

    public function searchOption($id)
    {
        $option = ExploreMore::find($id);
        $optionRest = Restaurant::where('status', '1')->get();

        $locatSearchRest = null;
        $cuisine = null;
        $region = null;
        $date = Carbon::now()->format('Y-m-d');
        $location = 'london';
        $persons = '1';
        return redirect()->route('dinesX.search.restaurant')->with([
            'locatSearchRest' => $locatSearchRest,
            // 'seating_option' => $seating_option,
            // 'optionval' => $optionval,
            'region' => $region,
            'cuisine' => $cuisine,
            'option' => $option,
            'optionRest' => $optionRest,
            'date' => $date,
            'location' => $location,
            'persons' => $persons,
        ]);
    }
    public function searchCuisine($id)
    {
        $cuisine = Cuisine::find($id);
        $cuisineRest = Restaurant::where('status', '1')->get();
        $locatSearchRest = null;
        $region = null;
        $date = Carbon::now()->format('Y-m-d');
        $location = 'london';
        $persons = '1';
        return redirect()->route('dinesX.search.restaurant')->with([
            'locatSearchRest' => $locatSearchRest,
            // 'seating_cuisine' => $seating_cuisine,
            // 'cuisineval' => $cuisineval,
            'region' => $region,
            'cuisine' => $cuisine,
            'cuisineRest' => $cuisineRest,
            'date' => $date,
            'location' => $location,
            'persons' => $persons,
        ]);
    }

    public function singleRestaurant(Request $request, $id)
    {
        if (!Auth::check()) {
            $singleSearchRest = Restaurant::where('id', $id)->where('status', '1')->first();
            $singleSeatingOptions = SeatingOption::where('rest_id', $singleSearchRest->id)->get();
            $descp = RestaurantDesc::where('rest_id', $singleSearchRest->id)->first();
            $catalog_images = Catalog_image::where('rest_id', $singleSearchRest->id)->get();
            $menu_images = RestaurantMenu::where('rest_id', $singleSearchRest->id)->get();
            $locatSearchRating = RatingAndReview::where('rest_id', $singleSearchRest->id)->get();
            $popular_dishes = RestaurantDishes::where('rest_id', $singleSearchRest->id)->get();
            $not_logged_in = true;
            $rest_logged_in = false;

            return view('frontend.restaurant_single', compact('singleSearchRest', 'singleSeatingOptions', 'descp', 'catalog_images', 'menu_images', 'locatSearchRating', 'popular_dishes', 'not_logged_in', 'rest_logged_in'));
        }
        if (Auth::check() && Auth::user()->role == 'restaurant') {
            $singleSearchRest = Restaurant::where('id', $id)->where('status', '1')->first();
            $singleSeatingOptions = SeatingOption::where('rest_id', $singleSearchRest->id)->get();
            $catalog_images = Catalog_image::where('rest_id', $singleSearchRest->id)->get();
            $descp = RestaurantDesc::where('rest_id', $singleSearchRest->id)->first();
            $menu_images = RestaurantMenu::where('rest_id', $singleSearchRest->id)->get();
            $locatSearchRating = RatingAndReview::where('rest_id', $singleSearchRest->id)->get();
            $popular_dishes = RestaurantDishes::where('rest_id', $singleSearchRest->id)->get();
            $rest_logged_in = true;
            $not_logged_in = false;
            return view('frontend.restaurant_single', compact('singleSearchRest', 'singleSeatingOptions', 'descp', 'catalog_images', 'menu_images', 'locatSearchRating', 'popular_dishes', 'rest_logged_in', 'not_logged_in'));
        }

        $persons = $request->persons;
        $date = $request->date;
        $location = $request->location;
        $singleSearchRest = Restaurant::where('id', $id)->where('status', '1')->first();
        $singleSeatingOptions = SeatingOption::where('rest_id', $singleSearchRest->id)->get();
        $descp = RestaurantDesc::where('rest_id', $singleSearchRest->id)->first();
        $catalog_images = Catalog_image::where('rest_id', $singleSearchRest->id)->get();
        $menu_images = RestaurantMenu::where('rest_id', $singleSearchRest->id)->get();
        $popular_dishes = RestaurantDishes::where('rest_id', $singleSearchRest->id)->get();
        // $cuisines = RestaurantCuisines::where('rest_id', $singleSearchRest->id)->get();
        $locatSearchTime = TimeSlot::where('rest_id', $singleSearchRest->id)->get();
        $tables = Table::where('rest_id', $singleSearchRest->id)->get();
        $locatSearchRating = RatingAndReview::where('rest_id', $singleSearchRest->id)->get();
        $not_logged_in = false;
        $rest_logged_in = false;
        return view('frontend.restaurant_single', compact('singleSearchRest', 'not_logged_in', 'descp', 'rest_logged_in', 'catalog_images', 'menu_images', 'popular_dishes', 'locatSearchRating', 'tables', 'singleSeatingOptions', 'persons', 'date', 'location', 'locatSearchTime'));
    }

    public function bookingForm(Request $request, $id)
    {
        // return $request;
        $date = $request->date;
        $persons = $request->persons;
        $location = $request->location;
        $time = $request->time;
        $table = Table::find($id);
        $table_id = $table->id;
        $table_name = $table->table_name;
        // $option = $request->option;
        // $price = $request->price;
        $restaurantData = Restaurant::where('rest_role_id', $table->role_id)->where('status', '1')->first();
        $admin_video = AdminVideo::first();
        $virtual_video = VirtualVideo::where('rest_id', $restaurantData->id)->first();

        return view('frontend.booking', compact('persons', 'date', 'time', 'virtual_video', 'admin_video', 'location', 'table_id', 'table_name', 'restaurantData'));
    }
    public function tableSelect(Request $request, $id)
    {
        $date = $request->date;
        $persons = $request->persons;
        $location = $request->location;
        $time = $request->time;
        // $seating = SeatingOption::find($id);
        // $option = $seating->seating_option;
        // $price = $seating->price;
        $time_id = $id;
        $timeReservation = TimeSlot::find($id);
        $time = $timeReservation->time_slot;
        $tableData = Table::where('role_id', $timeReservation->role_id)->get();
        $bookingData = Booking::get();
        $restaurantData = Restaurant::where('id', $timeReservation->rest_id)->where('status', '1')->first();
        if ($restaurantData->mapping == '1') {
            return view('frontend.table_' . $restaurantData->id, compact('persons', 'date', 'time_id', 'time', 'location', 'tableData', 'restaurantData', 'bookingData'));
        } else {
            return view('frontend.table_select', compact('persons', 'date', 'time_id', 'time', 'location', 'tableData', 'restaurantData', 'bookingData'));
        }
    }
    public function lowerfloor(Request $request, $id)
    {
        $date = $request->date;
        $persons = $request->persons;
        $location = $request->location;
        $time = $request->time;
        $time_id = $id;
        $timeReservation = TimeSlot::find($id);
        $restaurantData = Restaurant::where('id', $timeReservation->rest_id)->where('status', '1')->first();
        $lowertables = LowerFloor::where('rest_id', $restaurantData->id)->get();
        return view('frontend.lowerfloor_' . $restaurantData->id, compact('restaurantData', 'date', 'persons', 'location', 'time', 'time_id', 'lowertables'));
    }
    public function lowerfloorbooking(Request $request, $id)
    {
        $table = LowerFloor::find($id);
        $table_id = $table->id;
        $table_name = 'Lower Floor ' . $table->table_name;
        $date = $request->date;
        $persons = $request->persons;
        $location = $request->location;
        $time = $request->time;
        $restaurantData = Restaurant::where('rest_role_id', $table->role_id)->where('status', '1')->first();
        $admin_video = AdminVideo::first();
        $virtual_video = VirtualVideo::where('rest_id', $restaurantData->id)->first();
        return view('frontend.booking', compact('persons', 'date', 'time', 'virtual_video', 'admin_video', 'location', 'table_id', 'table_name', 'restaurantData'));
    }
    public function rooftop(Request $request, $id)
    {
        $date = $request->date;
        $persons = $request->persons;
        $location = $request->location;
        $time = $request->time;
        $time_id = $id;
        $timeReservation = TimeSlot::find($id);
        $restaurantData = Restaurant::where('id', $timeReservation->rest_id)->where('status', '1')->first();
        $rooftoptables = RoofTop::where('rest_id', $restaurantData->id)->get();
        return view('frontend.rooftop_' . $restaurantData->id, compact('restaurantData', 'date', 'persons', 'location', 'time', 'time_id', 'rooftoptables'));
    }
    public function rooftopbooking(Request $request, $id)
    {
        $table = RoofTop::find($id);
        $table_id = $table->id;
        $table_name = 'Roof Top ' . $table->table_name;
        $date = $request->date;
        $persons = $request->persons;
        $location = $request->location;
        $time = $request->time;
        $restaurantData = Restaurant::where('rest_role_id', $table->role_id)->where('status', '1')->first();
        $admin_video = AdminVideo::first();
        $virtual_video = VirtualVideo::where('rest_id', $restaurantData->id)->first();
        return view('frontend.booking', compact('persons', 'date', 'time', 'virtual_video', 'admin_video', 'location', 'table_id', 'table_name', 'restaurantData'));
    }
    public function outdoor(Request $request, $id)
    {
        $date = $request->date;
        $persons = $request->persons;
        $location = $request->location;
        $time = $request->time;
        $time_id = $id;
        $timeReservation = TimeSlot::find($id);
        $restaurantData = Restaurant::where('id', $timeReservation->rest_id)->where('status', '1')->first();
        $outdoortables = OutDoor::where('rest_id', $restaurantData->id)->get();
        return view('frontend.outdoor_' . $restaurantData->id, compact('restaurantData', 'date', 'persons', 'location', 'time', 'time_id', 'outdoortables'));
    }
    public function outdoorbooking(Request $request, $id)
    {
        $table = OutDoor::find($id);
        $table_id = $table->id;
        $table_name = 'Out Door ' . $table->table_name;
        $date = $request->date;
        $persons = $request->persons;
        $location = $request->location;
        $time = $request->time;
        $restaurantData = Restaurant::where('rest_role_id', $table->role_id)->where('status', '1')->first();
        $admin_video = AdminVideo::first();
        $virtual_video = VirtualVideo::where('rest_id', $restaurantData->id)->first();
        return view('frontend.booking', compact('persons', 'date', 'time', 'virtual_video', 'admin_video', 'location', 'table_id', 'table_name', 'restaurantData'));
    }
    public function userLoginForm(Request $request)
    {
        $date = $request->date;
        $persons = $request->persons;
        $location = $request->location;
        $rest_name = $request->rest_name;
        $rest_id = $request->rest_id;
        $rest_contact = $request->rest_contact;
        $time = $request->time;
        $table_id = $request->table_id;
        $table_name = $request->table_name;
        // $table_desc = $request->table_desc;
        // $no_chair = $request->no_chair;
        // $option = $request->option;
        // $price = $request->price;
        $book_name = $request->f_name;
        $book_email = $request->email;
        $book_phone = $request->phone_no;
        $occasion = $request->occasion;
        $special_req = $request->special_req;
        if (Auth::check()) {
            // If the user is logged in, redirect directly to the dashboard
            return redirect(route('user.dashboard.index'))->with([
                'date' => $date,
                'persons' => $persons,
                'location' => $location,
                'rest_name' => $rest_name,
                'rest_id' => $rest_id,
                'rest_contact' => $rest_contact,
                'time' => $time,
                'table_id' => $table_id,
                'table_name' => $table_name,
                'book_name' => $book_name,
                'book_email' => $book_email,
                'book_phone' => $book_phone,
                'occasion' => $occasion,
                'special_req' => $special_req
            ]);
        }
        return view('frontend.user_login', compact('date', 'persons', 'location', 'table_id', 'table_name', 'time', 'book_name', 'book_email', 'book_phone', 'rest_name', 'occasion', 'special_req', 'rest_id', 'rest_contact'));

    }
    public function userSignupForm(Request $request)
    {
        $date = $request->date;
        $persons = $request->persons;
        $location = $request->location;
        $rest_name = $request->rest_name;
        $rest_id = $request->rest_id;
        $rest_contact = $request->rest_contact;
        $time = $request->time;
        $table_id = $request->table_id;
        $table_name = $request->table_name;
        // $table_desc = $request->table_desc;
        // $no_chair = $request->no_chair;
        // $option = $request->option;
        // $price = $request->price;
        $book_name = $request->book_name;
        $book_email = $request->book_email;
        $book_phone = $request->book_phone;
        $occasion = $request->occasion;
        $special_req = $request->special_req;
        return view('frontend.user_signup', compact('date', 'persons', 'location', 'time', 'table_id', 'table_name', 'book_name', 'book_email', 'book_phone', 'rest_name', 'occasion', 'special_req', 'rest_id', 'rest_contact'));
    }
    public function userLogin(Request $request)
    {
        $date = $request->date;
        $persons = $request->persons;
        $location = $request->location;
        $rest_name = $request->rest_name;
        $rest_id = $request->rest_id;
        $rest_contact = $request->rest_contact;
        $time = $request->time;
        $table_id = $request->table_id;
        $table_name = $request->table_name;
        // $table_desc = $request->table_desc;
        // $no_chair = $request->no_chair;
        // $option = $request->option;
        // $price = $request->price;
        $book_name = $request->book_name;
        $book_email = $request->book_email;
        $book_phone = $request->book_phone;
        $occasion = $request->occasion;
        $special_req = $request->special_req;

        $user = User::where('email', $request->email)->first();

        if ($user && Hash::check($request->password, $user->password)) {
            if ($user->status == '0') {
                return view('frontend.user_login', compact('date', 'persons', 'location', 'table_id', 'table_name', 'time', 'book_name', 'book_email', 'book_phone', 'rest_name', 'occasion', 'special_req', 'rest_id', 'rest_contact'))->with('status', 'suspend');
            }
            Auth::login($user);
            return redirect(route('user.dashboard.index'))->with([
                'date' => $date,
                'persons' => $persons,
                'location' => $location,
                'rest_name' => $rest_name,
                'rest_id' => $rest_id,
                'rest_contact' => $rest_contact,
                'time' => $time,
                'table_id' => $table_id,
                'table_name' => $table_name,
                'book_name' => $book_name,
                'book_email' => $book_email,
                'book_phone' => $book_phone,
                'occasion' => $occasion,
                'special_req' => $special_req
            ]);
        } else {
            return redirect(route('dinesX.user.login.form'))->withErrors(['email' => 'Invalid email or password']);
        }
    }
    public function userSignup(Request $request)
    {
        $date = $request->date;
        $persons = $request->persons;
        $location = $request->location;
        $rest_name = $request->rest_name;
        $rest_id = $request->rest_id;
        $rest_contact = $request->rest_contact;
        $time = $request->time;
        $table_id = $request->table_id;
        $table_name = $request->table_name;
        // $table_desc = $request->table_desc;
        // $no_chair = $request->no_chair;
        // $option = $request->option;
        // $price = $request->price;
        $book_name = $request->book_name;
        $book_email = $request->book_email;
        $book_phone = $request->book_phone;
        $occasion = $request->occasion;
        $special_req = $request->special_req;

        $user = User::create([
            'email' => $request->email,
            'name' => $request->name,
            'password' => Hash::make($request->password),
        ]);

        Auth::login($user);
        return redirect()->to('/user/dashboard')->with([
            'date' => $date,
            'persons' => $persons,
            'location' => $location,
            'rest_name' => $rest_name,
            'rest_id' => $rest_id,
            'rest_contact' => $rest_contact,
            'time' => $time,
            'table_id' => $table_id,
            'table_name' => $table_name,
            'book_name' => $book_name,
            'book_email' => $book_email,
            'book_phone' => $book_phone,
            'occasion' => $occasion,
            'special_req' => $special_req
        ]);
    }

    public function restaurantSignupForm()
    {
        return view('frontend.restaurant_add');
    }
    public function restaurantSignup(Request $request)
    {
        $request->validate([
            'f_name' => 'required|string|max:255',
            'email' => 'required|unique:users,email',
            'password' => 'required',
            'phone_no' => 'required|unique:users,phone',
        ]);
        $restaurant_signup = User::create([
            'name' => $request->f_name,
            'email' => $request->email,
            'phone' => $request->phone_no,
            'password' => Hash::make($request->password),
            'role' => 'restaurant',
        ]);
        Auth::login($restaurant_signup);
        return redirect(route('restaurant.dashboard.index'));
    }
    public function restaurantSolution()
    {
        return view('frontend.solution');
    }
    public function restaurantPricing()
    {
        return view('frontend.pricing');
    }
    public function restaurantServe()
    {
        return view('frontend.serve');
    }
     public function blog()
    {
        $blogs = Blog::with('category')->orderBy('id', 'desc')->get();
        $data = BlogMainPage::first();
        return view('frontend.blog', compact('blogs', 'data'));
    }
    public function blogpage($id)
    {
        $blogs = Blog::with('category')->find($id);
        return view('frontend.blogpage', compact('blogs'));
    }
}