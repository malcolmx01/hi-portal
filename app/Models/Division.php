<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Division extends Model
{

	protected $table = "ref_office";

	public function scopeDivision($query)
	{
		$query = $this->where("office_type",'=', '192');
		
		return $query;
	}

	public function region()
	{
		return $this->belongsTo('App\Models\Region');
	}

}
