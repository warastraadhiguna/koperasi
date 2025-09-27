<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\Company;
use App\Models\WishedProduct;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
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
        Schema::defaultStringLength(100);

        if (!Schema::hasTable('companies')) {
            return;
        }

        view()->share('company', Company::first());

        view()->share('categories', Category::with("subcategories")->orderBy('index')->where('index', ">", "0")->get());
    }
}
