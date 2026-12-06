<?php

namespace App\Services;

use App\Models\Project;
use App\Models\Role;
use App\Models\User;
use App\Notifications\User\EmailCredentialsQueued;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;


class UserService
{

	public function __construct(User $user, Role $role, Project $project)
	{
    $this->user = $user;
    $this->role = $role;
    $this->project = $project;

	}

  public function index($start, $length)
  {
     return $this->user->with('roles','project')->withTrashed()->orderBy('created_at', 'desc')->offset($start)->limit($length)->get();
  }


  public function countAll()
  {
    return $this->user->withTrashed()->toBase()->count();
  }

  public function getAllRoles()
  {
    return $this->role->all();
  }

  public function getActiveProjects()
  {
    return $this->project->isactive()->get();
  }

  public function getActiveStatusProjects()
  {
    return $this->project->activestatus()->get();
  }

  public function getActiveSupervisor()
  {
    return $this->user->isactive()->issupervisor()->get();
  }

  public function checkIfEmailExist($email)
  {
    return $this->user->where('email',$email)->first();
  }


  public function createUser($request)
  {
    $attributes = [
      "uuid" => $this->user->generateUuid(),
      "first_name" => mb_strtoupper($request->first_name, 'UTF-8'),
      "middle_name" => mb_strtoupper($request->middle_name, 'UTF-8'),
      "last_name" => mb_strtoupper($request->last_name, 'UTF-8'),
      "extension_name" => mb_strtoupper($request->extension_name, 'UTF-8'),
      "position" => mb_strtoupper($request->position, 'UTF-8'),
      "password" => Hash::make($request->password),
      "email" => $request->email,
      "project_id" => $request->project_id,
      "sups_id" =>  $request->supervisor,
      "issupervisor" =>  $request->issupervisor,
      "created_at" => Carbon::now(),
      "updated_at" => Carbon::now(),
    ];

    return $this->user->insertGetId($attributes);

  }

  public function userSyncRole($id, $role)
  {

   if (isset($role)) {

       $this->user->find($id)->roles()->sync($role, false);

    }else {
       $this->user->find($id)->roles()->sync(array());
    }
  }

  public function userSyncRoleById($id, $role)
  {
   if (isset($role)) {

       $this->user->find($id)->roles()->sync($role, true);

    }else {
       $this->user->find($id)->roles()->sync(array());
    }
  }


  public function getUserById($id)
  {
    return $this->user->findOrFail($id);
  }

  public function updateUser($id, $request)
  {
    $user = $this->user->find($id);

    $attributes = [
      "first_name" => mb_strtoupper($request->first_name, 'UTF-8'),
      "middle_name" => mb_strtoupper($request->middle_name, 'UTF-8'),
      "last_name" => mb_strtoupper($request->last_name, 'UTF-8'),
      "extension_name" => mb_strtoupper($request->extension_name, 'UTF-8'),
      "position" => mb_strtoupper($request->position, 'UTF-8'),
      "password" => $request->password == null ? $user->password : Hash::make($request->password),
      "email" => $request->email,
      "project_id" => $request->project_id,
      "sups_id" =>  $request->supervisor,
      "issupervisor" =>  $request->issupervisor,
      "updated_at" => Carbon::now(),
    ];

     return $this->user->find($id)->update($attributes);
  }

  public function notifyUserCredentials($id, $password)
  {
    $user = $this->user->find($id);
    if($user){
      $user->notify(new EmailCredentialsQueued($password));
    }
    
  }

  //delete user
  
  public function deleteUser($id)
  {
    $user = $this->findWithTrash($id);

    if($user->trashed())
    {
      $this->forceDeleteUser($id, $user);
    }else{
      $this->softDeleteUser($id);
    }

  }

  public function softDeleteUser($id)
  {
    $this->user->find($id)->delete();
  }

  public function forceDeleteUser($id, $user)
  {
    $this->user->withTrashed()->find($id)->forceDelete();

    $this->userDetach($id, $user);
  }

  public function userDetach($id, $user)
  {
    $user->roles()->detach();
  }

  public function restoreUser($id)
  {
    return $this->user->withTrashed()->find($id)->restore();
  }

  public function findWithTrash($id)
  {
    return $this->user->withTrashed()->find($id);
  }


}


