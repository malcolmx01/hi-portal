<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\GateService;
use App\Services\RoleService;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;




class RoleController extends Controller
{
    
    public function __construct(GateService $gateservice, RoleService $roleservice)
    {
        $this->middleware('role:superadministrator');

        $this->gateservice = $gateservice;
        $this->roleservice = $roleservice;

    }

    public function index(Request $request)
    {
      session(['side-nav' => 'nav-role']);

      $permissions = $this->roleservice->getAllPermission();

      if($request->ajax())
      {
        $role = $this->roleservice->getAllRole();
        return DataTables::of($role)
                ->addColumn('permission', function($role) {
                  return view('user.role.permission', compact('role'));
                })
                 ->editColumn('created_at', function($role) {
                              return date('Y-m-d', strtotime($role->created_at));
                            })
                ->addColumn('action', function($role) {
                  return view('user.role.action', compact('role'));
                })
                ->make(true);
      }

      return view('user.role.index', compact('permissions'));
    }


    public function store(Request $request)
    {

        \DB::beginTransaction();

        try {

           $id = $this->roleservice->createRole($request);

           $this->roleservice->roleSyncPermission($id, $request->permission);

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
        $data = $this->roleservice->getRoleById($id);
        $permissions = $data->permissions->pluck('id');
        return response()->json(['result' => $data, 'permission' => $permissions]);

      }
    }


    public function update(Request $request)
    {
      \DB::beginTransaction();

        try { 

        $this->roleservice->updateRole($request, $request->hidden_id);

        $this->roleservice->roleSyncPermission($request->hidden_id, $request->permission, true);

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
      $data = $this->roleservice->getRoleById($id);

      \DB::beginTransaction();

      try { 
        
        $data->permissions()->detach();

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
