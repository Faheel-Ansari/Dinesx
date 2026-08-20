<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HrController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\User\UserController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\AdminBlogController;
use App\Http\Controllers\Student\StudentController;
use App\Http\Controllers\Admin\AdminTableController;
use App\Http\Controllers\Admin\AdminAdressController;
use App\Http\Controllers\Frontend\FrontendController;
use App\Http\Controllers\User\UserCustomerController;
use App\Http\Controllers\Admin\AdminContactController;
use App\Http\Controllers\Admin\AdminCuisineController;
use App\Http\Controllers\Admin\AdminCustomerController;
use App\Http\Controllers\Admin\AdminTopBannerController;

use App\Http\Controllers\Admin\AdminRestaurantController;
use App\Http\Controllers\Restaurant\RestaurantController;
use App\Http\Controllers\Admin\AdminSociallinksController;
use App\Http\Controllers\Admin\AdminBottomBannerController;
use App\Http\Controllers\Admin\AdminVirtualVideoController;
use App\Http\Controllers\User\UserRatingAndReviewController;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use App\Http\Controllers\Restaurant\RestaurantMenuController;
use App\Http\Controllers\Admin\AdminRestaurantTableController;
use App\Http\Controllers\Restaurant\RestaurantChairController;
use App\Http\Controllers\Restaurant\RestaurantTableController;
use App\Http\Controllers\Restaurant\RestaurantDishesController;
use App\Http\Controllers\Admin\AdminSponsorRestaurantController;
use App\Http\Controllers\Restaurant\RestaurantCuisinesController;
use App\Http\Controllers\Restaurant\RestaurantCustomerController;
use App\Http\Controllers\Restaurant\RestaurantTimeSlotController;
use App\Http\Controllers\Restaurant\RestaurantCatalogImageController;
use App\Http\Controllers\Restaurant\RestaurantVirtualVideoController;
use App\Http\Controllers\Restaurant\RestaurantSeatingOptionController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for dRawbrandprodControllera| Here is where you can register web routes for dRawbrandprodControlleration. Thesetion. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Route::get('/', function () {
//     return view('index');
// });

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })
//     ->middleware(['auth', 'verified'])
//     ->name('dashboard');

// Auth::routes(['verify' => true]);
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';

// Admin Routes  Start //

Route::group(
    [
        'prefix' => LaravelLocalization::setLocale(),
        'middleware' => ['localizationRedirect', 'localeViewPath']
    ],
    function () {
        Route::get('/', [FrontendController::class, 'index'])->name('dinesX.index');
        Route::get('/restaurant/signup/form', [FrontendController::class, 'restaurantSignupForm'])->name('restaurant.signup.form');
        Route::get('/restaurant/solution', [FrontendController::class, 'restaurantSolution'])->name('restaurant.solution');
        Route::get('/restaurant/pricing', [FrontendController::class, 'restaurantPricing'])->name('restaurant.pricing');
        Route::get('/restaurant/serve', [FrontendController::class, 'restaurantServe'])->name('restaurant.serve');
        Route::get('/blog', [FrontendController::class, 'blog'])->name('blog');
        Route::get('/blog/{id}/page', [FrontendController::class, 'blogpage'])->name('blogpage');
        /** Add other localized routes here **/
    }
);




