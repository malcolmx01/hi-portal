<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Region extends Model
{
	protected $table = "ref_region";


	public function provinces()
	{
		return $this->hasMany('App\Models\Province','region_id','id');
	}

	public function cities()
	{
		return $this->hasMany('App\Models\City','ref_region_id','id');
	}

	public function participants()
	{
		return $this->hasMany('App\Models\Participant','region_id','id');
	}
	
}
