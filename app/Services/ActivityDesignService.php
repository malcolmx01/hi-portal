<?php

namespace App\Services;

use App\Models\ActionActivityDesign;
use App\Models\ActivityDesign;
use App\Models\ActivityDesignAnnex;
use App\Models\ActivityDesignBudget;
use App\Models\ActivityDesignCategory;
use App\Models\ActivityDesignMelplan;
use App\Models\ActivityDesignParticipant;
use App\Models\ActivityDesignReviewer;
use App\Models\ActivityDesignSubactivity;
use App\Models\Project;
use App\Models\User;
use Arr;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Purifier;

class ActivityDesignService
{

	public function __construct(ActivityDesign $activitydesign, ActivityDesignParticipant $participant, ActivityDesignSubactivity $subactivity, ActivityDesignMelplan $melplan,  ActivityDesignAnnex $annex, ActionActivityDesign $action, ActivityDesignCategory $activitydesigncategory, ActivityDesignReviewer $reviewers, ActivityDesignBudget $budgetitems)
	{

    $this->activitydesign = $activitydesign;
    $this->participant = $participant;
    $this->subactivity = $subactivity;
    $this->melplan = $melplan;
    $this->annex = $annex;
    $this->action = $action;
    $this->activitydesigncategory = $activitydesigncategory;
    $this->reviewers = $reviewers;
    $this->budgetitems = $budgetitems;
	}


  public function getByRole($start,$length,$search)
  {

    if(auth()->user()->hasRole('superadministrator')) {

      return $this->getAll($start,$length,$search);

    } else if(auth()->user()->hasRole('meal-manager')) {

      return $this->getNotActive($start,$length,$search);

    } else {

      return $this->getByUserId($start,$length,$search);

    }

  }

  public function getApprovedByRole($start,$length,$search)
  {

    if(auth()->user()->hasRole('superadministrator|meal-manager|meal-officer|budget-approver|activity-viewer')) {

      return $this->getAllApproved($start,$length,$search);

    } else if(auth()->user()->hasRole('ad-reviewer')) {

      return $this->getApprovedByReviewerId($start,$length,$search);

    } else {

      return $this->getApprovedByProjectId($start,$length,$search);

    }

  }


  public function getForReviewByRole($start,$length,$search)
  {

    if(auth()->user()->hasRole('superadministrator|meal-manager')) {

      return $this->getAllReview($start,$length,$search);

    } else {

      return $this->getforReview($start,$length,$search);

    }

  }

  public function getReviewedByRole($start,$length,$search)
  {

    if(auth()->user()->hasRole('superadministrator|meal-manager')) {

      return $this->getAllReviewed($start,$length,$search);

    } else {

      return $this->getReviewedByReviewerId($start,$length,$search);

    }

  }

  public function getContributedByRole($start,$length,$search)
  {

    if(auth()->user()->hasRole('superadministrator|meal-manager')) {

      return $this->getAllReview($start,$length,$search);

    } else {

      return $this->getByContributorId($start,$length,$search);

    }

  }


  public function getForApprovalByRole($start,$length,$search)
  {

    if(auth()->user()->hasRole('superadministrator|meal-manager')) {

      return $this->getAllForApproval($start,$length,$search);

    } else if(auth()->user()->hasRole('budget-approver')) {

      return $this->getForApprovalBudgetApprover($start,$length,$search);

    } else {

      return $this->getForApprovalByApprover($start,$length,$search);

    }

  }

  public function getAll($start,$length,$search)
  {
    $activitydesign = $this->activitydesign->with('project');
    $activitydesign = $this->whereSearch($activitydesign, $search);
    $activitydesign = $activitydesign->orderBy('id', 'desc')->offset($start)->limit($length)->get();
    return $activitydesign;
  }

  public function getAllReview($start,$length,$search)
  {
    $activitydesign = $this->activitydesign->with('project')->where('status','pending');
    $activitydesign = $this->whereSearch($activitydesign, $search);
    $activitydesign = $activitydesign->orderBy('id', 'desc')->offset($start)->limit($length)->get();
    return $activitydesign;
  }

