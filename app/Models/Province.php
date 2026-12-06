<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Province extends Model
{

	protected $table = "ref_provinces";

	public function region()
	{
		return $this->belongsTo('App\Models\Region');
	}

	public function cities()
	{
		return $this->hasMany('App\Models\City','ref_province_id','id');
	}

	public function participants()
	{
		return $this->hasMany('App\Models\Participant','province_id','id');
	}

}
