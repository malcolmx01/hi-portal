<?php

namespace App\Http\View\Composers;


use App\Models\ActivityCategory;
use App\Models\Project;
use App\Services\ActivityDesignService;
use App\Services\ActivityForDashboardService;
use App\Services\ActivityReportService;
use App\Services\ParticipantService;
use App\Services\UserService;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SidebarDashboardComposer
{
    
    public function __construct(UserService $userservice, ParticipantService $participantservice, Project $project, ActivityDesignService $activitydesignservice, ActivityReportService $activityreportservice, ActivityCategory $activitycategory, ActivityForDashboardService $activityfordashboardservice)
    {
        $this->userservice = $userservice;
        $this->participantservice = $participantservice;
        $this->project = $project;
        $this->activitydesignservice = $activitydesignservice;
        $this->activityreportservice = $activityreportservice;
        $this->activitycategory = $activitycategory;
        $this->activityfordashboardservice = $activityfordashboardservice;
    }

    public function user(View $view)
    {
        if (auth()->user()->hasRole('superadministrator|administrator')) {
            $users = $this->userservice->countAll();

            $view->with('users', $users);
        }
    }

    public function participant(View $view)
    {
        $participants = $this->participantservice->countAll();

        $view->with('participants', $participants);
    }

    public function activity(View $view)
    {
       $activities = $this->activityfordashboardservice->countByUserRole();

        $view->with('activities', $activities);
    }

    public function activitydesign(View $view)
    {
       $activitydesigns = $this->activitydesignservice->countByRole();

        $view->with('activitydesigns', $activitydesigns);
    }

    public function activityreport(View $view)
    {
       $activityreports = $this->activityreportservice->countByRole();

        $view->with('activityreports', $activityreports);
    }

    public function project(View $view)
    {
        $projects = $this->project->exceptcomeal()->where('status','ongoing')->get();

        $view->with('projects', $projects);
    }

    public function job(View $view)
    {
        if (auth()->user()->hasRole('superadministrator')) {
            $jobs = DB::table('jobs')->count();

        } else {
            $jobs = '';
        }

        $view->with('jobs', $jobs);
    }

    public function categories(View $view)
    {
        $categories = $this->activitycategory->all();

        $view->with('categories', $categories);
    }

    public function ongoing(View $view)
    {
        $ongoing = $this->activityfordashboardservice->validateUserRole(null);

        $view->with('ongoing', $ongoing);
    }

    public function upcoming(View $view)
    {
        $upcoming = $this->activityfordashboardservice->validateUserRole('upcoming');

        $view->with('upcoming', $upcoming);
    }
     
}