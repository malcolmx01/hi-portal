<?php

namespace App\Http\Controllers;

use App\Models\ActivityCategory;
use App\Models\ActivityDesign;
use App\Models\ActivitySector;
use App\Models\Project;
use App\Models\ProjectActivity;
use App\Models\ProjectOutput;
use App\Models\Region;
use App\Models\User;
use App\Notifications\ActivityDesign\ActivityDesignApprovalResultQueued;
use App\Notifications\ActivityDesign\ActivityDesignApproverQueued;
use App\Notifications\ActivityDesign\ActivityDesignBudgetHolderQueued;
use App\Notifications\ActivityDesign\ActivityDesignCommentQueued;
use App\Notifications\ActivityDesign\ActivityDesignContributorQueued;
use App\Notifications\ActivityDesign\ActivityDesignEndorsedQueued;
use App\Notifications\ActivityDesign\ActivityDesignInformApproverQueued;
use App\Notifications\ActivityDesign\ActivityDesignInformSupevisorQueued;
use App\Notifications\ActivityDesign\ActivityDesignQueued;
use App\Notifications\ActivityDesign\ActivityDesignReviewerQueued;
use App\Notifications\ActivityDesign\ActivityDesignUpdateQueued;
use App\Services\ActivityDesignService;
use App\Services\ActivityService;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Hashids;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Purifier;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Yajra\DataTables\DataTables;

class ActivityDesignController extends Controller
{

    public function __construct(ActivityDesignService $activitydesignservice, ActivityService $activityservice)
    {
        $this->activitydesignservice = $activitydesignservice;
        $this->activityservice = $activityservice;

        // Avoid DB queries during artisan/console boot (e.g. route:list).
        if (!app()->runningInConsole()) {
            $this->melmanager = User::whereHas('roles', function ($q) {
                $q->where('name', 'mel-manager');
            })->first();
            $this->budgetapprover = User::whereHas('roles', function ($q) {
                $q->where('name', 'budget-approver');
            })->first();
        }

        ini_set("default_socket_timeout", 600);
        ini_set('max_execution_time', 300);
        ini_set('memory_limit', '512M');
    }


    public function index(Request $request)
    {
        session(['side-nav' => 'nav-activity-design']);
        
       if($request->ajax())
        {
            $start = $request->input('start');
            $length = $request->input('length');
            $search = $request->input('search.value');

        $activitydesign = $this->activitydesignservice->getByRole($start,$length,$search);
        $count = $this->activitydesignservice->countByRole($search);

          return DataTables::of($activitydesign)
                    ->addColumn('project', function($activitydesign) {
                        return $activitydesign->project->short_name;
                    })
                    ->addColumn('status', function($activitydesign) {
                        return $activitydesign->status=='approved' ? "<span class='badge badge-success'>".$activitydesign->status."</span>" : "<span class='badge badge-warning'>".$activitydesign->status."</span>";
                    })
                    ->addColumn('dates', function($activitydesign) {
                        return getDateRange($activitydesign->start_date, $activitydesign->end_date);
                    })
                    ->addColumn('action', function($activitydesign) {
                      return view('activity-design.action', compact('activitydesign'));
                    })
                    ->rawColumns(['status'])
                    ->setTotalRecords($count)
                    ->skipPaging()
                    ->make(true);
        }

        return view('activity-design.index');
    }

    public function approved(Request $request)
    {
        session(['side-nav' => 'nav-activity-design-approved']);
        
       if($request->ajax())
        {
            $start = $request->input('start');
            $length = $request->input('length');
            $search = $request->input('search.value');

        $activitydesign = $this->activitydesignservice->getApprovedByRole($start,$length,$search);
        $count = $this->activitydesignservice->countApprovedByRole($search);

          return DataTables::of($activitydesign)
                    ->addColumn('project', function($activitydesign) {
                        return $activitydesign->project->short_name;
                    })
                    ->addColumn('status', function($activitydesign) {
                        return $activitydesign->status=='approved' ? "<span class='badge badge-success'>".$activitydesign->status."</span>" : "<span class='badge badge-warning'>".$activitydesign->status."</span>";
                    })
                    ->addColumn('dates', function($activitydesign) {
                        return getDateRange($activitydesign->start_date, $activitydesign->end_date);
                    })
                    ->addColumn('action', function($activitydesign) {
                      return view('activity-design.action', compact('activitydesign'));
                    })
                    ->rawColumns(['status'])
                    ->setTotalRecords($count)
                    ->skipPaging()
                    ->make(true);
        }

        return view('activity-design.approved');
    }


