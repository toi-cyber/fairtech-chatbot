<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        //
    }

    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->bind(
            'App\Repositories\Base\UserRepositoryInterface',
            'App\Repositories\Impl\UserRepository'
        );

        $this->app->bind(
            'App\Repositories\Base\CompanyRepositoryInterface',
            'App\Repositories\Impl\CompanyRepository'
        );

        $this->app->bind(
            'App\Repositories\Base\LawyerRepositoryInterface',
            'App\Repositories\Impl\LawyerRepository'
        );

        $this->app->bind(
            'App\Repositories\Base\PlanRepositoryInterface',
            'App\Repositories\Impl\PlanRepository'
        );

        $this->app->bind(
            'App\Repositories\Base\SubscriptionRepositoryInterface',
            'App\Repositories\Impl\SubscriptionRepository'
        );

        $this->app->bind(
            'App\Repositories\Base\ChatRepositoryInterface',
            'App\Repositories\Impl\ChatRepository'
        );
    }
}
