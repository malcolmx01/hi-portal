<?php

namespace App\Http\Controllers;

use App\Models\ActivityCategory;
use App\Models\Barangay;
use App\Models\City;
use App\Models\ProjectActivity;
use App\Models\ProjectOutput;
use App\Models\Province;
use Illuminate\Http\Request;

class AjaxController extends Controller
{
  public function __construct()
  {
    
  }

  public function getCities(Request $request)
  {

   $results = City::where("ref_province_id", $request->id)->orderBy('name','asc')->get();
    
    $output = '<option value="">Select city/municipality</option>';

    foreach($results as $result){

      $output .= '<option value='.$result->id.'>'.$result->name.'</option>';
    }

    return response()->json($output);
  }

  public function getProvinces(Request $request)
  {

   $results = Province::where("region_id", $request->id)->orderBy('name','asc')->get();
    
    $output = '<option value="">Select province</option>';

    foreach($results as $result){

      $output .= '<option value='.$result->id.'>'.$result->name.'</option>';
    }

    return response()->json($output);
  }

  public function getParticipantProvinces(Request $request)
  {

   $results = Province::where("region_id", $request->id)->whereHas('participants', function ($query) {
                        $query->where('province_id','!=',null);
                    })->orderBy('name','asc')->get();
    
    $output = '<option value="">Select province</option>';

    foreach($results as $result){

      $output .= '<option value='.$result->id.'>'.$result->name.'</option>';
    }

    return response()->json($output);
  }

  public function getParticipantCities(Request $request)
  {

   $results = City::where("province_id", $request->id)->whereHas('participants', function ($query) {
                        $query->where('city_id','!=',null);
                    })->orderBy('name','asc')->get();
    
    $output = '<option value="">Select city/municipality</option>';

    foreach($results as $result){

      $output .= '<option value='.$result->id.'>'.$result->name.'</option>';
    }

    return response()->json($output);
  }

  public function getBarangays(Request $request)
  {

   $results = Barangay::where("city_id", $request->id)->orderBy('name','asc')->get();
    
    $output = '<option value="">Select barangay</option>';

    foreach($results as $result){

      $output .= '<option value='.$result->id.'>'.$result->name.'</option>';
    }

    return response()->json($output);
  }

  public function getParticipantBarangays(Request $request)
  {

   $results = Barangay::where("city_id", $request->id)->whereHas('participants', function ($query) {
                        $query->where('barangay_id','!=',null);
                    })->orderBy('name','asc')->get();
    
    $output = '<option value="">Select barangay</option>';

    foreach($results as $result){

      $output .= '<option value='.$result->id.'>'.$result->name.'</option>';
    }

    return response()->json($output);
  }

  public function getExpectedPaxForm(Request $request)
  {
    $output = '<tr id="expectedPaxContainer'.$request->counter.'">
                <th>
                  <input type="text" class="form-control" name="expectedPax['.$request->counter.'][office]" placeholder="Office Name">
                </th>
                <td>
                  <input type="text" class="form-control calculate-pax" name="expectedPax['.$request->counter.'][female]" id="female'.$request->counter.'" data-item_no="'.$request->counter.'" value="0"  min="0">
                </td>
                <td>
                  <input type="text" class="form-control calculate-pax" name="expectedPax['.$request->counter.'][male]" id="male'.$request->counter.'" data-item_no="'.$request->counter.'" value="0" min="0">
                </td>
                <td>
                  <input type="text" class="form-control" name="expectedPax['.$request->counter.'][total_pax]" id="total_pax'.$request->counter.'" readonly>
                </td>
                <td style="width:2px">
                  <div class="btn-group btn-group-sm">
                    <button type="button" value="expectedPaxContainer'.$request->counter.'" class="btn btn-danger btnClose" aria-label="Close">
                      <span aria-hidden="true"><i class="fas fa-trash"></i></span>
                    </button>
                  </div>
                </td>
              </tr>';
    return response()->json($output);
  }

  public function getActualPaxForm(Request $request)
  {
    $output = '<tr id="expectedPaxContainer'.$request->counter.'">
                <th>
                  <input type="text" class="form-control" name="expectedPax['.$request->counter.'][office]" placeholder="Office Name">
                </th>
                <td>
                  <input type="text" class="form-control calculate-pax" name="expectedPax['.$request->counter.'][female]" id="female'.$request->counter.'" data-item_no="'.$request->counter.'" value="0" readonly>
                </td>
                <td>
                  <input type="text" class="form-control calculate-pax" name="expectedPax['.$request->counter.'][male]" id="male'.$request->counter.'" data-item_no="'.$request->counter.'" value="0" readonly>
                </td>
                <td>
                  <input type="text" class="form-control" name="expectedPax['.$request->counter.'][total_pax]" id="total_pax'.$request->counter.'" value="0" readonly>
                </td>
                <td>
                  <input type="text" class="form-control calculate-pax" name="expectedPax['.$request->counter.'][actual_female]" id="female'.$request->counter.'actual" data-item_no="'.$request->counter.'actual" value="0" min="0">
                </td>
                <td>
                  <input type="text" class="form-control calculate-pax" name="expectedPax['.$request->counter.'][actual_male]" id="male'.$request->counter.'actual" data-item_no="'.$request->counter.'actual" value="0" min="0">
                </td>
                <td>
                  <input type="text" class="form-control" name="expectedPax['.$request->counter.'][actual_total_pax]" id="total_pax'.$request->counter.'actual" value="0" readonly>
                </td>
                <td style="width:2px">
                  <div class="btn-group btn-group-sm">
                    <button type="button" value="expectedPaxContainer'.$request->counter.'" class="btn btn-danger btnClose" aria-label="Close">
                      <span aria-hidden="true"><i class="fas fa-trash"></i></span>
                    </button>
                  </div>
                </td>
              </tr>';
    return response()->json($output);
  }

