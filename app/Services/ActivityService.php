<?php

namespace App\Services;

use App\Models\Activity;
use Carbon\CarbonPeriod;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\Http\Request;

class ActivityService
{
	public function __construct(Activity $activity)
	{
		$this->activity = $activity;

	}

	public function validateUserRole($limit, $search, $filter, $start, $length)
	{
		if (auth()->user()->hasRole('superadministrator|meal-manager|meal-officer|activity-viewer')){

        	$activities = $this->all($limit, $search, $filter, $start, $length);

   		}elseif(auth()->user()->hasRole('activity-manager')){

			$activities = $this->getByProjectId($limit, $search, $filter, $start, $length);
		 
		} else {
		 	$activities = $this->getByUserId($limit, $search, $filter, $start, $length);
		}

		return $activities;
   		 
	}


	public function all($limit, $search, $filter, $start, $length)
	{
		$result = $this->withRelationship();
		$result = $this->whereFilter($result, $filter);
		$result = $this->whereSearch($result, $search);
		$result = $result->orderBy('start_date', 'desc')->offset($start)->limit($length)->get();
		return $result;
	}

	public function getByProjectId($limit, $search, $filter, $start, $length)
	{
		$result = $this->withRelationship();
		$result = $this->whereFilter($result, $filter);
		$result = $this->whereSearch($result, $search);
		$result = $result->where(function ($query) {
             $query->where('project_id',auth()->user()->project_id)->orWhere('user_id',auth()->user()->id);
          })->orderBy('start_date', 'desc')->offset($start)->limit($length)->get();
		return $result;
	}

	public function getByUserId($limit, $search, $filter, $start, $length)
	{
		$result = $this->withRelationship();
		$result = $this->whereFilter($result, $filter);
		$result = $this->whereSearch($result, $search);
		$result = $result->where('user_id', auth()->user()->id)->orderBy('start_date', 'desc')->offset($start)->limit($length)->get();
		return $result;
	}


	public function countByUserRole($search=null, $filter=null)
	{
		if (auth()->user()->hasRole('superadministrator|meal_manager|meal-officer|activity-viewer')){

        	$activities = $this->countAll($search, $filter);

   		}elseif(auth()->user()->hasRole('activity_manager')){

   		 	$activities = $this->countByProjectId($search, $filter);
   		 
   		 } else {
   		 	$activities = $this->countByUserId($search, $filter);
   		 }

   		 return $activities;
   		 
	}

	public function countAll($search, $filter)
	{
		$result = $this->whereFilter($this->activity, $filter);
		$result = $this->whereSearch($result, $search);

		return $result->toBase()->count();

	}

	public function countByProjectId($search, $filter)
	{
		$result = $this->activity->where('project_id',auth()->user()->project_id)->orWhere('user_id',auth()->user()->id);

		$result = $this->whereFilter($result, $filter);
		$result = $this->whereSearch($result, $search);

		return $result->toBase()->count();
	}

	public function countByUserId($search, $filter)
	{
		$result = $this->activity->where('user_id',auth()->user()->id);

		$result = $this->whereFilter($result, $filter);
		$result = $this->whereSearch($result, $search);

		return $result->toBase()->count();
	}


	private function withRelationship()
	{
		return $this->activity->with('participants','project','manager');
	}

	private function whereFilter($activity, $filter)
	{
		if(!$filter) {
			return $activity;
		}
		
		if($filter=='postponed') {
			$activity =  $activity->where('status_id', 4);
		}elseif($filter=='previous') {
			$activity =  $activity->where('status_id','!=',4)->whereDate('end_date', '<', date('Y-m-d', strtotime(Carbon::now())));
		}elseif($filter=='upcoming'){
			$activity =  $activity->where('status_id','!=',4)->whereDate('start_date', '>', date('Y-m-d', strtotime(Carbon::now())));
		}else{
			$activity =  $activity->where('status_id','!=',4)->whereDate('end_date', '>=', date('Y-m-d', strtotime(Carbon::now())))
							->whereDate('start_date', '<=', date('Y-m-d', strtotime(Carbon::now())));
		}

		return $activity;
	}

	private function whereSearch($activity, $search)
	{
		if (!empty($search)) {
			$activity = $activity->where(function ($q) use ($search) {
		    	$q->where('activity_title', 'LIKE',"%{$search}%")
				->orWhere('activity_code', 'LIKE',"%{$search}%");
			});
		} 

		return $activity;
	}


	public function findActivityById($id)
	{
		return $this->activity->findOrFail($id);
	}

	public function createActivity($request)
	{
		$start_date = $request->start_date ? date('Y-m-d', strtotime($request->start_date)) : null;
		$end_date = $request->end_date ? date('Y-m-d', strtotime($request->end_date)) : null;
	    $attributes = [
	    	'activity_design_id' => $request->id,
	    	'activity_code' => $request->activity_code,
	    	'activity_type' => $request->activity_type,
	        'activity_title' => $request->activity_title,
	        'project_id' => $request->project_id,
	        'start_date' => $start_date,
	        'end_date' => $end_date,
	        'location' => $request->location,
	        'region_id' => $request->region_id,
	        'city_id' => $request->city_id,
	        'barangay_id' => $request->barangay_id,
	        'user_id' => $request->user_id ? $request->user_id : auth()->user()->id,
	        'updated_at' => Carbon::now(),
	        'created_at' => Carbon::now(),
	    ];

	    return $this->activity->insert($attributes);
	}

	public function updateActivity($id, $request)
	{	
		$start_date = $request->start_date ? date('Y-m-d', strtotime($request->start_date)) : null;
		$end_date = $request->end_date ? date('Y-m-d', strtotime($request->end_date)) : null;

	    $attributes = [
	        'start_date' => $start_date,
	        'end_date' => $end_date,
	        'location' => $request->location,
	        'pre_test' => $request->pre_test,
	        'post_test' => $request->post_test,
	        'tna' => $request->tna,
	        'registration' => $request->registration,
	        'updated_at' => Carbon::now(),
	    ];

	    return $this->activity->find($id)->update($attributes);
	}




}


