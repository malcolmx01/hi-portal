<?php

namespace App\Http\Controllers;


use App\Http\Requests\DeactivateUserRequest;
use App\Services\UserService;
use App\Models\User;
use Auth;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Mail;
use Validator;
use Yajra\DataTables\DataTables;
use Hashids;


class UserController extends Controller
{
  public function __construct(UserService $userservice)
  {
      $this->userservice = $userservice;
  }

  public function index(Request $request)
  {
    session()->forget('search_query');
    session(['side-nav' => 'nav-user']);
    if($request->ajax())
    {
      $start = $request->input('start');
      $length = $request->input('length');

      $user = $this->userservice->index($start, $length);
      $count = $this->userservice->countAll();
      return DataTables::of($user)
            ->addColumn('full_name', function($user) {
                      return ucwords($user->full_name);
                    })
            ->addColumn('project', function($user) {
                      return $user->project->name;
                    })
            ->addColumn('supervisor', function($user) {
                      return ucwords($user->sups->full_name);
                    })
            ->addColumn('roles', function($user) {
                    return view('user.role', compact('user'));
                  })
            ->editColumn('created_at', function($user) {
                      return $user->createdAt();
                    })
            ->addColumn('action', function($user) {
              return view('user.action', compact('user'));
            })
            ->setTotalRecords($count)
            ->skipPaging()
            ->make(true);
    }
    
    return view('user.index');
  }

  public function create()
  {

    $roles = $this->userservice->getAllRoles();
    $projects = $this->userservice->getActiveStatusProjects();
    $supervisors = $this->userservice->getActiveSupervisor();
    
    return view('user.create', compact('roles','projects','supervisors'));

  }

  public function store(Request $request)
  {
      $password = $request->password;

      if($this->userservice->checkIfEmailExist($request->email)){

        return redirect()->back()->with('error', 'Email already exist');
      }

      \DB::beginTransaction();

      try {

         $user_id =  $this->userservice->createUser($request);

          $this->userservice->userSyncRole($user_id, $request->role);

          \DB::commit();

          if($request->has('notify_user')) {

            $this->userservice->notifyUserCredentials($user_id, $password);

          }

          flash('User account has been successfully created')->success();

          return redirect()->route('user.index');

      } catch (\Exception $e) {
          \DB::rollback();

          abort(403, $e->getMessage());
      }
  }

  public function edit($id)
  {   
    $id =  $id ? (isset(Hashids::decode($id)[0]) ? Hashids::decode($id)[0] : null) : null;

    $user = $this->userservice->getUserById($id);

    $roles = $this->userservice->getAllRoles();
    $projects = $this->userservice->getActiveProjects();
    $supervisors = $this->userservice->getActiveSupervisor();

    return view('user.edit', compact('user', 'roles', 'projects','supervisors'));
  }

  public function update(Request $request, $id)
  {

      $password = $request->password;

      $user = $this->userservice->getUserById($id);

      if($request->email != $user->email){

        if($this->userservice->checkIfEmailExist($request->email)){

          return redirect()->back()->with('error', 'Email already exist');

        }
      } 
     
      \DB::beginTransaction();

      try {
        
          $this->userservice->updateUser($id, $request);

          $this->userservice->userSyncRoleById($id, $request->role);

          \DB::commit();

          flash('User account has been updated successfully')->success();

          return redirect()->back();

      } catch (\Exception $e) {
          \DB::rollback();

          abort(403, $e->getMessage());
      }
  }

  public function deactivate(DeactivateUserRequest $request)
    {
        \DB::beginTransaction();
        try {

            $this->userservice->deactivateUser($request->user_id);

            \DB::commit();

            flash('User account has been deactivated successfully')->success();

            return redirect()->back();

        } catch (\Exception $e) {
            \DB::rollback();

            abort(403, $e->getMessage());
        }
    }

     public function activate(DeactivateUserRequest $request)
    {

        \DB::beginTransaction();

        try {

            $this->userservice->activateUser($request->user_id);

            \DB::commit();

            flash('User account has been activated successfully')->success();

            return redirect()->back();

        } catch (\Exception $e) {
            \DB::rollback();

            abort(403, $e->getMessage());
        }
    }

    public function destroy($id)
    {
        \DB::beginTransaction();

        try {

         $this->userservice->deleteUser($id);

         \DB::commit();

         flash("User's record has been successfully deleted.")->success();

         return redirect()->back();

        } catch (QueryException $e) {
            \DB::rollback();

            abort(500, $e->getMessage());
        }
    }


    public function restore($id)
    {
      $this->userservice->restoreUser($id);

      flash("User's record has been successfully restored.")->success();

      return redirect()->back();
    }

   
}