  public function getSubActivityForm(Request $request)
  {
    $output = '<tr id="subActivityContainer'.$request->counter.'">
                <td>
                  <input type="text" class="form-control daterange" name="subActivity['.$request->counter.'][date]">
                </td>
                <td width="200px">
                  <div class="input-group date timepicker" id="timepicker'.$request->counter.'" data-target-input="nearest">
                    <input type="text" class="form-control  datetimepicker-input" name="subActivity['.$request->counter.'][time] data-target="#timepicker'.$request->counter.'"/>
                    <div class="input-group-append" data-target="#timepicker'.$request->counter.'" data-toggle="datetimepicker">
                        <div class="input-group-text"><i class="far fa-clock"></i></div>
                    </div>
                  </div>
                </td>
                <td>
                  <textarea class="form-control" name="subActivity['.$request->counter.'][sub_activity]" row="2"></textarea>
                </td>
                <td>
                  <textarea class="form-control" name="subActivity['.$request->counter.'][methodology]" row="2"></textarea>
                </td>
                <td>
                  <textarea class="form-control" name="subActivity['.$request->counter.'][resources]" row="2"></textarea>
                </td>
                <td>
                <textarea class="form-control" name="subActivity['.$request->counter.'][center]" row="2"></textarea>
                </td>
                <td style="width:2px">
                  <div class="btn-group btn-group-sm">
                    <button type="button" value="subActivityContainer'.$request->counter.'" class="btn btn-danger btnClose" aria-label="Close">
                      <span aria-hidden="true"><i class="fas fa-trash"></i></span>
                    </button>
                  </div>
                </td>
              </tr>';
    return response()->json($output);
  }

  public function getMelplanForm(Request $request)
  {
    $output = '<tr id="melplan'.$request->counter.'">
                <td>
                  <select class="form-control" name="melplan['.$request->counter.'][stage]">
                    <option value="">Select stage</option>
                    <option value="pre">Before</option>
                    <option value="during">During</option>
                    <option value="post">After</option>
                  </select>
                </td>
                <td>
                  <textarea class="form-control" name="melplan['.$request->counter.'][activity]" row="2"></textarea>
                </td>
                <td>
                  <input type="date" class="form-control" name="melplan['.$request->counter.'][target_date]">
                </td>
                <td>
                  <input type="text" class="form-control" name="melplan['.$request->counter.'][accountable]">
                </td>
                <td>
                  <input type="text" class="form-control" name="melplan['.$request->counter.'][responsible]">
                </td>
                <td>
                  <input type="text" class="form-control" name="melplan['.$request->counter.'][contributor]">
                </td>
                <td>
                  <input type="text" class="form-control" name="melplan['.$request->counter.'][informed]">
                </td>
                <td style="width:2px">
                  <div class="btn-group btn-group-sm">
                    <button type="button" value="melplan'.$request->counter.'" class="btn btn-danger btnClose" aria-label="Close">
                      <span aria-hidden="true"><i class="fas fa-trash"></i></span>
                    </button>
                  </div>
                </td>
              </tr>';
    return response()->json($output);
  }