  public function getByContributorId($start,$length,$search)
  {
    $activitydesign = $this->activitydesign->with('project')->where('status','!=','active')->whereHas('contributors', function ($query) {
             $query->whereIn('user_id', [auth()->user()->id]);
          });
    $activitydesign = $this->whereSearch($activitydesign, $search);
    $activitydesign = $activitydesign->orderBy('id', 'desc')->offset($start)->limit($length)->get();
    return $activitydesign;
  }

  public function getAllReviewed($start,$length,$search)
  {
    $activitydesign = $this->activitydesign->with('project')->where('status','reviewed');
    $activitydesign = $this->whereSearch($activitydesign, $search);
    $activitydesign = $activitydesign->orderBy('id', 'desc')->offset($start)->limit($length)->get();
    return $activitydesign;
  }

  public function getReviewedByReviewerId($start,$length,$search)
  {
    $activitydesign = $this->activitydesign->with('project')->whereIn('status',['reviewed','endorsed'])->whereHas('reviewers', function ($query) {
             $query->whereIn('user_id', [auth()->user()->id]);
          });
    $activitydesign = $this->whereSearch($activitydesign, $search);
    $activitydesign = $activitydesign->orderBy('id', 'desc')->offset($start)->limit($length)->get();
    return $activitydesign;
  }

  public function getByUserId($start,$length,$search)
  {
    $activitydesign = $this->activitydesign->with('project')->where('user_id',auth()->user()->id);
    $activitydesign = $this->whereSearch($activitydesign, $search);
    $activitydesign = $activitydesign->orderBy('id', 'desc')->offset($start)->limit($length)->get();
    return $activitydesign;
  }

  public function getNotActive($start,$length,$search)
  {
    $activitydesign = $this->activitydesign->with('project')->where('status','!=','active')->orWhere('user_id',auth()->user()->id);
    $activitydesign = $this->whereSearch($activitydesign, $search);
    $activitydesign = $activitydesign->orderBy('id', 'desc')->offset($start)->limit($length)->get();
    return $activitydesign;
  }

  public function getforReview($start,$length,$search)
  {
    $activitydesign = $this->activitydesign->with('project')->where('status','pending')->whereHas('reviewers', function ($query) {
             $query->whereIn('user_id', [auth()->user()->id]);
          });
    $activitydesign = $this->whereSearch($activitydesign, $search);
    $activitydesign = $activitydesign->orderBy('id', 'desc')->offset($start)->limit($length)->get();
    return $activitydesign;
  }

  public function getAllForApproval($start,$length,$search)
  {
    $activitydesign = $this->activitydesign->with('project')->whereIn('status',['pending','reviewed','endorsed']);
    $activitydesign = $this->whereSearch($activitydesign, $search);
    $activitydesign = $activitydesign->orderBy('id', 'desc')->offset($start)->limit($length)->get();
    return $activitydesign;
  }

  public function getForApprovalBudgetApprover($start,$length,$search)
  {
    $activitydesign = $this->activitydesign->with('project')->where('status','endorsed');
    $activitydesign = $this->whereSearch($activitydesign, $search);
    $activitydesign = $activitydesign->orderBy('id', 'desc')->offset($start)->limit($length)->get();
    return $activitydesign;
  }

  public function getForApprovalByApprover($start,$length,$search)
  {
    //Check Budget Approver
    if($this->checkBudgetHolderSupervisor()) {
      return $this->getForApprovalByBudgetHolder($start,$length,$search);
    } else {
      return $this->getForApprovalByUserId($start,$length,$search);
    }
  }

  public function getForApprovalByBudgetHolder($start,$length,$search)
  {
    $activitydesign = $this->activitydesign->with('project')->where('status','endorsed')
                      ->whereHas('supervisor', function ($query) {
                         $query->where('sups_id', auth()->user()->id);
                      });
    $activitydesign = $this->whereSearch($activitydesign, $search);
    $activitydesign = $activitydesign->orderBy('id', 'desc')->offset($start)->limit($length)->get();
    return $activitydesign;
  }

  public function getForApprovalByUserId($start,$length,$search)
  {
    $activitydesign = $this->activitydesign->with('project')->whereIn('status',['pending','reviewed','endorsed'])->where('sups_id',auth()->user()->id);
    $activitydesign = $this->whereSearch($activitydesign, $search);
    $activitydesign = $activitydesign->orderBy('id', 'desc')->offset($start)->limit($length)->get();
    return $activitydesign;
  }

