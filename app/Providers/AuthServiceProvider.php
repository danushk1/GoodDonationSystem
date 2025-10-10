<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\User;
use App\Policies\UserPolicy;
use App\Models\Product;
use App\Policies\ProductPolicy;
use App\Models\DonationTransaction;
use App\Policies\DonationTransactionPolicy;
use App\Models\IssueTransaction;
use App\Policies\IssueTransactionPolicy;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        User::class => UserPolicy::class,
        Product::class => ProductPolicy::class,
        DonationTransaction::class => DonationTransactionPolicy::class,
        IssueTransaction::class => IssueTransactionPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();

        // Optionally, define gates here
        // Gate::define('manage-products', fn(User $user) => $user->hasPermissionTo('manage-products'));
    }
}