    public function reviewed(Request $request)
    {
        session(['side-nav' => 'nav-activity-design-reviewed']);
        
       if($request->ajax())
        {
            $start = $request->input('start');
            $length = $request->input('length');
            $search = $request->input('search.value');

        $activitydesign = $this->activitydesignservice->getReviewedByRole($start,$length,$search);
        $count = $this->activitydesignservice->countReviewedByRole($search);

          return DataTables::of($activitydesign)
                    ->addColumn('project', function($activitydesign) {
                        return $activitydesign->project->short_name;
                    })
                    ->addColumn('status', function($activitydesign) {
                        return $activitydesign->status=='approved' ? "<span class='badge badge-success'>".$activitydesign->status."</span>" : "<span class='badge badge-warning'>".$activitydesign->status."</span>";
                    })
                    ->addColumn('dates', function($activitydesign) {
                        return getDateRange($activitydesign->start_date, $activitydesign->end_date);
                    })
                    ->addColumn('action', function($activitydesign) {
                      return view('activity-design.action', compact('activitydesign'));
                    })
                    ->rawColumns(['status'])
                    ->setTotalRecords($count)
                    ->skipPaging()
                    ->make(true);
        }

        return view('activity-design.reviewed');
    }

    public function contributor(Request $request)
    {
        session(['side-nav' => 'nav-activity-design-contributor']);
        
       if($request->ajax())
        {
            $start = $request->input('start');
            $length = $request->input('length');
            $search = $request->input('search.value');

            $activitydesign = $this->activitydesignservice->getContributedByRole($start,$length,$search);
            $count = $this->activitydesignservice->countContributedByRole($search);

          return DataTables::of($activitydesign)
                    ->addColumn('project', function($activitydesign) {
                        return $activitydesign->project->short_name;
                    })
                    ->addColumn('status', function($activitydesign) {
                        return $activitydesign->status=='approved' ? "<span class='badge badge-success'>".$activitydesign->status."</span>" : "<span class='badge badge-warning'>".$activitydesign->status."</span>";
                    })
                    ->addColumn('dates', function($activitydesign) {
                        return getDateRange($activitydesign->start_date, $activitydesign->end_date);
                    })
                    ->addColumn('action', function($activitydesign) {
                      return view('activity-design.action', compact('activitydesign'));
                    })
                    ->rawColumns(['status'])
                    ->setTotalRecords($count)
                    ->skipPaging()
                    ->make(true);
        }

        return view('activity-design.contributor');
    }

    public function forReview(Request $request)
    {
        session(['side-nav' => 'nav-activity-design-review']);
        
       if($request->ajax())
        {
            $start = $request->input('start');
            $length = $request->input('length');
            $search = $request->input('search.value');

        $activitydesign = $this->activitydesignservice->getForReviewByRole($start,$length,$search);
        $count = $this->activitydesignservice->countForReviewByRole($search);

          return DataTables::of($activitydesign)
                    ->addColumn('project', function($activitydesign) {
                        return $activitydesign->project->short_name;
                    })
                    ->addColumn('status', function($activitydesign) {
                        return $activitydesign->status=='approved' ? "<span class='badge badge-success'>".$activitydesign->status."</span>" : "<span class='badge badge-warning'>".$activitydesign->status."</span>";
                    })
                    ->addColumn('dates', function($activitydesign) {
                        return getDateRange($activitydesign->start_date, $activitydesign->end_date);
                    })
                    ->addColumn('action', function($activitydesign) {
                      return view('activity-design.action', compact('activitydesign'));
                    })
                    ->rawColumns(['status'])
                    ->setTotalRecords($count)
                    ->skipPaging()
                    ->make(true);
        }

        return view('activity-design.for-review');
    }