  public function getAllApproved($start,$length,$search)
  {
    $activitydesign = $this->activitydesign->with('project')->where('status','approved');
    $activitydesign = $this->whereSearch($activitydesign, $search);
    $activitydesign = $activitydesign->orderBy('id', 'desc')->offset($start)->limit($length)->get();
    return $activitydesign;
  }

  public function getApprovedByReviewerId($start,$length,$search)
  {
    $activitydesign = $this->activitydesign->with('project')->where('status','approved')->whereHas('reviewers', function ($query) {
             $query->whereIn('user_id', [auth()->user()->id]);
          });
    $activitydesign = $this->whereSearch($activitydesign, $search);
    $activitydesign = $activitydesign->orderBy('id', 'desc')->offset($start)->limit($length)->get();
    return $activitydesign;
  }

  public function getApprovedByProjectId($start,$length,$search)
  {
    $activitydesign = $this->activitydesign->with('project')->where('status','approved')->where(function ($query) {
             $query->where('project_id',auth()->user()->project_id)->orWhere('user_id',auth()->user()->id);
          });
    $activitydesign = $this->whereSearch($activitydesign, $search);
    $activitydesign = $activitydesign->orderBy('id', 'desc')->offset($start)->limit($length)->get();
    return $activitydesign;
  }

  public function countByRole($search=null)
  {

    if(auth()->user()->hasRole('superadministrator')) {

      return $this->countAll($search);

    } else if(auth()->user()->hasRole('meal-manager')) {

      return $this->countNotActive($search);

    } else {

      return $this->countByUserId($search);

    }

  }


  public function countApprovedByRole($search=null)
  {

    if(auth()->user()->hasRole('superadministrator|meal-manager|meal-officer|budget-approver|activity-viewer')) {

      return $this->countAllApproved($search);

    } else if(auth()->user()->hasRole('ad-reviewer')) {

      return $this->countApproverByReviewerId($search);

    } else {

      return $this->countApprovedByProjectId($search);

    }

  }

  public function countForApprovalByRole($search=null)
  {

    if(auth()->user()->hasRole('superadministrator|meal-manager')) {

      return $this->countAllForApproval($search);

    } else if(auth()->user()->hasRole('budget-approver')) {

      return $this->countForApprovalBudgetApprover($search);

    } else {

      return $this->countForApprovalByApprover($search);

    }

  }

  public function countReviewedByRole($search=null)
  {

    if(auth()->user()->hasRole('superadministrator|meal-manager')) {

      return $this->countAllReviewed($search);

    } else {

      return $this->countReviewedByReviewerId($search);

    }

  }

  public function countContributedByRole($search=null)
  {

    if(auth()->user()->hasRole('superadministrator|meal-manager')) {

      return $this->countAllReview($search);

    } else {

      return $this->countByContributorId($search);

    }

  }

  public function countForReviewByRole($search=null)
  {

    if(auth()->user()->hasRole('superadministrator|meal-manager')) {

      return $this->countAllReview($search);

    } else {

      return $this->countForReview($search);

    }

  }

  public function countAll($search)
  {
    $activitydesign = $this->whereSearch($this->activitydesign, $search);
    return $activitydesign->toBase()->count();
  }

  public function countAllReview($search)
  {
    $activitydesign = $this->activitydesign->where('status','pending');
    $activitydesign = $this->whereSearch($this->activitydesign, $search);
    return $activitydesign->toBase()->count();
  }

  public function countByContributorId($search)
  {
    $activitydesign = $this->activitydesign->where('status','!=','active')->whereHas('contributors', function ($query) {
             $query->whereIn('user_id', [auth()->user()->id]);
             });
    $activitydesign = $this->whereSearch($this->activitydesign, $search);
    return $activitydesign->toBase()->count();
  }

  public function countAllReviewed($search)
  {
    $activitydesign = $this->activitydesign->where('status','reviewed');
    $activitydesign = $this->whereSearch($this->activitydesign, $search);
    return $activitydesign->toBase()->count();
  }