Route::middleware(['auth', 'roles:admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'AdminDashboard'])->name('admin.dashboard');
    Route::get('/admin/dashboard/search', [AdminController::class, 'searchbooking'])->name('admin.dashboard.search');
    Route::get('/admin/logout', [AdminController::class, 'Adminlogout'])->name('admin.logout');
    Route::get('/admin/profile', [AdminController::class, 'AdminProfile'])->name('admin.profile');
    Route::post('/admin/profile/store', [AdminController::class, 'AdminProfileStore'])->name('admin.profile.store');
    Route::get('/admin/change/password', [AdminController::class, 'AdminChangePassword'])->name('admin.change.password');
    Route::post('/admin/password/update', [AdminController::class, 'AdminPasswordUpdate'])->name('admin.password.update');

    // Restaurant Routes
    Route::get('/admin/restaurants', [AdminRestaurantController::class, 'index'])->name('admin.restaurants.index');
    Route::get('/admin/restaurants/create', [AdminRestaurantController::class, 'create'])->name('admin.restaurants.create');
    Route::post('/admin/restaurants', [AdminRestaurantController::class, 'store'])->name('admin.restaurants.store');
    Route::get('/admin/restaurants/{id}/edit', [AdminRestaurantController::class, 'edit'])->name('admin.restaurants.edit');
    Route::put('/admin/restaurants/{id}', [AdminRestaurantController::class, 'update'])->name('admin.restaurants.update');
    Route::delete('/admin/restaurants/{id}', [AdminRestaurantController::class, 'destroy'])->name('admin.restaurants.destroy');
    Route::get('/admin/restaurants/search', [AdminRestaurantController::class, 'search'])->name('admin.restaurants.search');
    Route::get('/admin/restaurants/{id}/status', [AdminRestaurantController::class, 'restChangeStatus'])->name('admin.restaurants.status');
    Route::get('/admin/restaurants/{id}/approval', [AdminRestaurantController::class, 'restApproval'])->name('admin.restaurants.approval');

    // customers routes
    Route::get('/admin/customers', [AdminCustomerController::class, 'index'])->name('admin.customers.index');
    // Route::get('/admin/customers/create', [AdminCustomerController::class, 'create'])->name('admin.customers.create');
    // Route::post('/admin/customers', [AdminCustomerController::class, 'store'])->name('admin.customers.store');
    // Route::get('/admin/customers/{id}/edit', [AdminCustomerController::class, 'edit'])->name('admin.customers.edit');
    // Route::put('/admin/customers/{id}', [AdminCustomerController::class, 'update'])->name('admin.customers.update');
    // Route::delete('/admin/customers/{id}', [AdminCustomerController::class, 'destroy'])->name('admin.customers.destroy');
    Route::get('/admin/customers/search', [AdminCustomerController::class, 'search'])->name('admin.customers.search');
    Route::get('/admin/customers/{id}/status', [AdminCustomerController::class, 'customerChangeStatus'])->name('admin.customers.status');
    // Route::get('/admin/customers/{id}/approval', [AdminCustomerController::class, 'restApproval'])->name('admin.customers.approval');

    // sponsor Restaurants
    Route::get('/admin/sponsor/restaurants', [AdminSponsorRestaurantController::class, 'index'])->name('admin.sponsor.restaurants');
    Route::get('/admin/sponsor/restaurants/search', [AdminSponsorRestaurantController::class, 'searchSponsor'])->name('admin.sponsor.restaurants.search');
    Route::get('/admin/sponsor/restaurants/{id}/status', [AdminSponsorRestaurantController::class, 'sponsorStatus'])->name('admin.sponsor.restaurants.status');

    //structure image
    Route::get('/admin/restaurant/structure/image', [AdminRestaurantTableController::class, 'structureImage'])->name('admin.restaurant.structure.image');
    Route::get('/admin/restaurant/structure/image/create', [AdminRestaurantTableController::class, 'structureImageCreate'])->name('admin.restaurant.structure.image.create');
    Route::post('/admin/restaurant/structure/image/store', [AdminRestaurantTableController::class, 'structureImageStore'])->name('admin.restaurant.structure.image.store');
    Route::get('/admin/restaurant/structure/image/{id}/edit', [AdminRestaurantTableController::class, 'structureImageEdit'])->name('admin.restaurant.structure.image.edit');
    Route::post('/admin/restaurant/structure/image/{id}/update', [AdminRestaurantTableController::class, 'structureImageUpdate'])->name('admin.restaurant.structure.image.update');
    Route::delete('/admin/restaurant/structure/image/{id}/destroy', [AdminRestaurantTableController::class, 'structureImageDestroy'])->name('admin.restaurant.structure.image.destroy');

    // table routes
    Route::get('admin/table/create/{id}', [AdminRestaurantTableController::class, 'create'])->name('admin.table.create');
    Route::get('admin/table/lowerfloor/{id}', [AdminRestaurantTableController::class, 'lowerfloor'])->name('admin.table.lowerfloor');
    Route::get('admin/table/rooftop/{id}', [AdminRestaurantTableController::class, 'rooftop'])->name('admin.table.rooftop');
    Route::get('admin/table/outdoor/{id}', [AdminRestaurantTableController::class, 'outdoor'])->name('admin.table.outdoor');
    Route::post('admin/table/{id}', [AdminRestaurantTableController::class, 'store'])->name('admin.table.store');
    Route::get('admin/table/{id}/edit', [AdminRestaurantTableController::class, 'edit'])->name('admin.table.edit');
    Route::put('admin/table/{id}', [AdminRestaurantTableController::class, 'update'])->name('admin.table.update');
    Route::delete('admin/table/{id}', [AdminRestaurantTableController::class, 'destroy']);
    Route::post('admin/table-name/{id}', [AdminRestaurantTableController::class, 'updateName']);
    Route::get('admin/table/getdata', [AdminRestaurantTableController::class, 'search'])->name('admin.table.search');
    // table Routes
    // Route::get('/admin/table', [AdminTableController::class, 'index'])->name('admin.table.index');
    // Route::get('/admin/table/create', [AdminTableController::class, 'create'])->name('admin.table.create');
    // Route::post('/admin/table', [AdminTableController::class, 'store'])->name('admin.table.store');
    // Route::get('/admin/table/{id}/edit', [AdminTableController::class, 'edit'])->name('admin.table.edit');
    // Route::put('/admin/table/{id}', [AdminTableController::class, 'update'])->name('admin.table.update');
    // Route::delete('/admin/table/{id}', [AdminTableController::class, 'destroy'])->name('admin.table.destroy');
    // Route::get('/admin/table/getdata', [AdminTableController::class, 'search'])->name('admin.table.search');

    // cuisine Routes
    Route::get('/admin/cuisine', [AdminCuisineController::class, 'index'])->name('admin.cuisine.index');
    Route::get('/admin/cuisine/create', [AdminCuisineController::class, 'create'])->name('admin.cuisine.create');
    Route::post('/admin/cuisine', [AdminCuisineController::class, 'store'])->name('admin.cuisine.store');
    Route::get('/admin/cuisine/{id}/edit', [AdminCuisineController::class, 'edit'])->name('admin.cuisine.edit');
    Route::put('/admin/cuisine/{id}', [AdminCuisineController::class, 'update'])->name('admin.cuisine.update');
    Route::delete('/admin/cuisine/{id}', [AdminCuisineController::class, 'destroy'])->name('admin.cuisine.destroy');
    Route::get('/admin/cuisine/getdata', [AdminCuisineController::class, 'search'])->name('admin.cuisine.search');

    // explore Routes
    Route::get('/admin/explore/more', [AdminCuisineController::class, 'exploreindex'])->name('admin.explore.index');
    Route::get('/admin/explore/more/create', [AdminCuisineController::class, 'explorecreate'])->name('admin.explore.create');
    Route::post('/admin/explore/more', [AdminCuisineController::class, 'explorestore'])->name('admin.explore.store');
    Route::get('/admin/explore/more/{id}/edit', [AdminCuisineController::class, 'exploreedit'])->name('admin.explore.edit');
    Route::put('/admin/explore/more/{id}', [AdminCuisineController::class, 'exploreupdate'])->name('admin.explore.update');
    Route::delete('/admin/explore/more/{id}', [AdminCuisineController::class, 'exploredestroy'])->name('admin.explore.destroy');

    // city widget Routes
    // Route::get('/admin/city/widget', [AdminCuisineController::class, 'cityWidgetIndex'])->name('admin.explore.city.index');
    // Route::get('/admin/city/widget/create', [AdminCuisineController::class, 'cityWidgetCreate'])->name('admin.explore.city.create');
    // Route::post('/admin/city/widget', [AdminCuisineController::class, 'cityWidgetStore'])->name('admin.explore.city.store');
    // Route::get('/admin/city/widget/{id}/edit', [AdminCuisineController::class, 'cityWidgetEdit'])->name('admin.explore.city.edit');
    // Route::put('/admin/city/widget/{id}', [AdminCuisineController::class, 'cityWidgetUpdate'])->name('admin.explore.city.update');
    // Route::delete('/admin/city/widget/{id}', [AdminCuisineController::class, 'cityWidgetDestroy'])->name('admin.explore.city.destroy');
    // Route::get('/admin/city/widget/getdata', [AdminCuisineController::class, 'cityWidgetSearch'])->name('admin.explore.city.search');

    // main image Routes
    Route::get('/admin/main/image', [AdminCuisineController::class, 'mainImgIndex'])->name('admin.main.image.index');
    Route::get('/admin/main/image/create', [AdminCuisineController::class, 'mainImgCreate'])->name('admin.main.image.create');
    Route::post('/admin/main/image', [AdminCuisineController::class, 'mainImgStore'])->name('admin.main.image.store');
    Route::get('/admin/main/image/{id}/edit', [AdminCuisineController::class, 'mainImgEdit'])->name('admin.main.image.edit');
    Route::put('/admin/main/image/{id}/update', [AdminCuisineController::class, 'mainImgUpdate'])->name('admin.mainimage.update');
    Route::delete('/admin/main/image/{id}', [AdminCuisineController::class, 'mainImgDestroy'])->name('admin.main.image.destroy');
    Route::get('/admin/main/image/getdata', [AdminCuisineController::class, 'mainImgSearch'])->name('admin.main.image.search');

    // virtual video
    Route::get('/admin/virtual/video', [AdminVirtualVideoController::class, 'virtualVideoIndex'])->name('admin.virtual.video.index');
    Route::get('/admin/virtual/video/create', [AdminVirtualVideoController::class, 'virtualVideoCreate'])->name('admin.virtualvideo.create');
    Route::post('/admin/virtual/video', [AdminVirtualVideoController::class, 'virtualVideoStore'])->name('admin.virtualvideo.store');
    Route::get('/admin/virtual/video/{id}/edit', [AdminVirtualVideoController::class, 'virtualVideoEdit'])->name('admin.virtualvideo.edit');
    Route::put('/admin/virtual/video/{id}/update', [AdminVirtualVideoController::class, 'virtualVideoUpdate'])->name('admin.virtualvideo.update');
    Route::delete('/admin/virtual/video/{id}', [AdminVirtualVideoController::class, 'virtualVideoDestroy'])->name('admin.virtualvideo.destroy');

    //frontend routes
    Route::get('/admin/sociallinks', [AdminSociallinksController::class, 'index'])->name('admin.sociallinks.index');
    Route::get('/admin/sociallinks/create', [AdminSociallinksController::class, 'create'])->name('admin.sociallinks.add');
    Route::get('/admin/sociallinks/{id}/edit', [AdminSociallinksController::class, 'edit'])->name('admin.sociallinks.edit');
    Route::post('/admin/sociallinks/store', [AdminSociallinksController::class, 'store'])->name('admin.sociallinks.store');
    Route::post('/admin/sociallinks/{id}/update', [AdminSociallinksController::class, 'update'])->name('admin.sociallinks.update');
    Route::delete('/admin/sociallinks/{id}', [AdminSociallinksController::class, 'destroy'])->name('admin.sociallinks.destroy');

    Route::get('/admin/address', [AdminAdressController::class, 'index'])->name('admin.address.index');
    Route::get('/admin/address/create', [AdminAdressController::class, 'create'])->name('admin.address.add');
    Route::get('/admin/address/{id}/edit', [AdminAdressController::class, 'edit'])->name('admin.address.edit');
    Route::post('/admin/address/store', [AdminAdressController::class, 'store'])->name('admin.address.store');
    Route::post('/admin/address/{id}/update', [AdminAdressController::class, 'update'])->name('admin.address.update');
    Route::delete('/admin/address/{id}', [AdminAdressController::class, 'destroy'])->name('admin.address.destroy');

    Route::get('/admin/contact', [AdminContactController::class, 'index'])->name('admin.contact.index');
    Route::get('/admin/contact/create', [AdminContactController::class, 'create'])->name('admin.contact.add');
    Route::get('/admin/contact/{id}/edit', [AdminContactController::class, 'edit'])->name('admin.contact.edit');
    Route::post('/admin/contact/store', [AdminContactController::class, 'store'])->name('admin.contact.store');
    Route::post('/admin/contact/{id}/update', [AdminContactController::class, 'update'])->name('admin.contact.update');
    Route::delete('/admin/contact/{id}', [AdminContactController::class, 'destroy'])->name('admin.contact.destroy');

    Route::get('/admin/topbanner', [AdminTopBannerController::class, 'topIndex'])->name('admin.top.banner.index');
    Route::get('/admin/topbanner/create', [AdminTopBannerController::class, 'topCreate'])->name('admin.top.banner.create');
    Route::get('/admin/topbanner/{id}/edit', [AdminTopBannerController::class, 'topEdit'])->name('admin.top.banner.edit');
    Route::post('/admin/topbanner/store', [AdminTopBannerController::class, 'topStore'])->name('admin.top.banner.store');
    Route::post('/admin/topbanner/{id}/update', [AdminTopBannerController::class, 'topUpdate'])->name('admin.top.banner.update');
    Route::delete('/admin/topbanner/{id}', [AdminTopBannerController::class, 'topDestroy'])->name(name: 'admin.top.banner.destroy');

    Route::get('/admin/bottombanner', [AdminBottomBannerController::class, 'bottomIndex'])->name('admin.bottom.banner.index');
    Route::get('/admin/bottombanner/create', [AdminBottomBannerController::class, 'bottomCreate'])->name('admin.bottom.banner.create');
    Route::get('/admin/bottombanner/{id}/edit', [AdminBottomBannerController::class, 'bottomEdit'])->name('admin.bottom.banner.edit');
    Route::post('/admin/bottombanner/store', [AdminBottomBannerController::class, 'bottomStore'])->name('admin.bottom.banner.store');
    Route::post('/admin/bottombanner/{id}/update', [AdminBottomBannerController::class, 'bottomUpdate'])->name('admin.bottom.banner.update');
    Route::delete('/admin/bottombanner/{id}', [AdminBottomBannerController::class, 'bottomDestroy'])->name('admin.bottom.banner.destroy');

    Route::get('/admin/blog/category', [AdminBlogController::class, 'blogCategory'])->name('admin.blog.category.index');
    Route::get('/admin/blog/category/create', [AdminBlogController::class, 'blogCategoryCreate'])->name('admin.blog.category.create');
    Route::post('/admin/blog/category/store', [AdminBlogController::class, 'blogCategoryStore'])->name('admin.blog.category.store');
    Route::get('/admin/blog/category/{id}/edit', [AdminBlogController::class, 'blogCategoryEdit'])->name('admin.blog.category.edit');
    Route::post('/admin/blog/category/{id}/update', [AdminBlogController::class, 'blogCategoryUpdate'])->name('admin.blog.category.update');
    Route::delete('/admin/blog/category/{id}/delete', [AdminBlogController::class, 'blogCategorydestroy'])->name('admin.blog.category.destroy');

    Route::get('/admin/blog', [AdminBlogController::class, 'blog'])->name('admin.blog.index');
    Route::get('/admin/blog/create', [AdminBlogController::class, 'blogCreate'])->name('admin.blog.create');
    Route::post('/admin/blog/store', [AdminBlogController::class, 'blogStore'])->name('admin.blog.store');
    Route::get('/admin/blog/{id}/edit', [AdminBlogController::class, 'blogEdit'])->name('admin.blog.edit');
    Route::post('/admin/blog/{id}/update', [AdminBlogController::class, 'blogUpdate'])->name('admin.blog.update');
    Route::delete('/admin/blog/{id}/delete', [AdminBlogController::class, 'blogdestroy'])->name('admin.blog.destroy');

    Route::get('/admin/blog/main/page', [AdminBlogController::class, 'blogmainpage'])->name('admin.blog.main.page');
    Route::get('/admin/blog/main/page/create', [AdminBlogController::class, 'blogmainpageCreate'])->name('admin.blog.main.page.create');
    Route::post('/admin/blog/main/page/store', [AdminBlogController::class, 'blogmainpageStore'])->name('admin.blog.main.page.store');
    Route::get('/admin/blog/main/page/{id}/edit', [AdminBlogController::class, 'blogmainpageEdit'])->name('admin.blog.main.page.edit');
    Route::post('/admin/blog/main/page/{id}/update', [AdminBlogController::class, 'blogmainpageUpdate'])->name('admin.blog.main.page.update');
});

