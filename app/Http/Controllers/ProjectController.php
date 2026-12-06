<?php

namespace App\Http\Controllers;

use App\Models\Donor;
use App\Http\Controllers\Controller;
use App\Services\GateService;
use App\Services\ProjectService;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;




class ProjectController extends Controller
{
    
    public function __construct(GateService $gateservice, ProjectService $projectservice)
    {
        $this->gateservice = $gateservice;
        $this->projectservice = $projectservice;

    }

    public function index(Request $request)
    {
      session(['side-nav' => 'nav-project']);

      $donors = Donor::isactive()->get();

      if($request->ajax())
      {
        $project = $this->projectservice->getAllProject();
        return DataTables::of($project)
                ->editColumn('created_at', function($project) {
                      return date('Y-m-d', strtotime($project->created_at));
                    })
                ->addColumn('status', function($project) {
                        return $project->status=='ongoing' ? "<span class='badge badge-primary'>".$project->status."</span>" : "<span class='badge badge-warning'>".$project->status."</span>";
                    })
                ->addColumn('action', function($project) {
                  return view('project.action', compact('project'));
                })
                ->rawColumns(['status'])
                ->make(true);
      }

      return view('project.index', compact('donors'));
    }


    public function store(Request $request)
    {

        \DB::beginTransaction();

        try {

           $id = $this->projectservice->createProject($request);

            \DB::commit();


            $message = '<div class="alert alert-success"> Project has been successfully added </div>';

            return response()->json($message);

        } catch (QueryException $e) {
            \DB::rollback();

            abort(500, $e->getMessage());
 
        }
    }


    public function edit($id)
    {
      if(request()->ajax())
      {
        $data = $this->projectservice->getRoleById($id);
        return response()->json(['result' => $data]);

      }
    }


    public function update(Request $request)
    {
      \DB::beginTransaction();

        try { 

        $this->projectservice->updateProject($request, $request->hidden_id);

        \DB::commit();

          $message = '<div class="alert alert-success"> Project has been successfully updated </div>';

          return response()->json($message);

        } catch (QueryException $e) {

            \DB::rollback();

                 abort(500, $e->getMessage());

        }
    }

    public function destroy($id)
    {
      $data = $this->projectservice->getRoleById($id);

      \DB::beginTransaction();

      try { 

        $data->delete();

        \DB::commit();

        $message = '<div class="alert alert-success"> Project has been successfully deleted </div>';

        return response()->json($message);

      } catch (QueryException $e) {

        \DB::rollback();

        abort(500, $e->getMessage());

      }

    }


}