  public function countReviewedByReviewerId($search)
  {
    $activitydesign = $this->activitydesign->whereIn('status',['reviewed','endorsed'])->whereHas('reviewers', function ($query) {
             $query->whereIn('user_id', [auth()->user()->id]);
          });
    $activitydesign = $this->whereSearch($activitydesign, $search);
    return $activitydesign->toBase()->count();
  }

  public function countByUserProjectId($search)
  {
    $activitydesign = $this->activitydesign->where('project_id',auth()->user()->project_id)->orWhere('user_id',auth()->user()->id);
    $activitydesign = $this->whereSearch($activitydesign, $search);
    return $activitydesign->toBase()->count();
  }

  public function countByUserId($search)
  {
    $activitydesign = $this->activitydesign->where('user_id',auth()->user()->id);
    $activitydesign = $this->whereSearch($activitydesign, $search);
    return $activitydesign->toBase()->count();
  }

  public function countNotActive($search)
  {
    $activitydesign = $this->activitydesign->where('status','!=','active');
    $activitydesign = $this->whereSearch($activitydesign, $search);
    return $activitydesign->toBase()->count();
  }

  public function countForReview($search)
  {
    $activitydesign = $this->activitydesign->where('status','pending')->whereHas('reviewers', function ($query) {
             $query->whereIn('user_id', [auth()->user()->id]);
          });
    $activitydesign = $this->whereSearch($activitydesign, $search);
    return $activitydesign->toBase()->count();
  }

  public function countAllForApproval($search)
  {
    $activitydesign = $this->activitydesign->whereIn('status',['pending','reviewed','endorsed']);
    $activitydesign = $this->whereSearch($activitydesign, $search);
    return $activitydesign->toBase()->count();
  }

  public function countForApprovalBudgetApprover($search)
  {
    $activitydesign = $this->activitydesign->with('project')->where('status','endorsed');
    $activitydesign = $this->whereSearch($activitydesign, $search);
    return $activitydesign->toBase()->count();
  }

  public function countForApprovalByApprover($search)
  {
    if($this->checkBudgetHolderSupervisor()) {
      return $this->countForApprovalByBudgetHolder($search);
    } else {
      return $this->countForApprovalByUserId($search);
    }
  }

  public function countForApprovalByBudgetHolder($search)
  {
    $activitydesign = $this->activitydesign->where('status','endorsed')
                      ->whereHas('supervisor', function ($query) {
                         $query->where('sups_id', auth()->user()->id);
                      });
    $activitydesign = $this->whereSearch($activitydesign, $search);
    return $activitydesign->toBase()->count();
  }

  public function countForApprovalByUserId($search)
  {
    $activitydesign = $this->activitydesign->whereIn('status',['pending','reviewed','endorsed'])->where('sups_id',auth()->user()->id);
    $activitydesign = $this->whereSearch($activitydesign, $search);
    return $activitydesign->toBase()->count();
  }

  public function countAllApproved($search)
  {
    $activitydesign = $this->activitydesign->where('status','approved');
    $activitydesign = $this->whereSearch($activitydesign, $search);
    return $activitydesign->toBase()->count();
  }

  public function countApproverByReviewerId($search)
  {
    $activitydesign = $this->activitydesign->where('status','approved')->whereHas('reviewers', function ($query) {
             $query->whereIn('user_id', [auth()->user()->id]);
          });
    $activitydesign = $this->whereSearch($activitydesign, $search);
    return $activitydesign->toBase()->count();
  }

  public function countApprovedByProjectId($search)
  {
    $activitydesign = $this->activitydesign->where('status','approved')->where(function ($query) {
             $query->where('project_id',auth()->user()->project_id)->orWhere('user_id',auth()->user()->id);
          });
    $activitydesign = $this->whereSearch($activitydesign, $search);
    return $activitydesign->toBase()->count();
  }

  public function whereSearch($activitydesign, $search)
  {
    if (!empty($search)) {
      $activitydesign = $activitydesign->where(function ($q) use ($search) {
          $q->where('activity_code', 'LIKE',"%{$search}%")
        ->orWhere('activity_title', 'LIKE',"%{$search}%");
      });
    } 

    return $activitydesign;
  }