    public function forApproval(Request $request)
    {
        session(['side-nav' => 'nav-activity-design-approval']);
       if($request->ajax())
        {
            $start = $request->input('start');
            $length = $request->input('length');
            $search = $request->input('search.value');

        $activitydesign = $this->activitydesignservice->getForApprovalByRole($start,$length,$search);
        $count = $this->activitydesignservice->countForApprovalByRole($search);

          return DataTables::of($activitydesign)
                    ->addColumn('project', function($activitydesign) {
                        return $activitydesign->project->short_name;
                    })
                    ->addColumn('status', function($activitydesign) {
                        return $activitydesign->status=='approved' ? "<span class='badge badge-success'>".$activitydesign->status."</span>" : "<span class='badge badge-warning'>".$activitydesign->status."</span>";
                    })
                    ->addColumn('dates', function($activitydesign) {
                        return getDateRange($activitydesign->start_date, $activitydesign->end_date);
                    })
                    ->addColumn('action', function($activitydesign) {
                      return view('activity-design.action', compact('activitydesign'));
                    })
                    ->rawColumns(['status'])
                    ->setTotalRecords($count)
                    ->skipPaging()
                    ->make(true);
        }

        return view('activity-design.for-approval');
    }
    
    public function create()
    {
        $projects = Project::activestatus()->exceptco()->get();
        $categories = ActivityCategory::all();
        $sectors = ActivitySector::all();
        $regions = Region::all();
        $contributors = $this->activitydesignservice->getContributors();

        return view('activity-design.create', compact('projects','categories','regions','sectors','contributors'));
    }

    public function store(Request $request)
    {

        \DB::beginTransaction();

        try {

            $id = $this->activitydesignservice->createActivityDesign($request);

            $this->activitydesignservice->syncProjectOutput($request->output, $id, false);

            $this->activitydesignservice->syncProjectActivity($request->activity, $id, false);

            $this->activitydesignservice->syncActivityCategory($request->category, $id, false);

            $this->activitydesignservice->syncActivitySector($request->sector, $id, false);

            $this->activitydesignservice->createActivityDesignItems($id, $request);

            $this->activitydesignservice->assignActivityDesignContributor($id, $request->contributor);
        
            \DB::commit();

            $action = $request->action;
            $activitydesign = $this->activitydesignservice->findActivityDesign($id);
            

            if($action=='submit') {

                $this->submit($activitydesign);
                flash('Activity Design has been successfully submitted.')->success();

            }else {

                $activitydesign->notify(new ActivityDesignQueued());
                flash('Activity Design has been successfully saved.')->success();
            }

            return view('activity-design.index');

        } catch (QueryException $e) {
            \DB::rollback();

            abort(403, $e->getMessage());
 
        }
    }

    public function edit($id)
    {
        $id =  $id ? (isset(Hashids::decode($id)[0]) ? Hashids::decode($id)[0] : null) : null;

        $activitydesign = $this->activitydesignservice->findActivityDesign($id);
        $projects = Project::activestatus()->exceptco()->get();
        $outputs = ProjectOutput::whereIn('project_id',[$activitydesign->project_id, 5])->get();
        $activities = ProjectActivity::all();
        $categories = ActivityCategory::all();
        $sectors = ActivitySector::all();
        $regions = Region::all();
        $contributors = $this->activitydesignservice->getContributors();

        return view('activity-design.edit', compact('activitydesign','projects','outputs','activities','categories','regions','sectors','contributors'));
    }


    public function update(Request $request, $id)
    {

        $id =  $id ? (isset(Hashids::decode($id)[0]) ? Hashids::decode($id)[0] : null) : null;

        $action = $request->action;

        \DB::beginTransaction();

        try {

            $adesign = $this->activitydesignservice->updateActivityDesign($id, $request);

            if($action!='revise') {
                $this->activitydesignservice->syncProjectOutput($request->output, $id, true);

                $this->activitydesignservice->syncProjectActivity($request->activity, $id, true);

                $this->activitydesignservice->syncActivityCategory($request->category, $id, true);

                $this->activitydesignservice->syncActivitySector($request->sector, $id, true);

                $this->activitydesignservice->assignActivityDesignContributor($id, $request->contributor);
            }
            
            $this->activitydesignservice->deleteActivityDesignItems($id);

            $this->activitydesignservice->createActivityDesignItems($id, $request);
        
            \DB::commit();

            $activitydesign = $this->activitydesignservice->findActivityDesign($id);

            if($action=='submit') {
                
                $this->submit($activitydesign);

                flash('Activity Design has been successfully submitted.')->success();
            }

            if($action=='revise') {

                $changes = $this->getChanges($adesign);
            
                if($changes) {
                    $dirtyAttributes = "Updated the following sections: ".$changes;
                } else {
                    $dirtyAttributes = "Updated some items. Please review the items in the Indicative Workplan, Indicative Budget, or Annexes.";
                }
                
                $this->activitydesignservice->actionActivityDesign($id, $dirtyAttributes, 'updated');

                flash('Activity Design has been successfully updated.')->success();
            }

            
            return redirect()->back();

        } catch (QueryException $e) {
            \DB::rollback();

            abort(403, $e->getMessage());
 
        }
    }

