<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class Employee extends Model
{

	use Notifiable;

	protected $guarded = [];

	protected $table = 'hi_employees';

	public $timestamps = false;


	public function getFullNameAttribute()
    {
        return "{$this->first_name} {$this->last_name}";
    }

    public function sups()
    {
        return $this->belongsTo('App\Models\Employee', 'supervisor')->withDefault();
    }

    public function user()
    {
        return $this->HasOne('App\Models\User');
    }

    public function scopeIsActive($query)
    {
        return $query->where('isactive', 1);
    }

    public function scopeSupervisor($query)
    {
        return $query->where('supervisor', 1);
    }


}