  public function createActivityDesign($request)
  {
    $user = auth()->user();
    $date = explode(' - ', $request->daterange);
    $start_date = $date[0] ?? null;
    $end_date = $date[1] ?? $start_date;
    $adproject = Project::find($request->project_id);
    $supervisor = $user->project_id!=1 ? $user->sups : $adproject->approver;
    $activity_code = $this->getActivityCode($request->project_id);
    $attributes = [
        "full_name" => mb_convert_case($user->full_name, MB_CASE_TITLE, "UTF-8"),
        'user_id'=> $user->id,
        'sups_id'=> $supervisor->id,
        'email' => $user->email,
        "sups_full_name" => mb_convert_case($supervisor->fullname, MB_CASE_TITLE, "UTF-8"),
        'sups_email' =>  $supervisor->email,
        'project_id' => $request->project_id,
        'emergency' => $request->emergency,
        'activity_title' => $request->activity_title,
        'start_date' => $start_date ? date('Y-m-d', strtotime($start_date)) : null,
        'end_date' => $end_date ? date('Y-m-d', strtotime($end_date)) : null,
        'activity_code' => $activity_code,
        'activity_type' => $request->activity_type,
        'location' => $request->location,
        'level' => $request->level,
        'region_id' => $request->level!='national' ? $request->region_id : null,
        'province_id' => ($request->level=='province' || $request->level=='city' || $request->level=='barangay') ? $request->province_id : null,
        'city_id' => ($request->level=='city' || $request->level=='barangay') ? $request->city_id : null,
        'barangay_id' => $request->level=='barangay' ? $request->barangay_id : null,
        'budget' => str_replace( ',', '', $request->budget),
        'pwd_female' => $request->pwd_female,
        'pwd_male' => $request->pwd_male,
        'rationale' => $request->rationale,
        'objectives' => $request->objectives,
        'expected_output' => $request->expected_output,
        'activity_agenda' => $request->activity_agenda,
        'materials' => $request->materials,
        'human_resources' => $request->human_resources,
        'logistical_need' => $request->logistical_need,
        'risk' => $request->risk,
        'mitigation_plan' => $request->mitigation_plan,
        'status' => $request->action=='submit' ? 'pending' : 'active',
        'submission_date' => $request->action=='submit' ? Carbon::now() : null,
        'created_at' => Carbon::now(),
        'updated_at' => Carbon::now(),
    ];

    return $this->activitydesign->insertGetId($attributes);
  }

  public function findLatestActivityDesign() 
  {
    return $this->activitydesign->whereYear('start_date',date('Y'))->orderBy('id','desc')->first();

  }

  public function getActivityCode($project_id)
  {
    $activity = $this->findLatestActivityDesign();
    $project = Project::where('id',$project_id)->first();
    if (!$activity) {
      $code = $project->short_name.'-'.date('Y').'-00001';
      
    }else{
      $activityCode = explode('-', $activity->activity_code);
      $last_number = end($activityCode);
      $code = $project->short_name.'-'.date('Y').'-'.(str_pad((int)$last_number + 1, 5, '0', STR_PAD_LEFT));

    }

    return $code;
  }

  public function syncProjectOutput($outputs,$id,$status)
  { 
      if (isset($outputs)) {

        $this->activitydesign->find($id)->projectoutputs()->sync($outputs, $status);

      } else {

        $this->activitydesign->find($id)->projectoutputs()->sync(array());
        
      }

  }

  public function syncProjectActivity($activities,$id,$status)
  { 
      if (isset($activities)) {

        $this->activitydesign->find($id)->projectactivities()->sync($activities, $status);

      } else {

        $this->activitydesign->find($id)->projectactivities()->sync(array());
        
      }

  }

  public function syncActivityCategory($categories,$id,$status)
  { 
      if (isset($categories)) {

        $this->activitydesign->find($id)->activitycategories()->sync($categories, $status);

      } else {

        $this->activitydesign->find($id)->activitycategories()->sync(array());
        
      }

  }

  public function syncActivitySector($sectors,$id,$status)
  { 
      if (isset($sectors)) {

        $this->activitydesign->find($id)->activitysectors()->sync($sectors, $status);

      } else {

        $this->activitydesign->find($id)->activitysectors()->sync(array());
        
      }

  }