    public function contribute(Request $request, $id)
    {
        $id =  $id ? (isset(Hashids::decode($id)[0]) ? Hashids::decode($id)[0] : null) : null;

        $activitydesign = $this->activitydesignservice->findActivityDesign($id);

        \DB::beginTransaction();

        try {

            $adesign = $this->activitydesignservice->contributorUpdateActivityDesign($id, $request);

             $this->activitydesignservice->contributorDeleteActivityDesignItems($id);

             $this->activitydesignservice->contributorUpdateActivityDesignItems($id, $request);
        
            \DB::commit();

            $changes = $this->getChanges($adesign);

            if($changes) {
                $dirtyAttributes = "Updated the following sections: ".$changes;
            } else {
                $dirtyAttributes = "Updated some items. Please review the items in the Indicative Workplan, Indicative Budget, or Annexes.";
            }
            
            $this->activitydesignservice->actionActivityDesign($id, $dirtyAttributes, 'updated');

            flash('Activity Design has been successfully updated.')->success();
            return redirect()->back();

        } catch (QueryException $e) {
            \DB::rollback();

            abort(403, $e->getMessage());
 
        }
    }


    public function viewPdf($id)
    {

        $id =  $id ? (isset(Hashids::decode($id)[0]) ? Hashids::decode($id)[0] : null) : null;

        if (!$id) {
            abort(404,'Not Found');
         }

        $activitydesign = $this->activitydesignservice->findActivityDesign($id);

        $qr = QrCode::size(100)->generate(URL::route('activity-design.verify', Hashids::encode($activitydesign->id)));

        $budgetapprover = $this->budgetapprover;

        if($activitydesign->status!='approved') {

            $statuses = ['disapproved' => "Disapproved", 'revision' => 'For Revision', 'pending' => 'For Review', 'reviewed' => 'For Approval', 'endorsed' => 'For Approval', 'active' => 'Preview'];

            $status = $statuses[$activitydesign->status];
        } else {
            $status = '';
        }

        $pdf = Pdf::setOptions(['isPhpEnabled' => true, 'isHtml5ParserEnabled' => true, 'isRemoteEnabled' => true, 'tempDir' => base_path(), 'chroot'  => base_path()])->loadView('activity-design.view-pdf', compact('activitydesign','qr','budgetapprover','status'))->setPaper('letter', 'portrait');

        $filename = 'ActivityDesign'.$activitydesign->activity_code.'_'.date('Y-m-d', strtotime(today())).'.pdf';

        return $pdf->stream($filename);
    }

    public function destroy($id)
    {
        $activitydesign = $this->activitydesignservice->findActivityDesign($id);
        $activity = $activitydesign->activity()->first();

        \DB::beginTransaction();

        try {
            
        if ($activity) {
            $activity->delete();
        }
         $activitydesign->projectoutputs()->detach();
         $activitydesign->projectactivities()->detach();
         $activitydesign->activitycategories()->detach();
         $activitydesign->activitysectors()->detach();
         $activitydesign->pivotreviewers()->detach();
         $activitydesign->contributors()->detach();
         $activitydesign->participants()->delete();
         $activitydesign->subactivities()->delete();
         $activitydesign->melplans()->delete();
         $activitydesign->budgetitems()->delete();
         $activitydesign->annexes()->delete();
         $activitydesign->actions()->delete();
         $activitydesign->delete();

         \DB::commit();

         flash('Activity Design has been successfully deleted.')->success();

         return redirect()->route('activity-design.index');

        } catch (QueryException $e) {
            \DB::rollback();

            abort(500, $e->getMessage());
        }
    }

