<?php

namespace App\Services;

use App\Models\ActionActivityReport;
use App\Models\ActivityDesign;
use App\Models\ActivityReport;
use App\Models\ActivityReportAnnex;
use App\Models\ActivityReportChallenge;
use App\Models\ActivityReportParticipant;
use App\Models\ActivityReportPhoto;
use App\Models\Project;
use App\Models\User;
use Arr;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Purifier;

class ActivityReportService
{

	public function __construct(ActivityReport $activityreport, ActivityReportParticipant $participant, ActivityReportAnnex $annex, ActionActivityReport $action, ActivityReportChallenge $challenges, ActivityReportPhoto $photo)
	{

    $this->activityreport = $activityreport;
    $this->participant = $participant;
    $this->annex = $annex;
    $this->action = $action;
    $this->challenges = $challenges;
    $this->photo = $photo;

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

    } else {

      return $this->getApprovedByProjectId($start,$length,$search);

    }

  }


  public function getReviewByRole($start,$length,$search)
  {

    if(auth()->user()->hasRole('superadministrator|meal-manager')) {

      return $this->getAllReview($start,$length,$search);

    } else {

      return $this->getForReview($start,$length,$search);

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

    if(auth()->user()->hasRole('superadministrator')) {

      return $this->getAllForApproval($start,$length,$search);

    } else {

      return $this->getForApprovalByUserId($start,$length,$search);

    }

  }

  public function getAll($start,$length,$search)
  {
    $activityreport = $this->activityreport->with('project');
    $activityreport = $this->whereSearch($activityreport, $search);
    $activityreport = $activityreport->orderBy('id', 'desc')->offset($start)->limit($length)->get();
    return $activityreport;
  }

  public function getAllReview($start,$length,$search)
  {
    $activityreport = $this->activityreport->with('project')->where('status','pending');
    $activityreport = $this->whereSearch($activityreport, $search);
    $activityreport = $activityreport->orderBy('id', 'desc')->offset($start)->limit($length)->get();
    return $activityreport;
  }

  public function getByContributorId($start,$length,$search)
  {
    $activityreport = $this->activityreport->with('project')->where('status','!=','active')->whereHas('contributors', function ($query) {
             $query->whereIn('user_id', [auth()->user()->id]);
          });
    $activityreport = $this->whereSearch($activityreport, $search);
    $activityreport = $activityreport->orderBy('id', 'desc')->offset($start)->limit($length)->get();
    return $activityreport;
  }

  public function getForReview($start,$length,$search)
  {
    $activityreport = $this->activityreport->with('project')->where('status','pending')->whereHas('project', function ($query) {
             $query->where('meal_id', auth()->user()->id);
          });
    $activityreport = $this->whereSearch($activityreport, $search);
    $activityreport = $activityreport->orderBy('id', 'desc')->offset($start)->limit($length)->get();
    return $activityreport;
  }

  public function getByUserProjectId($start,$length,$search)
  {
    $activityreport = $this->activityreport->with('project')->where('project_id',auth()->user()->project_id)->orWhere('user_id',auth()->user()->id);
    $activityreport = $this->whereSearch($activityreport, $search);
    $activityreport = $activityreport->orderBy('id', 'desc')->offset($start)->limit($length)->get();
    return $activityreport;
  }

  public function getNotActive($start,$length,$search)
  {
    $activityreport = $this->activityreport->with('project')->where('status','!=','active');
    $activityreport = $this->whereSearch($activityreport, $search);
    $activityreport = $activityreport->orderBy('id', 'desc')->offset($start)->limit($length)->get();
    return $activityreport;
  }

  public function getAllApproved($start,$length,$search)
  {
    $activityreport = $this->activityreport->with('project')->where('status','approved');
    $activityreport = $this->whereSearch($activityreport, $search);
    $activityreport = $activityreport->orderBy('id', 'desc')->offset($start)->limit($length)->get();
    return $activityreport;
  }

  public function getAllForApproval($start,$length,$search)
  {
    $activityreport = $this->activityreport->with('project')->where('status','reviewed');
    $activityreport = $this->whereSearch($activityreport, $search);
    $activityreport = $activityreport->orderBy('id', 'desc')->offset($start)->limit($length)->get();
    return $activityreport;
  }

  public function getForApprovalByUserId($start,$length,$search)
  {
    $activityreport = $this->activityreport->with('project')->where('status','reviewed')->where('sups_id',auth()->user()->id);
    $activityreport = $this->whereSearch($activityreport, $search);
    $activityreport = $activityreport->orderBy('id', 'desc')->offset($start)->limit($length)->get();
    return $activityreport;
  }

  public function getApprovedByProjectId($start,$length,$search)
  {
    $activityreport = $this->activityreport->with('project')->where('status','approved')->where(function ($query) {
             $query->where('project_id',auth()->user()->project_id)->orWhere('user_id',auth()->user()->id);
          });
    $activityreport = $this->whereSearch($activityreport, $search);
    $activityreport = $activityreport->orderBy('id', 'desc')->offset($start)->limit($length)->get();
    return $activityreport;
  }

  public function getByUserId($start,$length,$search)
  {
    $activityreport = $this->activityreport->with('project')->where('user_id',auth()->user()->id);
    $activityreport = $this->whereSearch($activityreport, $search);
    $activityreport = $activityreport->orderBy('id', 'desc')->offset($start)->limit($length)->get();
    return $activityreport;
  }


  public function countByRole($search=null)
  {

    if(auth()->user()->hasRole('superadministrator')) {

      return $this->countAll($search);

    } else if(auth()->user()->hasRole('ar-approver|meal-manager')) {

      return $this->countNotActive($search);

    } else {

      return $this->countByUserId($search);

    }

  }

  public function countApprovedByRole($search=null)
  {

    if(auth()->user()->hasRole('superadministrator|meal-manager|meal-officer|budget-approver|activity-viewer')) {

      return $this->countAllApproved($search);

    } else {

      return $this->countApprovedByProjectId($search);

    }

  }

  public function countForApprovalByRole($search=null)
  {

    if(auth()->user()->hasRole('superadministrator')) {

      return $this->countAllForApproval($search);

    } else {

      return $this->countForApprovalByUserId($search);

    }

  }

  public function countReviewByRole($search=null)
  {

    if(auth()->user()->hasRole('superadministrator|meal-manager')) {

      return $this->countAllReview($search);

    } else {

      return $this->countForReview($search);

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

  public function countAll($search)
  {
    $activityreport = $this->whereSearch($this->activityreport, $search);
    return $activityreport->toBase()->count();
  }

  public function countAllReview($search)
  {
    $activityreport = $this->activityreport->where('status','pending');
    $activityreport = $this->whereSearch($this->activityreport, $search);
    return $activityreport->toBase()->count();
  }

  public function countForReview($search)
  {
    $activityreport = $this->activityreport->where('status','pending')->whereHas('project', function ($query) {
             $query->where('meal_id', auth()->user()->id);
          });
    $activityreport = $this->whereSearch($this->activityreport, $search);
    return $activityreport->toBase()->count();
  }

  public function countByContributorId($search)
  {
    $activityreport = $this->activityreport->where('status','!=','active')->whereHas('contributors', function ($query) {
             $query->whereIn('user_id', [auth()->user()->id]);
             });
    $activityreport = $this->whereSearch($this->activityreport, $search);
    return $activityreport->toBase()->count();
  }

  public function countByUserProjectId($search)
  {
    $activityreport = $this->activityreport->where('project_id',auth()->user()->project_id)->orWhere('user_id',auth()->user()->id);
    $activityreport = $this->whereSearch($activityreport, $search);
    return $activityreport->toBase()->count();
  }


  public function countNotActive($search)
  {
    $activityreport = $this->activityreport->where('status','!=','active');
    $activityreport = $this->whereSearch($activityreport, $search);
    return $activityreport->toBase()->count();
  }

  public function countAllApproved($search)
  {
    $activityreport = $this->activityreport->where('status','approved');
    $activityreport = $this->whereSearch($activityreport, $search);
    return $activityreport->toBase()->count();
  }

  public function countAllForApproval($search)
  {
    $activityreport = $this->activityreport->where('status','reviewed');
    $activityreport = $this->whereSearch($activityreport, $search);
    return $activityreport->toBase()->count();
  }

  public function countForApprovalByUserId($search)
  {
    $activityreport = $this->activityreport->where('status','reviewed')->where('sups_id',auth()->user()->id);
    $activityreport = $this->whereSearch($activityreport, $search);
    return $activityreport->toBase()->count();
  }

  public function countApprovedByProjectId($search)
  {
    $activityreport = $this->activityreport->where('status','approved')->where(function ($query) {
             $query->where('project_id',auth()->user()->project_id)->orWhere('user_id',auth()->user()->id);
          });
    $activityreport = $this->whereSearch($activityreport, $search);
    return $activityreport->toBase()->count();
  }

  public function countByUserId($search)
  {
    $activityreport = $this->activityreport->where('user_id',auth()->user()->id);
    $activityreport = $this->whereSearch($activityreport, $search);
    return $activityreport->toBase()->count();
  }

  public function whereSearch($activityreport, $search)
  {
    if (!empty($search)) {
      $activityreport = $activityreport->where(function ($q) use ($search) {
          $q->where('activity_code', 'LIKE',"%{$search}%")
        ->orWhere('activity_title', 'LIKE',"%{$search}%");
      });
    } 

    return $activityreport;
  }


  public function createActivityReport($request)
  {
    $tdate = explode(' - ', $request->tdaterange);
    $adate = explode(' - ', $request->adaterange);
    $target_start_date = $tdate[0] ?? null;
    $target_end_date = $tdate[1] ?? $target_start_date;
    $actual_start_date = $adate[0] ?? null;
    $actual_end_date = $adate[1] ?? $actual_start_date;
    $project = Project::findOrFail(auth()->user()->id);
    $activity_code = $this->getActivityCode($request->project_id);
    $attributes = [
        "full_name" => mb_convert_case(auth()->user()->full_name, MB_CASE_TITLE, "UTF-8"),
        'user_id'=> auth()->user()->id,
        'sups_id'=> $project->approver_id ? $project->approver_id : null,
        'email' => auth()->user()->email,
        "sups_full_name" => $project->approver_id ? mb_convert_case($project->approver->full_name, MB_CASE_TITLE, "UTF-8") : null,
        'sups_email' => $project->approver_id ? $project->approver->email : null,
        'project_id' => $request->project_id,
        'activity_title' => $request->activity_title,
        'target_start_date' => $target_start_date ? date('Y-m-d', strtotime($target_start_date)) : null,
        'target_end_date' => $target_end_date ? date('Y-m-d', strtotime($target_end_date)) : null,
        'actual_start_date' => $actual_start_date ? date('Y-m-d', strtotime($actual_start_date)) : null,
        'actual_end_date' => $actual_end_date ? date('Y-m-d', strtotime($actual_end_date)) : null,
        'activity_code' => $request->activity_code ? $request->activity_code : $activity_code,
        'activity_type' => $request->activity_type,
        'location' => $request->location,
        'budget' => $request->budget,
        'pwd_female' => $request->pwd_female,
        'pwd_male' => $request->pwd_male,
        'rationale' => $request->rationale,
        'objectives' => $request->objectives,
        'actual_output' => $request->actual_output,
        'good_practices' => $request->good_practices,
        'activity_evaluation' => $request->activity_evaluation,
        'feedback' => $request->feedback,
        'next_steps' => $request->next_steps,
        'status' => $request->action=='submit' ? 'pending' : 'active',
        'created_at' => Carbon::now(),
        'updated_at' => Carbon::now(),
    ];

    return $this->activityreport->insertGetId($attributes);
  }


  public function createActivityReportByDesign($activitydesign)
  {

    $attributes = [
        'activity_design_id' => $activitydesign->id,
        'full_name' => mb_convert_case(auth()->user()->full_name, MB_CASE_TITLE, "UTF-8"),
        'user_id'=> auth()->user()->id,
        'sups_id'=> $activitydesign->sups_id,
        'email' => auth()->user()->email,
        'sups_full_name' => mb_convert_case($activitydesign->sups_full_name, MB_CASE_TITLE, "UTF-8"),
        'sups_email' => $activitydesign->sups_email,
        'project_id' => $activitydesign->project_id,
        'activity_title' => $activitydesign->activity_title,
        'target_start_date' => date('Y-m-d', strtotime($activitydesign->start_date)),
        'target_end_date' => date('Y-m-d', strtotime($activitydesign->end_date)),
        'actual_start_date' => date('Y-m-d', strtotime($activitydesign->start_date)),
        'actual_end_date' => date('Y-m-d', strtotime($activitydesign->end_date)),
        'activity_code' => $activitydesign->activity_code,
        'activity_type' => $activitydesign->activity_type,
        'location' => $activitydesign->location,
        'budget' => $activitydesign->budget,
        'pwd_female' => $activitydesign->pwd_female,
        'pwd_male' => $activitydesign->pwd_male,
        'actual_pwd_female' => 0,
        'actual_pwd_male' => 0,
        'rationale' => $activitydesign->rationale,
        'objectives' => $activitydesign->objectives,
        'status' => 'active',
        'created_at' => Carbon::now(),
        'updated_at' => Carbon::now(),
    ];

    return $this->activityreport->insertGetId($attributes);
  }

  public function assignActivityReportContributor($id, $contributors)
  {
    if (isset($contributors)) {

        $this->activityreport->find($id)->contributors()->sync($contributors, false);

      } else {

        $this->activityreport->find($id)->contributors()->sync(array());
        
      }
  }


  public function findLatestActivityReport() 
  {
    return $this->activityreport->whereYear('actual_start_date',date('Y'))->orderBy('id','desc')->first();

  }

  public function getActivityCode($project_id)
  {
    $activity = $this->findLatestActivityReport();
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

        $this->activityreport->find($id)->projectoutputs()->sync($outputs, $status);

      } else {

        $this->activityreport->find($id)->projectoutputs()->sync(array());
        
      }

  }

  public function syncProjectActivity($activities,$id,$status)
  { 
      if (isset($activities)) {

        $this->activityreport->find($id)->projectactivities()->sync($activities, $status);

      } else {

        $this->activityreport->find($id)->projectactivities()->sync(array());
        
      }

  }

  public function createActivityReportItems($id, $request)
  {
    $this->addActivityReportParticipant($id, $request->expectedPax);
    $this->createActivityReportChallenges($id, $request->challenges);
    $this->createActivityReportPhoto($id, $request->photo);
    $this->createActivityReportAnnex($id, $request->annex);
  }

  public function deleteActivityReportItems($id)
  {
    $activityreport = $this->activityreport->findOrFail($id);
    $activityreport->participants()->delete();
    $activityreport->challenges()->delete();
    $activityreport->photos()->delete();
    $activityreport->annexes()->delete();
  }

  public function contributorDeleteActivityReportItems($id)
  {
    $activityreport = $this->activityreport->findOrFail($id);
    $activityreport->challenges()->delete();
    $activityreport->photos()->delete();
    $activityreport->annexes()->delete();
  }

  public function contributorCreateActivityReportItems($id, $request)
  {
    $this->createActivityReportChallenges($id, $request->challenges);
    $this->createActivityReportPhoto($id, $request->photo);
    $this->createActivityReportAnnex($id, $request->annex);
  }


  public function createActivityReportParticipant($id, $items)
  {
    $attributes = [];
    if($items) {
      foreach ($items as $item) {
        if($item['female']>0 || $item['male']>0) {
          $attributes[] = [
            'activity_report_id' => $id,
            'office' => $item['office'],
            'female' => $item['female'],
            'male' => $item['male'],

          ];
        }
      }
      return $this->participant->insert($attributes);
   }

  }

  public function addActivityReportParticipant($id, $items)
  {
    $attributes = [];
    if($items) {
      foreach ($items as $item) {
        if($item['female']>0 || $item['male']>0) {
          $attributes[] = [
            'activity_report_id' => $id,
            'office' => $item['office'],
            'female' => $item['female'],
            'male' => $item['male'],
            'actual_female' => $item['actual_female'],
            'actual_male' => $item['actual_male'],

          ];
        }
      }
      return $this->participant->insert($attributes);
   }

  }

  public function createActivityReportChallenges($id, $items)
  {
    $attributes = [];
    if($items) {
      foreach ($items as $item) {
        if ($item['challenges']!="") {
          $attributes[] = [
            'activity_report_id' => $id,
            'challenges' => $item['challenges'],
            'actions_taken' => $item['actions_taken'],
            'recommendations' => $item['recommendations'],

          ];
        }
      }

      return $this->challenges->insert($attributes);
    }

    
  }

  public function createActivityReportPhoto($id, $items)
  {

    $attributes = [];
    if($items) {
      foreach ($items as $item) {
        if ($item['link']!="") {
          $attributes[] = [
            'activity_report_id' => $id,
            'caption' => $item['caption'],
            'link' => $item['link'],

          ];
        }
      }
      return $this->photo->insert($attributes);

    }
  }


  public function createActivityReportAnnex($id, $items)
  {
    $attributes = [];
    if($items) {
      foreach ($items as $item) {
        if ($item['link']!="") {
          $attributes[] = [
            'activity_report_id' => $id,
            'document_title' => $item['document_title'],
            'link' => $item['link'],
          ];
        }
      }

      return $this->annex->insert($attributes);
      
    }
  }

  public function findActivityReport($id)
  {
    return $this->activityreport->findOrFail($id);
  }

  public function findApprovedActivityReport($id)
  {
    return $this->activityreport->where('status','approved')->findOrFail($id);
  }


  public function updateActivityReport($id, $request)
  {
    $activityreport = $this->activityreport->findOrFail($id);

    $adate = explode(' - ', $request->adaterange);
    $actual_start_date = $adate[0] ?? null;
    $actual_end_date = $adate[1] ?? $actual_start_date;
    
    $attributes = [
        'actual_start_date' => $actual_start_date ? date('Y-m-d', strtotime($actual_start_date)) : null,
        'actual_end_date' => $actual_end_date ? date('Y-m-d', strtotime($actual_end_date)) : null,
        'location' => $request->location,
        'expense' => str_replace( ',', '', $request->expense),
        'actual_pwd_female' => $request->actual_pwd_female,
        'actual_pwd_male' => $request->actual_pwd_male,
        'actual_output' => $request->actual_output,
        'good_practices' => $request->good_practices,
        'activity_evaluation' => $request->activity_evaluation,
        'feedback' => $request->feedback,
        'next_steps' => $request->next_steps,
        'attendance_link' => $request->attendance_link,
        'documentation_link' => $request->documentation_link,
        'photos_link' => $request->photos_link,
        'slides_link' => $request->slides_link,
        'notes_link' => $request->notes_link,
        'updated_at' => Carbon::now(),
    ];

    if($request->action!='revise') {
      $attributes['status'] = $request->action=='submit' ? 'pending' : 'active';
      $attributes['submission_date'] = $request->action=='submit' ? Carbon::now() : null;
    }

    $activityreport->update($attributes);

    return $activityreport;
  }

  public function contributorUpdateActivityReport($id, $request)
  {
    $activityreport = $this->activityreport->findOrFail($id);

    $attributes = [
        'actual_output' => $request->actual_output,
        'good_practices' => $request->good_practices,
        'activity_evaluation' => $request->activity_evaluation,
        'feedback' => $request->feedback,
        'next_steps' => $request->next_steps,
        'attendance_link' => $request->attendance_link,
        'documentation_link' => $request->documentation_link,
        'photos_link' => $request->photos_link,
        'slides_link' => $request->slides_link,
        'notes_link' => $request->notes_link,
        'updated_at' => Carbon::now(),
    ];

    $activityreport->update($attributes);

    return $activityreport;
  }


  public function updateStatusByAction($id, $request)
  {
    if($request->status=="reviewed") {

      return $this->updateReviewedStatus($id, $request);

    } else {

      return $this->updateApprovedStatus($id, $request);

    }

  }


  public function updateActivityReportStatus($id, $request)
  {

    $attributes = [
            'comments' => Purifier::clean($request->comments),
            'status' => $request->status,
            'approved_date' => $request->status=="approved" ? Carbon::now() : null,
            'reviewed_date' => $request->status=="reviewed" ? Carbon::now() : null,
        ];

    return $this->activityreport->find($id)->update($attributes);
  }


  public function updateEndorsedStatus($id, $request)
  {
    $attributes = [
            'status' => $request->status,
            'reviewed_date' => $request->status=="endorsed" ? Carbon::now() : null,
        ];

    return $this->activityreport->find($id)->update($attributes);
  }


  public function updateReviewedStatus($id, $request)
  {
    $attributes = [
            'status' => $request->status,
            'reviewed_date' => $request->status=="reviewed" ? Carbon::now() : null,
        ];

    return $this->activityreport->find($id)->update($attributes);
  }

  public function updateApprovedStatus($id, $request)
  {
    $attributes = [
            'status' => $request->status,
            'approved_date' => $request->status=="approved" ? Carbon::now() : null,
        ];

    return $this->activityreport->find($id)->update($attributes);
  }

  public function updateActivityBudget($id, $status)
  {
    $activityreport = $this->findActivityDesign($id);

    if($status=="approved" && $activityreport->activity_type==1) {

      foreach ($activityreport->mainactivities as $activity) {
        $this->budget->find($activity->id)->update(['status' => 'approved']);
      }

    }
  }


  public function actionActivityReport($id, $comments, $action = null, $user = null)
  {

    $attributes = [
        'activity_report_id' => $id,
        'action' => $action ? $action : "comment",
        'comment' => Purifier::clean($comments),
        'user_id' => $user ? $user : auth()->user()->id,
        'date' => Carbon::now()
    ];

    $this->action->insert($attributes);
    
    return $attributes;
  }



  public function recallActivityReport($id)
  {
    return $this->activityreport->find($id)->update(["status" => 'active']);
  }
  
  
}


