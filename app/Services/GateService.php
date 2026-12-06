<?php

namespace App\Services;

use Illuminate\Support\Facades\Gate;

  use Illuminate\Support\Facades\Hash;
  use Illuminate\Support\Carbon;
	use Illuminate\Http\Request;


class GateService
{

	public function __construct()
	{

   
	}

  public function isNotSuperAdmin($action, $model)
  {
    if (!auth()->user()->hasRole('superadministrator')) {

        $this->gateAllow($action,$model);

    }
  }


  public function gateAllow($action, $model)
  {
    if (!Gate::allows($action, $model)) {
      abort(403, 'Access to this resource has been blocked in accordance to HI policy. Please contact your system administrator if you believe this is an error.');
    }

  }

  

}