    public function recall($id)
    {
        $id =  $id ? (isset(Hashids::decode($id)[0]) ? Hashids::decode($id)[0] : null) : null;

        $activitydesign = $this->activitydesignservice->findActivityDesign($id);

        if ($activitydesign->status!='pending') {
            flash('Action not allowed.')->error();
            return redirect()->back();
        }

        \DB::beginTransaction();

        try {

            $this->activitydesignservice->recallActivityDesign($activitydesign->id);

            $this->activitydesignservice->actionActivityDesign($activitydesign->id, null, 'recalled');
            
            \DB::commit();

            $action = 'recall';
            $activitydesign = $this->activitydesignservice->findActivityDesign($id);
            $activitydesign->notify(new ActivityDesignQueued($action));
            foreach ($activitydesign->reviewers as $reviewer) {
                 $reviewer->user->notify(new ActivityDesignReviewerQueued($activitydesign,$action));
            }

            if($activitydesign->contributors->count() > 0) {
                foreach ($activitydesign->contributors as $contributor) {
                     $contributor->notify(new ActivityDesignContributorQueued($activitydesign, $action));
                }
            }

            $activitydesign->supervisor->notify(new ActivityDesignApproverQueued($activitydesign));

            flash('Activity Design has been successfully recalled.')->success();
            return redirect()->route('activity-design.index');

        } catch (QueryException $e) {
            \DB::rollback();

            abort(500, $e->getMessage());
        }
    }

    public function show($id)
    {

        $id =  $id ? (isset(Hashids::decode($id)[0]) ? Hashids::decode($id)[0] : null) : null;

        if (!$id) {
            abort(404,'Not Found');
         }

        $activitydesign = $this->activitydesignservice->findActivityDesign($id);
        $projects = Project::activestatus()->exceptco()->get();
        $outputs = ProjectOutput::all();
        $activities = ProjectActivity::all();
        $categories = ActivityCategory::all();
        $sectors = ActivitySector::all();
        $regions = Region::all();
        $contributors = $this->activitydesignservice->getContributors();

        return view('activity-design.show', compact('activitydesign','projects','outputs','activities','categories','regions','sectors','contributors'));

    }

    public function approval(Request $request)
    {
        if (!$request->activitydesign_id) {
            abort(404,'Not Found');
         }

        $status = $request->status;

        try {
            \DB::beginTransaction();

                $reviewerCount = $this->activitydesignservice->updateStatusByAction($request->activitydesign_id, $request);

                $this->activitydesignservice->actionActivityDesign($request->activitydesign_id, $request->comments, $status, auth()->user()->id);

                
            \DB::commit();

                $activitydesign = $this->activitydesignservice->findActivityDesign($request->activitydesign_id);

                if($status=="reviewed" && $reviewerCount==0) {

                    $this->activitydesignservice->updateReviewedStatus($request->activitydesign_id, $request);

                    $activitydesign->supervisor->notify(new ActivityDesignApproverQueued($activitydesign));
                }

                if($status=="endorsed") {

                    $activitydesign->supervisor->notify(new ActivityDesignEndorsedQueued($activitydesign));

                    if($this->activitydesignservice->checkBudgetThreshold($activitydesign)) {

                        $activitydesign->supervisor->sups->notify(new ActivityDesignBudgetHolderQueued($activitydesign));

                    } else {

                        $this->budgetapprover->notify(new ActivityDesignApproverQueued($activitydesign));

                        if($this->activitydesignservice->checkBudgetHolderSupsExist($activitydesign)) {
                            $activitydesign->supervisor->sups->notify(new ActivityDesignInformSupevisorQueued($activitydesign));
                        }
                        
                    }

                }


                if($status=="approved" || $status=="budget-approved" || $status=="disapproved") {
                    
                    $activitydesign->requester->notify(new ActivityDesignApprovalResultQueued($activitydesign));
                    $activitydesign->supervisor->notify(new ActivityDesignApprovalResultQueued($activitydesign));

                    if($status=="budget-approved") {

                        if(!$this->activitydesignservice->checkBudgetThreshold($activitydesign)) {
                            $this->budgetapprover->notify(new ActivityDesignApprovalResultQueued($activitydesign));
                        }

                        if($this->activitydesignservice->checkBudgetHolderSupsExist($activitydesign)) {
                            $activitydesign->supervisor->sups->notify(new ActivityDesignApprovalResultQueued($activitydesign));
                        }

                    }
                }

                if($status=="approved" || $status=="budget-approved") {
    
                    $this->activityservice->createActivity($activitydesign);
                }


                flash('Activity Design status has been successfully updated.')->success();
                return redirect()->back();

            } catch (QueryException $e) {
            \DB::rollback();

            abort(500, $e->getMessage());
 
        }

    }

