<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\GateService;
use App\Services\RoleService;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;




class PermissionController extends Controller
{
    
    public function __construct(GateService $gateservice, RoleService $roleservice)
    {
        $this->middleware('role:superadministrator');

        $this->gateservice = $gateservice;
        $this->roleservice = $roleservice;

    }

    public function index(Request $request)
    {
      session(['side-nav' => 'nav-permission']);

      if($request->ajax())
      {
        $permission = $this->roleservice->getAllPermission();
        return DataTables::of($permission)
                 ->editColumn('created_at', function($permission) {
                              return date('Y-m-d', strtotime($permission->created_at));
                            })
                ->addColumn('action', function($permission) {
                  return view('user.permission.action', compact('permission'));
                })
                ->make(true);
      }

      return view('user.permission.index');
    }


    public function store(Request $request)
    {

        \DB::beginTransaction();

        try {

           $id = $this->roleservice->createPermission($request);


            \DB::commit();


            $message = '<div class="alert alert-success"> Record has been successfully added </div>';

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
        $data = $this->roleservice->getPermissionById($id);
        return response()->json(['result' => $data]);

      }
    }


    public function update(Request $request)
    {
      \DB::beginTransaction();

        try { 

        $this->roleservice->updatePermission($request, $request->hidden_id);


        \DB::commit();

          $message = '<div class="alert alert-success"> Record has been successfully updated </div>';

          return response()->json($message);

        } catch (QueryException $e) {

            \DB::rollback();

                 abort(500, $e->getMessage());

        }
    }

    public function destroy($id)
    {
      $data = $this->roleservice->getPermissionById($id);

      \DB::beginTransaction();

      try { 

        $data->delete();

        \DB::commit();

        $message = '<div class="alert alert-success"> Record has been successfully deleted </div>';

        return response()->json($message);

      } catch (QueryException $e) {

        \DB::rollback();

        abort(500, $e->getMessage());

      }

    }


}
