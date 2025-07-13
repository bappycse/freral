<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Validator;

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
		Validator::extend('same_array_size', function ($attribute, $value, $parameters, $validator) {
			// $parameters[0] will be the name of the other field we want to compare with
			$otherField = $parameters[0] ?? null;
			if (!$otherField) {
				return false; // mis‑configured rule
			}

			$data = $validator->getData();
			if (!isset($data[$otherField]) || !is_array($data[$otherField])) {
				return false;
			}

			return count($value) === count($data[$otherField]);
		}, ':attribute must have the same number of elements as '.$parameters[0].'.');
	}

   /* public function boot()
    {
        if (str_contains(\Config::get('app.url'), 'https://')) {
			\URL::forceScheme('https');
		}
		Paginator::useBootstrap();
    }*/
}