  public function createActivityDesignItems($id, $request)
  {
    $this->createActivityDesignParticipant($id, $request->expectedPax);
    $this->createActivityDesignSubactivity($id, $request->subActivity);
    $this->createActivityDesignWorkplan($id, $request->melplan);
    $this->createActivityDesignAnnex($id, $request->annex);
    $this->createBudgetItems($id, $request->budgetItems);
  }

  public function deleteActivityDesignItems($id)
  {
    $activitydesign = $this->activitydesign->findOrFail($id);
    $activitydesign->participants()->delete();
    $activitydesign->subactivities()->delete();
    $activitydesign->melplans()->delete();
    $activitydesign->budgetitems()->delete();
    $activitydesign->annexes()->delete();
    
  }

  public function contributorUpdateActivityDesignItems($id, $request)
  {
    $this->createActivityDesignSubactivity($id, $request->subActivity);
    $this->createActivityDesignWorkplan($id, $request->melplan);
    $this->createActivityDesignAnnex($id, $request->annex);
    $this->createBudgetItems($id, $request->budgetItems);
  }

  public function contributorDeleteActivityDesignItems($id)
  {
    $activitydesign = $this->activitydesign->findOrFail($id);
    $activitydesign->subactivities()->delete();
    $activitydesign->melplans()->delete();
    $activitydesign->budgetitems()->delete();
    $activitydesign->annexes()->delete();
    
  }


  public function createActivityDesignParticipant($id, $items)
  {
    $attributes = [];
    if($items) {
      foreach ($items as $item) {
        if($item['female']>0 || $item['male']>0) {
          $attributes[] = [
            'activity_design_id' => $id,
            'office' => $item['office'],
            'female' => $item['female'],
            'male' => $item['male'],

          ];
        }
      }
      return $this->participant->insert($attributes);
   }

  }

  public function createActivityDesignSubactivity($id, $items)
  {
    $attributes = [];
    if($items) {
      foreach ($items as $item) {
        if ($item['sub_activity']!="") {
          $attributes[] = [
            'activity_design_id' => $id,
            'date' => $item['date'],
            'time' => $item['time'],
            'sub_activity' => $item['sub_activity'],
            'methodology' => $item['methodology'],
            'resources' => $item['resources'],
            'center' => $item['center'],

          ];
        }
      }

      return $this->subactivity->insert($attributes);
    }

    
  }

  public function createActivityDesignWorkplan($id, $items)
  {

    $attributes = [];
    if($items) {
      foreach ($items as $item) {
        if ($item['stage']!="") {
          $attributes[] = [
            'activity_design_id' => $id,
            'stage' => $item['stage'],
            'activity' => $item['activity'],
            'target_date' =>$item['target_date'],
            'accountable' => $item['accountable'],
            'responsible' => $item['responsible'],
            'contributor' => $item['contributor'],
            'informed' => $item['informed'],

          ];
        }
      }
      return $this->melplan->insert($attributes);

    }
  }

  public function createBudgetItems($id, $items)
  {
    $attributes = [];
    if($items) {
      foreach ($items as $item) {
        if ($item['item']!="") {
          $attributes[] = [
            'activity_design_id' => $id,
            'item' => $item['item'],
            'unit_cost' => $item['unit_cost'],
            'qty' =>$item['qty'],
            'unit' => $item['unit'],
            'days' => $item['days'],
            'total' => str_replace( ',', '', $item['total']),
            'budget_code' => $item['job']."/".$item['task']."/".$item['site']."/".$item['funding']."/".$item['funding_line'],
            'job' => $item['job'],
            'task' => $item['task'],
            'site' => $item['site'],
            'funding' => $item['funding'],
            'funding_line' => $item['funding_line'],
          ];
        }
      }
      return $this->budgetitems->insert($attributes);

    }
  }


  public function createActivityDesignAnnex($id, $items)
  {
    $attributes = [];
    if($items) {
      foreach ($items as $item) {
        if ($item['link']!="") {
          $attributes[] = [
            'activity_design_id' => $id,
            'document_title' => $item['document_title'],
            'link' => $item['link'],
          ];
        }
      }

      return $this->annex->insert($attributes);
      
    }
  }


