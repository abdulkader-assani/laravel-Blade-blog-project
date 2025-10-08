<?php

namespace App\Providers;


use App\Models\User;
use App\Policies\CategoryPolicy;
use App\Policies\CommentPolicy;
use App\Policies\PostPolicy;
use App\Policies\TagPolicy;
use App\Policies\UserPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvoder extends ServiceProvider
{
    protected $policies = [
        User::class => PostPolicy::class,
        User::class => CommentPolicy::class,
        User::class => CategoryPolicy::class,
        User::class => TagPolicy::class,
        User::class => UserPolicy::class,
    ];
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        $this->registerPolicies();
    }
}
