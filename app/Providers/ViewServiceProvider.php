<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class ViewServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        view()->composer(
            ['dashboard'],
            'App\Http\View\Composers\SidebarDashboardComposer@user'
        );

        view()->composer(
            ['dashboard'],
            'App\Http\View\Composers\SidebarDashboardComposer@participant'
        );

        view()->composer(
            ['dashboard'],
            'App\Http\View\Composers\SidebarDashboardComposer@activity'
        );

        view()->composer(
            ['dashboard'],
            'App\Http\View\Composers\SidebarDashboardComposer@job'
        );

        view()->composer(
            ['dashboard'],
            'App\Http\View\Composers\SidebarDashboardComposer@project'
        );

        view()->composer(
            ['dashboard'],
            'App\Http\View\Composers\SidebarDashboardComposer@activitydesign'
        );

        view()->composer(
            ['dashboard'],
            'App\Http\View\Composers\SidebarDashboardComposer@activityreport'
        );

        view()->composer(
            ['dashboard-components.reviewers'],
            'App\Http\View\Composers\SidebarDashboardComposer@categories'
        );

        view()->composer(
            ['dashboard-components.ongoing'],
            'App\Http\View\Composers\SidebarDashboardComposer@ongoing'
        );

        view()->composer(
            ['dashboard-components.upcoming'],
            'App\Http\View\Composers\SidebarDashboardComposer@upcoming'
        );
            
    }
}
