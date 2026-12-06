<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Activity extends Model
{
	
	 protected $dates = ['start_date', 'end_date'];
	 protected $guarded = [''];


	public function dateRange(): string
	{
	    if (empty($this->start_date)) {
	        return '';
	    }

	    $start = Carbon::parse($this->start_date);
	    $end = empty($this->end_date) ? $start->copy() : Carbon::parse($this->end_date);

	    if ($start->isSameDay($end)) {
	        return $start->format('F j, Y');
	    }

	    // Same month + year: October 2 - 5, 2026
	    if ($start->isSameMonth($end) && $start->year === $end->year) {
	        return $start->format('F j') . ' - ' . $end->format('j, Y');
	    }

	    // Same year: October 30 - November 2, 2026
	    if ($start->year === $end->year) {
	        return $start->format('F j') . ' - ' . $end->format('F j, Y');
	    }

	    // Different year: December 30, 2025 - January 2, 2026
	    return $start->format('F j, Y') . ' - ' . $end->format('F j, Y');
	}

	public function startDate()
	{
		return date('m/d/Y', strtotime($this->start_date));
	}

	public function endDate()
	{
		return date('m/d/Y', strtotime($this->end_date));
	}

	public function project()
	{
		return $this->belongsTo('App\Models\Project')->withDefault();
	}

	public function manager()
	{
		return $this->belongsTo('App\Models\User', 'user_id')->withDefault();
	}


    public function participants(){

    	return $this->belongsToMany('App\Models\Participant', 'activity_participants', 'activity_id', 'participant_id');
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

    public function activitydesign()
    {
        return $this->belongsTo('App\Models\ActivityDesign','activity_design_id')->withDefault();
    }

	
}
