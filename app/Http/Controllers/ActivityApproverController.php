<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\ActivityCategory;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;




class ActivityApproverController extends Controller
{
    
    public function __construct(Project $project)
    {
        $this->project = $project;
    }

    public function index(Request $request)
    {
      session(['side-nav' => 'nav-activity-approver']);

      $approvers = User::whereHas('roles', function($q){
                            $q->where('name','ad-approver');
                        })->get();

      $meals = User::whereHas('roles', function($q){
                            $q->where('name','meal-officer');
                        })->get();

      if($request->ajax())
      {
        $project = $this->project->activestatus()->exceptco()->get();
        return DataTables::of($project)
                ->addColumn('approver', function($project) {
                      return $project->approver->fullname;
                    })
                ->addColumn('meal', function($project) {
                      return $project->meal->fullname;
                    })
                ->addColumn('action', function($project) {
                  return view('setting.activity-approver.action', compact('project'));
                })
                ->make(true);
      }

      return view('setting.activity-approver.index', compact('approvers','meals'));
    }

    public function edit($id)
    {
      if(request()->ajax())
      {
        $data = $this->project->findOrFail($id);
        $approver = $data->approver_id;
        $meal = $data->meal_id;
        return response()->json(['result' => $data, 'approver' => $approver, 'meal' => $meal]);

      }
    }


    public function update(Request $request)
    {
      \DB::beginTransaction();

        try { 

          $this->project->find($request->hidden_id)->update(['approver_id' => $request->approver, 'meal_id' => $request->meal_id]);

        \DB::commit();

          $message = '<div class="alert alert-success"> Record has been successfully updated </div>';

          return response()->json($message);

        } catch (QueryException $e) {

            \DB::rollback();

                 abort(500, $e->getMessage());

        }
    }


}
