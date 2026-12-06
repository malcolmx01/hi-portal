<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class ActivityReport extends Model
{
    use Notifiable;

	protected $guarded = [];

	protected $table = 'activity_reports';

    protected $dates = [
        'submission_date',
        'approved_date'
    ];

    public function getAllTargetDatesAttribute()
    {
        return getDateRange($this->target_start_date, $this->target_end_date);
    }

    public function getAllActualDatesAttribute()
    {
        return getDateRange($this->actual_start_date, $this->actual_end_date);
    }

    public function supervisor()
    {
        return $this->belongsTo('App\Models\User', 'sups_id')->withDefault();
    }

    public function participants()
    {
        return $this->hasMany('App\Models\ActivityReportParticipant','activity_report_id');
    }

    public function challenges()
    {
        return $this->hasMany('App\Models\ActivityReportChallenge','activity_report_id');
    }

    public function photos()
    {
        return $this->hasMany('App\Models\ActivityReportPhoto','activity_report_id');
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
        return $this->hasMany('App\Models\ActivityReportAnnex','activity_report_id');
    }

    public function actions()
    {
        return $this->hasMany('App\Models\ActionActivityReport','activity_report_id');
    }

    public function projectoutputs()
    {
        return $this->belongsToMany('App\Models\ProjectOutput','pivot_activityreport_output','activity_report_id','project_output_id');
    }

    public function projectactivities()
    {
        return $this->belongsToMany('App\Models\ProjectActivity','pivot_activityreport_activity','activity_report_id','project_activity_id');
    }

    public function contributors()
    {
        return $this->belongsToMany('App\Models\User','activity_report_contributors','activity_report_id','user_id');
    }
}
