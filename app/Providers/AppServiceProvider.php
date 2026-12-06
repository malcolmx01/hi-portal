<?php

namespace App\Providers;

use App\Models\ActivityDesign;
use App\Models\ActivityReport;
use App\Observers\ActivityDesignObserver;
use App\Observers\ActivityReportObserver;
use Illuminate\Support\ServiceProvider;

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
        ActivityDesign::observe(ActivityDesignObserver::class);
        ActivityReport::observe(ActivityReportObserver::class);
    }
}
