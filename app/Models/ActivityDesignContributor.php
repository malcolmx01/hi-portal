<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityDesignContributor extends Model
{

	protected $guarded = [];
	
    protected $table = 'activity_design_contributors';

    public $timestamps = false;

    public function user()
    {
        return $this->belongsTo('App\Models\User','user_id')->withDefault();
    }
}
