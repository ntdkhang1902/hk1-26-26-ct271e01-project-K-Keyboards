<?php

namespace App\Providers;

use App\Models\Brand;
use App\Models\Category;
use App\Services\CartService;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(CartService::class);
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();

        // Du lieu dung chung cho navbar / footer cua giao dien khach hang
        View::composer('layouts.app', function ($view) {
            $view->with('cartCount', app(CartService::class)->count())
                ->with('navCategories', Category::orderBy('name')->get(['id', 'name', 'slug', 'icon']))
                ->with('navBrands', Brand::orderBy('name')->get(['id', 'name', 'slug']));
        });
    }
}
