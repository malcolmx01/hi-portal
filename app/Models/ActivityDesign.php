<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class ActivityDesign extends Model
{
    use Notifiable;

	protected $guarded = [];

	protected $table = 'activity_designs';

    protected $dates = [
        'submission_date',
        'approved_date',
        'endorsed_date'
    ];

    public function getAllDatesAttribute()
    {
        return getDateRange($this->start_date, $this->end_date);
    }

    public function supervisor()
    {
        return $this->belongsTo('App\Models\User', 'sups_id')->withDefault();
    }

    public function participants()
    {
        return $this->hasMany('App\Models\ActivityDesignParticipant','activity_design_id');
    }

    public function subactivities()
    {
        return $this->hasMany('App\Models\ActivityDesignSubactivity','activity_design_id');
    }

    public function melplans()
    {
        return $this->hasMany('App\Models\ActivityDesignMelplan','activity_design_id');
    }

    public function budgetitems()
    {
        return $this->hasMany('App\Models\ActivityDesignBudget','activity_design_id');
    }

    public function requester()
    {
        return $this->belongsTo('App\Models\User','user_id')->withDefault();
    }

    public function project()
    {
        return $this->belongsTo('App\Models\Project','project_id')->withDefault();
    }

    public function annexes()
    {
        return $this->hasMany('App\Models\ActivityDesignAnnex','activity_design_id');
    }

    public function actions()
    {
        return $this->hasMany('App\Models\ActionActivityDesign','activity_design_id');
    }

    public function getEndorsedByAttribute()
    {
        $action = $this->actions->where('action','endorsed')->sortByDesc('id')->first();
        return $action ? $action->user : "";
    }

    public function getApprovedByAttribute()
    {
        $action = $this->actions->where('action','approved')->sortByDesc('id')->first();
        return $action ? $action->user : "";
    }

    public function projectoutputs()
    {
        return $this->belongsToMany('App\Models\ProjectOutput','pivot_activitydesign_output','activity_design_id','project_output_id');
    }

    public function projectactivities()
    {
        return $this->belongsToMany('App\Models\ProjectActivity','pivot_activitydesign_activity','activity_design_id','project_activity_id');
    }

    public function activitycategories()
    {
        return $this->belongsToMany('App\Models\ActivityCategory','pivot_activitydesign_category','activity_design_id','category_id')->withPivot('status');
    }

    public function activitysectors()
    {
        return $this->belongsToMany('App\Models\ActivitySector','pivot_activitydesign_sector','activity_design_id','sector_id');
    }

    public function reviewers()
    {
        return $this->hasMany('App\Models\ActivityDesignReviewer','activity_design_id');
    }

    public function pivotreviewers()
    {
        return $this->belongsToMany('App\Models\User','activity_design_reviewers','activity_design_id','user_id');
    }

    public function contributors()
    {
        return $this->belongsToMany('App\Models\User','activity_design_contributors','activity_design_id','user_id');
    }

    public function region()
    {
        return $this->belongsTo('App\Models\Region')->withDefault();
    }

    public function province()
    {
        return $this->belongsTo('App\Models\Province')->withDefault();
    }

    public function city()
    {
        return $this->belongsTo('App\Models\City')->withDefault();
    }

    public function barangay()
    {
        return $this->belongsTo('App\Models\Barangay')->withDefault();
    }

    public function activity()
    {
        return $this->hasMany('App\Models\Activity','activity_design_id');
    }
}
