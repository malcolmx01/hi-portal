<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class ActivityParticipant extends Pivot
{

	protected $guarded = [];

	public $timestamps = false;

	protected $table = 'activity_participants';

}
