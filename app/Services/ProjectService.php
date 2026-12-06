<?php

namespace App\Services;

use App\Models\Project;
use Illuminate\Support\Facades\Gate;

  use Illuminate\Support\Facades\Hash;
  use Illuminate\Support\Carbon;
	use Illuminate\Http\Request;


class ProjectService
{

	public function __construct(Project $project)
	{
    $this->project = $project;
   
	}

  public function getAllProject()
  {
     return $this->project->all();
  }

  public function getRoleById($id)
  {
    return $this->project->findOrFail($id);
  }

  public function createProject($request)
  {
    $attributes = [
      'name' => $request->name,
      'short_name' => $request->short_name,
      'project_code' => $request->project_code,
      'donor_id' => $request->donor_id,
      'project_area' => $request->project_area,
      'partners' => $request->partners,
      'target_city' => $request->target_city,
      'start_date' => $request->start_date ? date('Y-m-d', strtotime($request->start_date)) : null,
      'end_date' => $request->end_date ? date('Y-m-d', strtotime($request->end_date)) : null,
      'budget_threshold' => $request->budget_threshold,
      'status' => $request->status,
      'type' => $request->type,
      'isactive' => 1,
      'created_at' => Carbon::now(),
      'updated_at' => Carbon::now()
    ];

    return $this->project::insertGetId($attributes);
    
  }

  public function updateProject($request, $id)
  {
    $attributes = [
      'name' => $request->name,
      'short_name' => $request->short_name,
      'project_code' => $request->project_code,
      'donor_id' => $request->donor_id,
      'project_area' => $request->project_area,
      'partners' => $request->partners,
      'target_city' => $request->target_city,
      'start_date' => $request->start_date ? date('Y-m-d', strtotime($request->start_date)) : null,
      'end_date' => $request->end_date ? date('Y-m-d', strtotime($request->end_date)) : null,
      'budget_threshold' => $request->budget_threshold,
      'status' => $request->status,
      'type' => $request->type,
      'updated_at' => Carbon::now()
    ];
    
    $this->project->find($id)->update($attributes);
      
  }

  

}