  public function assignActivityDesignReviewer($id, $categories)
  {
    $reviewers = [];
    foreach ($categories as $category) {
      $reviewers = $category->reviewers->pluck('id');
    }

    if (isset($reviewers)) {

        $this->activitydesign->find($id)->pivotreviewers()->sync($reviewers, true);

      } else {

        $this->activitydesign->find($id)->pivotreviewers()->sync(array());
        
      }
  }

  public function assignActivityDesignContributor($id, $contributors)
  {
    if (isset($contributors)) {

        $this->activitydesign->find($id)->contributors()->sync($contributors, true);

      } else {

        $this->activitydesign->find($id)->contributors()->sync(array());
        
      }
  }

  public function findActivityDesign($id)
  {
    return $this->activitydesign->findOrFail($id);
  }

  public function findApprovedActivityDesign($id)
  {
    return $this->activitydesign->where('status','approved')->findOrFail($id);
  }


  public function updateActivityDesign($id, $request)
  {

    $activitydesign = $this->activitydesign->findOrFail($id);
    $user = auth()->user();
    $date = explode(' - ', $request->daterange);
    $start_date = $date[0] ?? null;
    $end_date = $date[1] ?? $start_date;
    $adproject = Project::find($request->project_id);

    $attributes = [
        'activity_title' => $request->activity_title,
        'start_date' => $start_date ? date('Y-m-d', strtotime($start_date)) : null,
        'end_date' => $end_date ? date('Y-m-d', strtotime($end_date)) : null,
        'activity_type' => $request->activity_type,
        'location' => $request->location,
        'level' => $request->level,
        'region_id' => $request->level!='national' ? $request->region_id : null,
        'province_id' => ($request->level=='province' || $request->level=='city' || $request->level=='barangay') ? $request->province_id : null,
        'city_id' => ($request->level=='city' || $request->level=='barangay') ? $request->city_id : null,
        'barangay_id' => $request->level=='barangay' ? $request->barangay_id : null,
        'budget' => str_replace( ',', '', $request->budget),
        'pwd_female' => $request->pwd_female,
        'pwd_male' => $request->pwd_male,
        'rationale' => $request->rationale,
        'objectives' => $request->objectives,
        'expected_output' => $request->expected_output,
        'activity_agenda' => $request->activity_agenda,
        'materials' => $request->materials,
        'human_resources' => $request->human_resources,
        'logistical_need' => $request->logistical_need,
        'risk' => $request->risk,
        'mitigation_plan' => $request->mitigation_plan,
        'updated_at' => Carbon::now(),
    ];

    if($request->action!='revise') {
      $supervisor = $user->project_id!=1 ? $user->sups : $adproject->approver;
      $attributes['sups_id'] = $supervisor->id;
      $attributes['sups_full_name'] = mb_convert_case($supervisor->fullname, MB_CASE_TITLE, "UTF-8");
      $attributes['sups_email'] = $supervisor->email;
      $attributes['project_id'] = $request->project_id;
      $attributes['emergency'] = $request->emergency ? $request->emergency : null;
      $attributes['status'] = $request->action=='submit' ? 'pending' : 'active';
      $attributes['submission_date'] = $request->action=='submit' ? Carbon::now() : null;
    }

    $activitydesign->update($attributes);

    return $activitydesign;
  }

  public function contributorUpdateActivityDesign($id, $request)
  {

    $activitydesign = $this->activitydesign->findOrFail($id);

    $attributes = [
        'rationale' => $request->rationale,
        'objectives' => $request->objectives,
        'expected_output' => $request->expected_output,
        'activity_agenda' => $request->activity_agenda,
        'materials' => $request->materials,
        'human_resources' => $request->human_resources,
        'logistical_need' => $request->logistical_need,
        'risk' => $request->risk,
        'mitigation_plan' => $request->mitigation_plan,
        'updated_at' => Carbon::now(),
    ];

    $activitydesign->update($attributes);

    return $activitydesign;

  }