  public function getBudgetItemForm(Request $request)
  {
    $output = '<tr id="budgetItems'.$request->counter.'">
                <td>
                  <input type="text" class="form-control" name="budgetItems['.$request->counter.'][item]">
                </td>
                <td>
                  <input type="text" class="form-control budgetItems" name="budgetItems['.$request->counter.'][unit_cost]" min="0" value="0" id="unitcost_'.$request->counter.'">
                </td>
                <td>
                  <input type="text"class="form-control budgetItems" name="budgetItems['.$request->counter.'][qty]" min="0" value="0" id="qty_'.$request->counter.'">
                </td>
                <td>
                  <input type="text"class="form-control" name="budgetItems['.$request->counter.'][unit]">
                </td>
                <td>
                  <input type="text" class="form-control budgetItems" name="budgetItems['.$request->counter.'][days]" min="0" value="0" id="days_'.$request->counter.'">
                </td>
                <td>
                  <input type="text" class="form-control" name="budgetItems['.$request->counter.'][total]" value="0" id="total'.$request->counter.'" readonly>
                </td>
                <td>
                  <input type="text" class="form-control" name="budgetItems['.$request->counter.'][job]" placeholder="###_###">
                </td>
                <td>
                  <input type="text" class="form-control" name="budgetItems['.$request->counter.'][task]" placeholder="####">
                </td>
                <td>
                  <input type="text" class="form-control" name="budgetItems['.$request->counter.'][site]" placeholder="####">
                </td>
                <td>
                  <input type="text" class="form-control" name="budgetItems['.$request->counter.'][funding]" placeholder="####_###">
                </td>
                <td>
                  <input type="text" class="form-control" name="budgetItems['.$request->counter.'][funding_line]" placeholder="#.#">
                </td>
                <td style="width:2px">
                  <div class="btn-group btn-group-sm">
                    <button type="button" value="budgetItems'.$request->counter.'" class="btn btn-danger btnClose" aria-label="Close">
                      <span aria-hidden="true"><i class="fas fa-trash"></i></span>
                    </button>
                  </div>
                </td>
              </tr>';
    return response()->json($output);
  }

  public function getAnnexForm(Request $request)
  {
    $output = '<tr id="annexContainer'.$request->counter.'">
                <td>
                  <input type="text" class="form-control" name="annex['.$request->counter.'][document_title]" placeholder="Document name">
                </th>
                <td>
                  <input type="text" class="form-control" name="annex['.$request->counter.'][link]">
                </td>
                <td style="width:2px">
                  <div class="btn-group btn-group-sm">
                    <button type="button" value="annexContainer'.$request->counter.'" class="btn btn-danger btnClose" aria-label="Close">
                      <span aria-hidden="true"><i class="fas fa-trash"></i></span>
                    </button>
                  </div>
                </td>
              </tr>';
    return response()->json($output);
  }

  public function getChallengesForm(Request $request)
  {
    $output = '<tr id="challengesContainer'.$request->counter.'">
                <td>
                  <textarea class="form-control" name="challenges['.$request->counter.'][challenges]"></textarea>
                </td>
                <td>
                  <textarea class="form-control" name="challenges['.$request->counter.'][actions_taken]"></textarea>
                </td>
                <td>
                  <textarea class="form-control" name="challenges['.$request->counter.'][recommendations]"></textarea>
                </td>
                <td style="width:2px">
                  <div class="btn-group btn-group-sm">
                    <button type="button" value="challengesContainer'.$request->counter.'" class="btn btn-danger btnClose" aria-label="Close">
                      <span aria-hidden="true"><i class="fas fa-trash"></i></span>
                    </button>
                  </div>
                </td>
              </tr>';
    return response()->json($output);
  }

  public function getPhotoForm(Request $request)
  {
    $output = '<tr id="photoContainer'.$request->counter.'">
                <td>
                  <textarea class="form-control" name="photo['.$request->counter.'][caption]"></textarea>
                </td>
                <td>
                  <input type="text" class="form-control" name="photo['.$request->counter.'][link]">
                </td>
                <td style="width:2px">
                  <div class="btn-group btn-group-sm">
                    <button type="button" value="photoContainer'.$request->counter.'" class="btn btn-danger btnClose" aria-label="Close">
                      <span aria-hidden="true"><i class="fas fa-trash"></i></span>
                    </button>
                  </div>
                </td>
              </tr>';
    return response()->json($output);
  }

  public function getProjectOutput(Request $request)
  {  
    if(!$request->id){
      $output = [];
      return json_encode($output);
    }

    $results = ProjectOutput::whereIn('project_id',[$request->id,5])->get();

    $output = '<option value="">Select output</option>';

    foreach($results as $result){

      $output .= '<option value='.$result->id.'>'.$result->name.'</option>';
    }

    return response()->json($output);
  }

  public function getProjectActivity(Request $request)
  {  
    if(!$request->id){
      $output = [];
      return json_encode($output);
    }

    $results = ProjectOutput::whereIn('id',$request->id)->orWhere('project_id',5)->get();

    $output = '';

    foreach($results as $result) {
      $secondOutput = '';

      foreach ($result->activities as $activity) {
         $secondOutput .= '<option value="'.$activity->id.'">'.$activity->name.'</option>';

      }

        $output .= '<optgroup label="'.$result->output_code.'">'.$secondOutput.'</optgroup>';

    }   

    return response()->json($output);
  }

  public function getActivitySector(Request $request)
  {  
    if(!$request->id){
      $output = [];
      return json_encode($output);
    }

    $results = ActivityCategory::whereIn('id',$request->id)->get();

    $output = '';

    foreach($results as $result) {
      $secondOutput = '';

      foreach ($result->sectors as $sector) {
         $secondOutput .= '<option value="'.$sector->id.'">'.$sector->name.'</option>';

      }

        $output .= '<optgroup label="'.$result->name.'">'.$secondOutput.'</optgroup>';

    }   

    return response()->json($output);
  }
   
}