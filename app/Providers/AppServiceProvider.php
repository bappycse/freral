<?php

namespace App\Providers;

use App\Models\ProductPrice;
use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use App\Observers\ProductPriceObserver;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        if (str_contains(\Config::get('app.url'), 'https://')) {
			\URL::forceScheme('https');
		}
		Paginator::useBootstrap();

        /*$this->app->singleton(ProductPriceObserver::class, function ($app) {
            return new ProductPriceObserver($app->make(ApiService::class));
        });

        ProductPrice::observe(ProductPriceObserver::class);*/

    }
}