    public function addComment(Request $request, ActivityDesign $activitydesign)
    {

        \DB::beginTransaction();

        try {

            $newComment = $this->activitydesignservice->actionActivityDesign($activitydesign->id, $request->comment);

            \DB::commit();

                if($activitydesign->user_id!=auth()->user()->id) {
                    $this->notifyComment($activitydesign->requester, $activitydesign, $newComment);
                }


                if($request->status!="active") {

                    if($activitydesign->sups_id!=auth()->user()->id) {
                        $this->notifyComment($activitydesign->supervisor, $activitydesign, $newComment);
                    }

                    foreach ($activitydesign->reviewers as $reviewer) {
                        if($reviewer->user->id!=auth()->user()->id) {
                            $this->notifyComment($reviewer->user, $activitydesign, $newComment);
                        }
                    }

                    if($activitydesign->contributors->count() > 0) {
                        foreach ($activitydesign->contributors as $contributor) {
                            if($contributor->id!=auth()->user()->id) {
                                $this->notifyComment($contributor, $activitydesign, $newComment);
                            }
                        }
                    }

                }


                $time = $newComment['date']->diffForHumans();
                $comment = strip_tags($newComment['comment']);

                $message = '<div class="alert alert-success"> Comment has been successfully added </div>';

                return response()->json(compact('message','comment','time'));

        } catch (QueryException $e) {
            \DB::rollback();

            abort(403, $e->getMessage());
        }
    }


    public function verify($id)
    {
        $id =  $id ? (isset(Hashids::decode($id)[0]) ? Hashids::decode($id)[0] : null) : null;

        $activitydesign = $this->activitydesignservice->findApprovedActivityDesign($id);
        $approver = $this->budgetapprover;

        if (!$activitydesign) {
            abort(404,'Not Found');
         }

        return view('activity-design.verify', compact('activitydesign','approver'));
    }


    private function notifyComment($recipient, $activitydesign, $comment)
    {
        $recipient->notify(new ActivityDesignCommentQueued($activitydesign, $comment, auth()->user()->full_name));
    }

    private function submit($activitydesign) 
    {

        if($activitydesign->emergency!=1) {
            $this->activitydesignservice->assignActivityDesignReviewer($activitydesign->id, $activitydesign->activitycategories);

            foreach ($activitydesign->reviewers as $reviewer) {
                 $reviewer->user->notify(new ActivityDesignReviewerQueued($activitydesign));
            }

            $activitydesign->supervisor->notify(new ActivityDesignInformApproverQueued($activitydesign));

        } else {
            $activitydesign->supervisor->notify(new ActivityDesignApproverQueued($activitydesign));
        }

        if($activitydesign->contributors->count() > 0) {
            foreach ($activitydesign->contributors as $contributor) {
                 $contributor->notify(new ActivityDesignContributorQueued($activitydesign));
            }
        }

        $this->activitydesignservice->actionActivityDesign($activitydesign->id, null, 'pending');

        $activitydesign->notify(new ActivityDesignQueued());
            

    }

    private function getChanges($activityDesign)
    {
        $array = array_keys($activityDesign->getChanges());
        //$lastItem = end($array);
        $lastKey = array_key_last($array);

        if ($lastKey !== null) {
            unset($array[$lastKey]);
        }

        $string = implode(', ', $array);
        $string = str_replace('_', ' ', $string);
        $string = ucwords($string);
        $this->changeItem = $string;
        return $string;
    }
    
}
