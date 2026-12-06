<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class ActivityDesignCategory extends Pivot
{

	protected $guarded = [];

	public $timestamps = false;

	protected $table = 'pivot_activity_design_category';

	public function date()
	{
		return date('F d, Y', strtotime($this->reviewed_date));
	}

	public function category()
    {
        return $this->belongsTo('App\Models\ActivityCategory','category_id')->withDefault();
    }


}