// Route::get('/admin/login', [AdminController::class, 'AdminLogin'])->name('admin.login');

// Admin Routes  End //

// Restaurant Routes Start //

Route::middleware(['auth', 'roles:restaurant'])->group(function () {
    Route::get('/restaurant/dashboard', [RestaurantController::class, 'Dashboard'])->name('restaurant.dashboard.index');
    Route::get('/restaurant/logout', [RestaurantController::class, 'logout'])->name('restaurant.logout');
    Route::get('/restaurant/profile', [RestaurantController::class, 'Profile'])->name('restaurant.profile');
    Route::post('/restaurant/profile/store', [RestaurantController::class, 'ProfileStore'])->name('restaurant.profile.store');
    Route::get('/restaurant/change/password', [RestaurantController::class, 'ChangePassword'])->name('restaurant.change.password');
    Route::post('/restaurant/password/update', [RestaurantController::class, 'PasswordUpdate'])->name('restaurant.password.update');

    Route::get('/restaurants', [RestaurantController::class, 'index'])->name('restaurants.index');
    Route::get('/restaurants/create', [RestaurantController::class, 'create'])->name('restaurants.create');
    Route::post('/restaurants', [RestaurantController::class, 'store'])->name('restaurants.store');
    Route::get('/restaurants/{id}/edit', [RestaurantController::class, 'edit'])->name('restaurants.edit');
    Route::put('/restaurants/{id}', [RestaurantController::class, 'update'])->name('restaurants.update');
    Route::delete('/restaurants/{id}', [RestaurantController::class, 'destroy'])->name('restaurants.destroy');
    Route::get('/restaurants/getdata', [RestaurantController::class, 'search'])->name('restaurants.search');

    Route::get('/restaurant/description', [RestaurantController::class, 'descindex'])->name('restaurant.description.index');
    Route::get('/restaurant/description/create', [RestaurantController::class, 'desccreate'])->name('restaurant.description.create');
    Route::post('/restaurant/description', [RestaurantController::class, 'descstore'])->name('restaurant.description.store');
    Route::get('/restaurant/description/{id}/edit', [RestaurantController::class, 'descedit'])->name('restaurant.description.edit');
    Route::put('/restaurant/description/{id}', [RestaurantController::class, 'descupdate'])->name('restaurant.description.update');
    Route::delete('/restaurant/description/{id}', [RestaurantController::class, 'descdestroy'])->name('restaurant.description.destroy');

    // Route::get('/restaurant/structure/image', [RestaurantTableController::class, 'structureImage'])->name('restaurant.structure.image');
    // Route::get('/restaurant/structure/image/create', [RestaurantTableController::class, 'structureImageCreate'])->name('restaurant.structure.image.create');
    // Route::post('/restaurant/structure/image/store', [RestaurantTableController::class, 'structureImageStore'])->name('restaurant.structure.image.store');
    // Route::get('/restaurant/structure/image/{id}/edit', [RestaurantTableController::class, 'structureImageEdit'])->name('restaurant.structure.image.edit');
    // Route::post('/restaurant/structure/image/{id}/update', [RestaurantTableController::class, 'structureImageUpdate'])->name('restaurant.structure.image.update');
    // Route::delete('/restaurant/structure/image/{id}/destroy', [RestaurantTableController::class, 'structureImageDestroy'])->name('restaurant.structure.image.destroy');

    Route::get('/table', [RestaurantTableController::class, 'index'])->name('table.index');
    Route::get('/table/create', [RestaurantTableController::class, 'create'])->name('table.create');
    Route::post('/table', [RestaurantTableController::class, 'store'])->name('table.store');
    Route::get('/table/{id}/edit', [RestaurantTableController::class, 'edit'])->name('table.edit');
    Route::put('/table/{id}', [RestaurantTableController::class, 'update'])->name('table.update');
    Route::delete('/table/{id}', [RestaurantTableController::class, 'destroy'])->name('table.destroy');

    Route::get('/chair', [RestaurantChairController::class, 'index'])->name('chair.index');
    Route::get('/chair/create', [RestaurantChairController::class, 'create'])->name('chair.create');
    Route::post('/chair', [RestaurantChairController::class, 'store'])->name('chair.store');
    Route::get('/chair/{id}/edit', [RestaurantChairController::class, 'edit'])->name('chair.edit');
    Route::put('/chair/{id}', [RestaurantChairController::class, 'update'])->name('chair.update');
    Route::delete('/chair/{id}', [RestaurantChairController::class, 'destroy'])->name('chair.destroy');
    Route::get('/chair/getdata', [RestaurantChairController::class, 'search'])->name('chair.search');

    Route::get('/catalog/image', [RestaurantCatalogimageController::class, 'catalogindex'])->name('catalog.image.index');
    Route::get('/catalog/image/create', [RestaurantCatalogimageController::class, 'catalogcreate'])->name('catalog.image.create');
    Route::post('/catalog/image', [RestaurantCatalogimageController::class, 'catalogstore'])->name('catalog.image.store');
    Route::get('/catalog/image/{id}/edit', [RestaurantCatalogimageController::class, 'catalogedit'])->name('catalog.image.edit');
    Route::put('/catalog/image/{id}', [RestaurantCatalogimageController::class, 'catalogupdate'])->name('catalog.image.update');
    Route::delete('/catalog/image/{id}', [RestaurantCatalogimageController::class, 'catalogdestroy'])->name('catalog.image.destroy');

    Route::get('restaurant/menu/', [RestaurantMenuController::class, 'menuindex'])->name('menu.index');
    Route::get('restaurant/menu/create', [RestaurantMenuController::class, 'menucreate'])->name('menu.create');
    Route::post('restaurant/menu/', [RestaurantMenuController::class, 'menustore'])->name('menu.store');
    Route::get('restaurant/menu/{id}/edit', [RestaurantMenuController::class, 'menuedit'])->name('menu.edit');
    Route::put('restaurant/menu/{id}', [RestaurantMenuController::class, 'menuupdate'])->name('menu.update');
    Route::delete('restaurant/menu/{id}', [RestaurantMenuController::class, 'menudestroy'])->name('menu.destroy');

    Route::get('/restaurant/dishes', [RestaurantDishesController::class, 'dishindex'])->name('dish.index');
    Route::get('/restaurant/dishes/create', [RestaurantDishesController::class, 'dishcreate'])->name('dish.create');
    Route::post('/restaurant/dishes', [RestaurantDishesController::class, 'dishstore'])->name('dish.store');
    Route::get('/restaurant/dishes/{id}/edit', [RestaurantDishesController::class, 'dishedit'])->name('dish.edit');
    Route::put('/restaurant/dishes/{id}', [RestaurantDishesController::class, 'dishupdate'])->name('dish.update');
    Route::delete('/restaurant/dishes/{id}', [RestaurantDishesController::class, 'dishdestroy'])->name('dish.destroy');

    Route::get('/restaurant/cuisine', [RestaurantCuisinesController::class, 'cuisineindex'])->name('cuisine.index');
    Route::get('/restaurant/cuisine/create', [RestaurantCuisinesController::class, 'cuisinecreate'])->name('cuisine.create');
    Route::post('/restaurant/cuisine', [RestaurantCuisinesController::class, 'cuisinestore'])->name('cuisine.store');
    Route::get('/restaurant/cuisine/{id}/edit', [RestaurantCuisinesController::class, 'cuisineedit'])->name('cuisine.edit');
    Route::put('/restaurant/cuisine/{id}', [RestaurantCuisinesController::class, 'cuisineupdate'])->name('cuisine.update');
    Route::delete('/restaurant/cuisine/{id}', [RestaurantCuisinesController::class, 'cuisinedestroy'])->name('cuisine.destroy');

    Route::get('/restaurant/timing', [RestaurantTimeSlotController::class, 'timeIndex'])->name('time.index');
    Route::get('/restaurant/timing/create', [RestaurantTimeSlotController::class, 'timeCreate'])->name('time.create');
    Route::post('/restaurant/timing', [RestaurantTimeSlotController::class, 'timeStore'])->name('time.store');
    Route::get('/restaurant/timing/{id}/edit', [RestaurantTimeSlotController::class, 'timeEdit'])->name('time.edit');
    Route::put('/restaurant/timing/{id}', [RestaurantTimeSlotController::class, 'timeUpdate'])->name('time.update');
    Route::delete('/restaurant/timing/{id}', [RestaurantTimeSlotController::class, 'timeDestroy'])->name('time.destroy');

    Route::get('/restaurant/seating/option', [RestaurantSeatingOptionController::class, 'seatingIndex'])->name('seating.index');
    Route::get('/restaurant/seating/option/create', [RestaurantSeatingOptionController::class, 'seatingCreate'])->name('seating.create');
    Route::post('/restaurant/seating/option', [RestaurantSeatingOptionController::class, 'seatingStore'])->name('seating.store');
    Route::get('/restaurant/seating/option/{id}/edit', [RestaurantSeatingOptionController::class, 'seatingEdit'])->name('seating.edit');
    Route::put('/restaurant/seating/option/{id}', [RestaurantSeatingOptionController::class, 'seatingUpdate'])->name('seating.update');
    Route::delete('/restaurant/seating/option/{id}', [RestaurantSeatingOptionController::class, 'seatingDestroy'])->name('seating.destroy');

    Route::get('/restaurant/customers', [RestaurantCustomerController::class, 'index'])->name('restaurant.customers.index');
    Route::get('/restaurant/customers/create', [RestaurantCustomerController::class, 'create'])->name('restaurant.customers.create');
    Route::post('/restaurant/customers', [RestaurantCustomerController::class, 'store'])->name('restaurant.customers.store');
    Route::get('/restaurant/customers/{id}/edit', [RestaurantCustomerController::class, 'edit'])->name('restaurant.customers.edit');
    Route::put('/restaurant/customers/{id}', [RestaurantCustomerController::class, 'update'])->name('restaurant.customers.update');
    Route::delete('/restaurant/customers/{id}', [RestaurantCustomerController::class, 'destroy'])->name('restaurant.customers.destroy');
    Route::get('/restaurant/customers/getdata', [RestaurantCustomerController::class, 'search'])->name('restaurant.customers.search');

    Route::get('/restaurant/virtual/video', [RestaurantVirtualVideoController::class, 'virtualVideoIndex'])->name('virtual.video.index');
    Route::get('/restaurant/virtual/video/create', [RestaurantVirtualVideoController::class, 'virtualVideoCreate'])->name('virtualvideo.create');
    Route::post('/restaurant/virtual/video', [RestaurantVirtualVideoController::class, 'virtualVideoStore'])->name('virtualvideo.store');
    Route::get('/restaurant/virtual/video/{id}/edit', [RestaurantVirtualVideoController::class, 'virtualVideoEdit'])->name('virtualvideo.edit');
    Route::put('/restaurant/virtual/video/{id}/update', [RestaurantVirtualVideoController::class, 'virtualVideoUpdate'])->name('virtualvideo.update');
    Route::delete('/restaurant/virtual/video/{id}', [RestaurantVirtualVideoController::class, 'virtualVideoDestroy'])->name('virtualvideo.destroy');
});

