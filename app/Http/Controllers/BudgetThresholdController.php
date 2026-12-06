<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\BudgetThreshold;
use App\Models\User;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;




class BudgetThresholdController extends Controller
{
    
    public function __construct(BudgetThreshold $budgetthreshold)
    {
        $this->budgetthreshold = $budgetthreshold;
    }

    public function index(Request $request)
    {
      session(['side-nav' => 'nav-budget-threshold']);

      $personnel = User::issupervisor()->get();

      if($request->ajax())
      {
        $budget = $this->budgetthreshold->all();

        return DataTables::of($budget)
                ->addColumn('personnel', function($budget) {
                      return $budget->user->full_name;
                    })
                ->addColumn('position', function($budget) {
                      return $budget->user->position;
                    })
                ->addColumn('action', function($budget) {
                  return view('setting.budget-threshold.action', compact('budget'));
                })
                ->make(true);
      }

      return view('setting.budget-threshold.index', compact('personnel'));
    }


    public function store(Request $request)
    {

        $data = $this->budgetthreshold->where('user_id',$request->personnel)->first();


        if($data) {
          $message = '<div class="alert alert-danger"> Budget threshold for this personnel already added. </div>';
          return response()->json($message);
        }

        \DB::beginTransaction();

        try {

            $this->budgetthreshold->insert(['user_id' => $request->personnel,'budget' => $request->budget]);

            \DB::commit();


            $message = '<div class="alert alert-success"> Budget threshold has been successfully added </div>';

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
        $data = $this->budgetthreshold->findOrFail($id);
        $personnel = $data->user->id;
        return response()->json(['result' => $data, 'personnel' => $personnel]);

      }
    }


    public function update(Request $request)
    {
      \DB::beginTransaction();

        try { 

          $this->budgetthreshold->find($request->hidden_id)->update(['budget' => $request->budget]);

        \DB::commit();

          $message = '<div class="alert alert-success"> Budget threshold has been successfully updated </div>';

          return response()->json($message);

        } catch (QueryException $e) {

            \DB::rollback();

                 abort(500, $e->getMessage());

        }
    }

    public function destroy($id)
    {

      $data = $this->budgetthreshold->findOrFail($id);

      \DB::beginTransaction();

      try { 

        $data->delete();

        \DB::commit();

        $message = '<div class="alert alert-success"> Budget threshold has been successfully deleted </div>';

        return response()->json($message);

      } catch (QueryException $e) {

        \DB::rollback();

        abort(500, $e->getMessage());

      }

    }


}
