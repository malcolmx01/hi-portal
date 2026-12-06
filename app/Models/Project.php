<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{

	protected $guarded = [''];
	
    public function scopeIsActive($query)
    {
    	return $query->where('isactive', 1);
    }

    public function scopeExceptCO($query)
    {
        return $query->where('id',"!=",1);
    }

    public function scopeExceptCoMeal($query)
    {
        return $query->whereNotIn('short_name',['co','meal']);
    }

    public function scopeActiveStatus($query)
    {
        return $query->where('status',"ongoing");
    }

    public function outputs()
    {
        return $this->hasMany('App\Models\ProjectOutput');
    }

    public function activities()
    {
        return $this->hasMany('App\Models\ProjectActivity');
    }

    public function donor()
    {
        return $this->belongsTo('App\Models\Donor')->withDefault();
    }

    public function approver()
    {
        return $this->belongsTo('App\Models\User', 'approver_id')->withDefault();
    }

    public function budgetapprover()
    {
        return $this->belongsTo('App\Models\User', 'budget_approver_id')->withDefault();
    }

    public function meal()
    {
        return $this->belongsTo('App\Models\User', 'meal_id')->withDefault();
    }

}
