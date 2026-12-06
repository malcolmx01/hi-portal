<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityCategory extends Model
{

	protected $guarded = [];

    public $timestamps = false;
	
    public function reviewers()
    {   
        return $this->belongsToMany('App\Models\User','activity_category_reviewers','activity_category_id','user_id');
    }

    public function sectors()
    {
        return $this->hasMany('App\Models\ActivitySector','activity_category_id');
    }

}
