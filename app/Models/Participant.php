<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Nicolaslopezj\Searchable\SearchableTrait;
use Illuminate\Notifications\Notifiable;

class Participant extends Model
{
	use SearchableTrait;
	use Notifiable;
	
    protected $dates = ['birth_date'];
    protected $guarded = [];

    protected $searchable = [
        'columns' => [
            'participants.first_name' => 10,
            'participants.last_name' => 10
        ]
    ];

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

	public function getLocationAttribute()
	{	
		if($this->barangay_id) {
			return $this->barangay->name.", ".$this->city->name.", ".$this->region->short_name;
		} elseif($this->city_id) {
			return $this->city->name.", ".$this->region->short_name;
		} else {
			return $this->region->short_name;
		}

	}

	public function project()
	{
		return $this->belongsTo('App\Models\Project')->withDefault();
	}

	public function getFullNameAttribute()
    {
        return "{$this->first_name} {$this->last_name}";
    }

    public function getGenderAttribute()
    {
    	if($this->gender_id==1){
    		return 'Male';
    	} elseif($this->gender_id==2){
    		return 'Female';
    	} else {
    		return '-';
    	}
    }

    public function getDobAttribute()
    {
        if($this->birth_date) {

        	return $this->birth_date->format('m/d/Y');
        	
        } else {
        	return null;
        }
    }

    public function activities(){

    	return $this->belongsToMany('App\Models\Activity', 'activity_participants', 'participant_id', 'activity_id');
    }
   
	public function disability()
	{
		return $this->belongsTo('App\Models\DisabilityType', 'disability_type_id')->withDefault();
	}
}