// Route::get('/restaurant/restaurant_login', [RestaurantController::class, 'Login'])->name('restaurant.restaurant_login');

// fronted routes

// Route::post('/lang/change', [FrontendController::class, 'langChange'])->name('dinesX.lang.change');
Route::post('/search/data', [FrontendController::class, 'search'])->name('dinesX.search');
Route::get('/search/restaurant', [FrontendController::class, 'searchRestaurant'])->name('dinesX.search.restaurant');
Route::get('/search/option/{id}', [FrontendController::class, 'searchOption'])->name('dinesX.search.option');
Route::get('/search/cuisine/{id}', [FrontendController::class, 'searchCuisine'])->name('dinesX.search.cuisine');
Route::post('/single/{id}/restaurant', [FrontendController::class, 'singleRestaurant'])->name('dinesX.single.restaurant');


//reservation
Route::post('/reservation/{id}', [FrontendController::class, 'reservation'])->name('dinesX.reservation');
Route::post('/table/select/{id}', [FrontendController::class, 'tableSelect'])->name('dinesX.table');
Route::post('/table/lowerfloor/{id}', [FrontendController::class, 'lowerfloor'])->name('dinesX.table.lowerfloor');
Route::post('/table/rooftop/{id}', [FrontendController::class, 'rooftop'])->name('dinesX.table.rooftop');
Route::post('/table/outdoor/{id}', [FrontendController::class, 'outdoor'])->name('dinesX.table.outdoor');
Route::post('/booking/form/{id}', [FrontendController::class, 'bookingForm'])->name('dinesX.booking');
Route::post('/booking/form/{id}/lowerfloor', [FrontendController::class, 'lowerfloorbooking'])->name('dinesX.booking.lowerfloor');
Route::post('/booking/form/{id}/rooftop', [FrontendController::class, 'rooftopbooking'])->name('dinesX.booking.rooftop');
Route::post('/booking/form/{id}/outdoor', [FrontendController::class, 'outdoorbooking'])->name('dinesX.booking.outdoor');
Route::post('/user/login/form', [FrontendController::class, 'userLoginForm'])->name('dinesX.user.login.form');
Route::post('/user/signup/form', [FrontendController::class, 'userSignupForm'])->name('dinesX.user.signup.form');
Route::post('/user/signup', [FrontendController::class, 'userSignup'])->name('dinesX.user.signup');
Route::post('/user/login', [FrontendController::class, 'userLogin'])->name('dinesX.user.login');

//restaurant joining
Route::post('/restaurant/signup', [FrontendController::class, 'restaurantSignup'])->name('restaurant.signup');

Route::middleware(['auth', 'roles:user', 'verified'])->group(function () {
    Route::get('/user/dashboard', [UserController::class, 'Dashboard'])->name('user.dashboard.index');
    Route::get('/user/logout', [UserController::class, 'logout'])->name('user.logout');
    Route::get('/user/profile', [UserController::class, 'Profile'])->name('user.profile');
    Route::post('/user/profile/store', [UserController::class, 'ProfileStore'])->name('user.profile.store');
    Route::get('/user/change/password', [UserController::class, 'ChangePassword'])->name('user.change.password');
    Route::post('/user/password/update', [UserController::class, 'PasswordUpdate'])->name('user.password.update');

    Route::post('/user/payment', [UserController::class, 'payment'])->name('user.payment');
    Route::post('/user/payment/confirm', [UserController::class, 'donePayment'])->name('user.payment.done');

    // rating routes
    Route::post('/user/{id}/rating', [UserRatingAndReviewController::class, 'rating'])->name('rating');
});
Route::get('/login', [UserController::class, 'Login'])->name('login');
Route::get('/signup', [UserController::class, 'Signup'])->name('signup');
