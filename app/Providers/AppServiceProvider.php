<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // AdminLTE memakai Bootstrap 5, jadi tautan paginasi mengikutinya.
        Paginator::useBootstrapFive();
    }
}
