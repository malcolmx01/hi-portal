<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\ActivityCategory;
use App\Models\User;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;




class ActivityCategoryController extends Controller
{
    
    public function __construct(ActivityCategory $activitycategory)
    {
        $this->activitycategory = $activitycategory;
    }

    public function index(Request $request)
    {
      session(['side-nav' => 'nav-activity-category']);

      $reviewers = User::whereHas('roles', function($q){
                            $q->where('name','ad-reviewer');
                        })->get();

      if($request->ajax())
      {
        $category = $this->activitycategory->all();

        return DataTables::of($category)
                ->addColumn('reviewers', function($category) {
                      return implode(", ", $category->reviewers->pluck('full_name')->toArray());
                    })
                ->addColumn('action', function($category) {
                  return view('setting.activity-category.action', compact('category'));
                })
                ->make(true);
      }

      return view('setting.activity-category.index', compact('reviewers'));
    }


    public function store(Request $request)
    {

        \DB::beginTransaction();

        try {

            $id = $this->activitycategory->insertGetId(['name' => $request->name]);

            $this->activitycategory->find($id)->reviewers()->sync($request->reviewer, false);

            \DB::commit();


            $message = '<div class="alert alert-success"> Category has been successfully added </div>';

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
        $data = $this->activitycategory->findOrFail($id);
        $reviewers = $data->reviewers->pluck('id');
        return response()->json(['result' => $data, 'reviewer' => $reviewers]);

      }
    }


    public function update(Request $request)
    {
      \DB::beginTransaction();

        try { 

          $this->activitycategory->find($request->hidden_id)->update(['name' => $request->name]);
          $this->activitycategory->find($request->hidden_id)->reviewers()->sync($request->reviewer, true);

        \DB::commit();

          $message = '<div class="alert alert-success"> Category has been successfully updated </div>';

          return response()->json($message);

        } catch (QueryException $e) {

            \DB::rollback();

                 abort(500, $e->getMessage());

        }
    }

    public function destroy($id)
    {

      $data = $this->activitycategory->findOrFail($id);

      \DB::beginTransaction();

      try { 

        $data->reviewers()->detach();

        $data->delete();

        \DB::commit();

        $message = '<div class="alert alert-success"> Category has been successfully deleted </div>';

        return response()->json($message);

      } catch (QueryException $e) {

        \DB::rollback();

        abort(500, $e->getMessage());

      }

    }


}
