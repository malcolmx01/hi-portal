<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class City extends Model
{

	protected $table = "ref_cities";

	public function region()
	{
		return $this->belongsTo('App\Models\Region');
	}

	public function barangays()
	{
		return $this->hasMany('App\Models\Barangay','city_id','id');
	}

	public function participants()
	{
		return $this->hasMany('App\Models\Participant','city_id','id');
	}

}
