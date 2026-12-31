<?php

namespace Rorecek\Ulid;

use Illuminate\Support\ServiceProvider;

class UlidServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap the application services.
     *
     * @return void
     */
    public function boot()
    {
        //
    }

    /**
     * Register the application services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->singleton(Contracts\Factory::class, function ($app) {
            return new Ulid();
        });
    }

    /**
     * Get the services provided by the provider.
     *
     * @return array
     */
    public function provides()
    {
        return [Contracts\Factory::class];
    }

}
