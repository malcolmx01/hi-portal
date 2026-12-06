<?php

namespace App\Services;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Carbon;
use Illuminate\Http\Request;


class RoleService
{

	public function __construct(Role $role, Permission $permission)
	{
    $this->role = $role;
    $this->permission = $permission;
   
	}


  public function getAllRole()
  {
     return $this->role->all();
  }

  public function getAllPermission()
  {
     return $this->permission->all();
  }

  public function getRoleById($id)
  {
    return $this->role->findOrFail($id);
  }

  public function getPermissionById($id)
  {
    return $this->permission->findOrFail($id);
  }

  public function createRole($request)
  {

    $attributes = [
      'name' => $request->name,
      'display_name' => $request->display_name,
      'description' => $request->description,
      'isactive' => 1,
      'created_at' => Carbon::now(),
      'updated_at' => Carbon::now()
    ];

    return $this->role::insertGetId($attributes);
    
  }

  public function updateRole($request, $id)
  {
    $attributes = [
      'name' => $request->name,
      'display_name' => $request->display_name,
      'description' => $request->description,
      'isactive' => 1,
      'updated_at' => Carbon::now()
    ];
    
    $this->role->find($id)->update($attributes);
      
  }

  public function roleSyncPermission($id, $permission, $status=false)
  {

     if (isset($permission)) {

         $this->role->find($id)->permissions()->sync($permission, $status);

      }else {
         $this->role->find($id)->permissions()->sync(array());
      }
  }

  public function createPermission($request)
  {

    $attributes = [
      'name' => $request->name,
      'display_name' => $request->display_name,
      'description' => $request->description,
      'created_at' => Carbon::now(),
      'updated_at' => Carbon::now()
    ];

    return $this->permission::insert($attributes);
    
  }

  public function updatePermission($request, $id)
  {
    $attributes = [
      'name' => $request->name,
      'display_name' => $request->display_name,
      'description' => $request->description,
      'updated_at' => Carbon::now()
    ];
    
    $this->permission->find($id)->update($attributes);
      
  }

  

}


