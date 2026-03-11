<?php

namespace App\Providers;

use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;
use App\Models\Movie;
use App\Models\MovieList;
use App\Policies\MovieListPolicy;
use App\Policies\MoviePolicy;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */

    protected $policies = [
        Movie::class => MoviePolicy::class,
        MovieList::class => MovieListPolicy::class,
    ];

    public function register(): void
    {
        Schema::defaultStringLength(191);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
