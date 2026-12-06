<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class ActionActivityDesign extends Pivot
{

	protected $guarded = [];

	protected $dates = [
		'date'
	];

	protected $table = 'action_activity_design';

	public function date()
	{
		return date('F d, Y', strtotime($this->date));
	}

	public function user()
	{
		return $this->belongsTo('App\Models\User');
	}


}
