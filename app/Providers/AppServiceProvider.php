<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Schema;
use App\Services\InventoryService;
use App\Services\IssueService;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    
    /**
     * Register any authentication / authorization services.
     */
    public function register(): void
    {
        $this->app->singleton(InventoryService::class, function ($app) {
            return new InventoryService();
        });

        $this->app->singleton(IssueService::class, function ($app) {
            return new IssueService($app->make(InventoryService::class));
        });
    }
   public function boot()
{
 
   Schema::defaultStringLength(191);
}
}
