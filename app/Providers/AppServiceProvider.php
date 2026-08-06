<?php

namespace App\Providers;

use App\Models\Category;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer('*', function ($view) {
            $view->with('navCategories', Category::orderBy('name')->get());
            $view->with('cartCount', collect(session('cart', []))->sum('quantity'));
        });
    }
}
