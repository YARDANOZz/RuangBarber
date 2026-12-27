<?php

namespace App\Providers;

use App\Models\Product;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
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
        Paginator::useBootstrapFive();

        if ($this->app->isProduction()) {
            URL::forceScheme('https');
        }

        View::composer('layouts.app', function ($view) {
            if (! Auth::check()) {
                return;
            }

            $query = Product::lowStock()
                ->orderBy('current_stock')
                ->orderBy('product_name');

            if (Auth::user()->isKapster()) {
                $query->operational();
            }

            $count = (clone $query)->count();

            $view->with('topbarLowStockCount', $count);
            $view->with('topbarLowStockItems', $count > 0 ? $query->limit(5)->get() : collect());
        });
    }
}
