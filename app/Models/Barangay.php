<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barangay extends Model
{

	protected $table = "ref_barangays";

	public function city()
	{
		return $this->belongsTo('App\Models\City');
	}

	public function participants()
	{
		return $this->hasMany('App\Models\Participant','barangay_id','id');
	}

}