  public function updateStatusByAction($id, $request)
  {
    if($request->status=="reviewed") {

      return $this->updateCategoryReviewedStatus($id, $request);

    } elseif($request->status=="endorsed") {

      return $this->updateEndorsedStatus($id, $request);

    } else {

      return $this->updateApprovedBudgetStatus($id, $request);

    }

  }

  public function updateActivityDesignStatus($id, $request)
  {

    $attributes = [
            'comments' => Purifier::clean($request->comments),
            'status' => $request->status,
            'approved_date' => $request->status=="approved" ? Carbon::now() : null,
            'reviewed_date' => $request->status=="reviewed" ? Carbon::now() : null,
        ];

    return $this->activitydesign->find($id)->update($attributes);
  }


  public function updateEndorsedStatus($id, $request)
  {
    $attributes = [
            'status' => $request->status,
            'endorsed_date' =>  Carbon::now(),
        ];

    return $this->activitydesign->find($id)->update($attributes);
  }


  public function updateCategoryReviewedStatus($id, $request)
  {
    $reviewer = $this->reviewers->where('activity_design_id',$id)->where('user_id', auth()->user()->id)->first();
    $attributes = [
            'status' => $request->status,
            'reviewed_date' =>  Carbon::now(),
        ];

    $this->reviewers->find($reviewer->id)->update($attributes);

    $reviewerCount = $this->reviewers->where('activity_design_id',$id)->where('status',null)->count();

    return $reviewerCount;
  }

  public function updateReviewedStatus($id, $request)
  {
    $attributes = [
            'status' => $request->status,
            'reviewed_date' => Carbon::now(),
        ];

    return $this->activitydesign->find($id)->update($attributes);
  }

  public function updateApprovedStatus($id, $request)
  {

    $attributes = [
            'status' => $request->status,
            'approved_date' => $request->status=="approved" ? Carbon::now() : null,
        ];

    if($request->status=='approved') {
      $attributes['endorsed_date'] = Carbon::now();
    }

    return $this->activitydesign->find($id)->update($attributes);
  }

  public function updateApprovedBudgetStatus($id, $request)
  {
    $status = $request->status=="budget-approved" ? "approved" : $request->status;

    $attributes = [
            'status' => $status,
            'approved_date' => $status=="approved" ? Carbon::now() : null,
        ];

    if($request->status=='approved') {
      $attributes['endorsed_date'] = Carbon::now();
    }

    return $this->activitydesign->find($id)->update($attributes);
  }

  public function actionActivityDesign($id, $comments, $action = null, $user = null)
  {
    $action = $action=="budget-approved" ? "approved" : $action;
    $attributes = [
        'activity_design_id' => $id,
        'action' => $action ? $action : "comment",
        'comment' => Purifier::clean($comments),
        'user_id' => $user ? $user : auth()->user()->id,
        'date' => Carbon::now()
    ];

    $this->action->insert($attributes);
    
    return $attributes;
  }



  public function recallActivityDesign($id)
  {
    return $this->activitydesign->find($id)->update(["status" => 'active', "submission_date" => null]);
  }


  public function getContributors()
  {
    if(auth()->user()->project->short_name=='CO' || auth()->user()->project->short_name=='MEAL') {

      return User::with('project')->isactive()->exceptsuperadmin()->whereHas('project', function ($query) {
                    $query->where('status','ongoing');
                  })->get();
    } else {
       return User::with('project')->isactive()->exceptsuperadmin()->where(function ($query) {
                         $query->where('project_id', auth()->user()->project_id)
                                ->orWhereHas('project', function ($query) {
                                    $query->whereIn('short_name',['CO','MEAL']);
                          });
                    })->get();
    }
  }

  private function checkBudgetHolderSupervisor()
  {
    $result = auth()->user()->budgetholdersups()->where('issupervisor',1)->get();

    return ($result->count() > 0) ? true : false;
  }


  public function checkBudgetThreshold($activitydesign)
  {
    return $this->checkBudgetHolderSupsExist($activitydesign) && ($activitydesign->budget < $activitydesign->supervisor->sups->threshold->budget);
  }

  public function checkBudgetHolderSupsExist($activitydesign)
  {
    return $activitydesign->supervisor->sups ? true : false;
  }
  
  
}


