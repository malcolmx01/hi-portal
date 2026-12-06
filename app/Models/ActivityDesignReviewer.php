<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityDesignReviewer extends Model
{

	protected $guarded = [];
	
    protected $table = 'activity_design_reviewers';

    public $timestamps = false;

    public function user()
    {
        return $this->belongsTo('App\Models\User','user_id')->withDefault();
    }
}
