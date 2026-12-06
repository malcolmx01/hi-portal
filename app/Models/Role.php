<?php

namespace App\Models;

use Laratrust\Models\LaratrustRole;

class Role extends LaratrustRole
{

	protected $guarded = [''];
	
    public function scopeIsActive($query)
    {
    	return $query = $this->where('isactive', '1');
    }

    public function scopeExceptSuperAdmin($query)
    {
    	return $query = $this->where('id','!=',1);
    }

}
