<?php

namespace App\Providers;

use App\Models\Address;
use App\Models\Contact;
use App\Models\MainWebImage;
use App\Models\Restaurant;
use App\Models\Sociallinks;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('restaurant.body.sidebar', function ($view) {
            $view->with('rest_role_id', Auth::user()->id);
            $view->with('profile', Auth::user());
        });
        View::composer('user.body.sidebar', function ($view) {
            $view->with('profile', Auth::user());
        });
        View::composer('admin.body.sidebar', function ($view) {
            $view->with('profile', Auth::user());
        });
        View::composer('frontend.body.footer', function ($view) {
            $view->with('contact', Contact::first());
            $view->with('address', Address::first());
            $view->with('sociallinks', Sociallinks::get());
        });

        View::composer('restaurant.body.sidebar', function ($view) {
            $view->with('rest_data', Restaurant::where('rest_role_id', Auth::user()->id)->first());
        });
    }
}
