<?php

namespace App\Http\Controllers;

use App\Models\ActivityDesign;
use App\Models\ActivityReport;
use App\Models\Employee;
use App\Models\Project;
use App\Models\ProjectActivity;
use App\Models\ProjectOutput;
use App\Models\User;
use App\Notifications\ActivityReport\ActivityReportApproverQueued;
use App\Notifications\ActivityReport\ActivityReportCommentQueued;
use App\Notifications\ActivityReport\ActivityReportQueued;
use App\Notifications\ActivityReport\ActivityReportReviewerQueued;
use App\Services\ActivityReportService;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Hashids;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Purifier;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Yajra\DataTables\DataTables;

class ActivityReportController extends Controller
{

    public function __construct(ActivityReportService $activityreportnservice, ActivityDesign $activitydesign)
    {
        $this->activityreportservice = $activityreportnservice;
        $this->activitydesign = $activitydesign;

        // Avoid DB queries during artisan/console boot (e.g. route:list).
        if (!app()->runningInConsole()) {
            $this->mealmanager = User::whereHas('roles', function ($q) {
                $q->where('name', 'meal-manager');
            })->first();
            $this->approver = User::whereHas('roles', function ($q) {
                $q->where('name', 'ar-approver');
            })->first();
        }

        ini_set("default_socket_timeout", 600);
        ini_set('max_execution_time', 300);
        ini_set('memory_limit', '512M');
    }


    public function index(Request $request)
    {
        session()->forget('search_query');
        session(['side-nav' => 'nav-activity-report']);
        
       if($request->ajax())
        {
            $start = $request->input('start');
            $length = $request->input('length');
            $search = $request->input('search.value');

        $activityreport = $this->activityreportservice->getByRole($start,$length,$search);
        $count = $this->activityreportservice->countByRole($search);

          return DataTables::of($activityreport)
                    ->addColumn('project', function($activityreport) {
                        return $activityreport->project->short_name;
                    })
                    ->addColumn('status', function($activityreport) {
                        return $activityreport->status=='approved' ? "<span class='badge badge-success'>".$activityreport->status."</span>" : "<span class='badge badge-warning'>".$activityreport->status."</span>";
                    })
                    ->addColumn('dates', function($activityreport) {
                        return getDateRange($activityreport->actual_start_date, $activityreport->actual_end_date);
                    })
                    ->addColumn('action', function($activityreport) {
                      return view('activity-report.action', compact('activityreport'));
                    })
                    ->rawColumns(['status'])
                    ->setTotalRecords($count)
                    ->skipPaging()
                    ->make(true);
        }

        return view('activity-report.index');
    }

    public function approved(Request $request)
    {
        session(['side-nav' => 'nav-activity-report-approved']);
        
       if($request->ajax())
        {
            $start = $request->input('start');
            $length = $request->input('length');
            $search = $request->input('search.value');

        $activityreport = $this->activityreportservice->getApprovedByRole($start,$length,$search);
        $count = $this->activityreportservice->countApprovedByRole($search);

          return DataTables::of($activityreport)
                    ->addColumn('project', function($activityreport) {
                        return $activityreport->project->short_name;
                    })
                    ->addColumn('status', function($activityreport) {
                        return $activityreport->status=='approved' ? "<span class='badge badge-success'>".$activityreport->status."</span>" : "<span class='badge badge-warning'>".$activityreport->status."</span>";
                    })
                    ->addColumn('dates', function($activityreport) {
                        return getDateRange($activityreport->actual_start_date, $activityreport->actual_end_date);
                    })
                    ->addColumn('action', function($activityreport) {
                      return view('activity-report.action', compact('activityreport'));
                    })
                    ->rawColumns(['status'])
                    ->setTotalRecords($count)
                    ->skipPaging()
                    ->make(true);
        }

        return view('activity-report.approved');
    }

    public function forReview(Request $request)
    {
        session(['side-nav' => 'nav-activity-report-review']);
        
       if($request->ajax())
        {
            $start = $request->input('start');
            $length = $request->input('length');
            $search = $request->input('search.value');

        $activityreport = $this->activityreportservice->getReviewByRole($start,$length,$search);
        $count = $this->activityreportservice->countForApprovalByRole($search);

          return DataTables::of($activityreport)
                    ->addColumn('project', function($activityreport) {
                        return $activityreport->project->short_name;
                    })
                    ->addColumn('status', function($activityreport) {
                        return $activityreport->status=='approved' ? "<span class='badge badge-success'>".$activityreport->status."</span>" : "<span class='badge badge-warning'>".$activityreport->status."</span>";
                    })
                    ->addColumn('dates', function($activityreport) {
                        return getDateRange($activityreport->actual_start_date, $activityreport->actual_end_date);
                    })
                    ->addColumn('action', function($activityreport) {
                      return view('activity-report.action', compact('activityreport'));
                    })
                    ->rawColumns(['status'])
                    ->setTotalRecords($count)
                    ->skipPaging()
                    ->make(true);
        }

        return view('activity-report.for-review');
    }

    public function contributor(Request $request)
    {
        session(['side-nav' => 'nav-activity-report-contributor']);
        
       if($request->ajax())
        {
            $start = $request->input('start');
            $length = $request->input('length');
            $search = $request->input('search.value');

        $activityreport = $this->activityreportservice->getContributedByRole($start,$length,$search);
        $count = $this->activityreportservice->countContributedByRole($search);

          return DataTables::of($activityreport)
                    ->addColumn('project', function($activityreport) {
                        return $activityreport->project->short_name;
                    })
                    ->addColumn('status', function($activityreport) {
                        return $activityreport->status=='approved' ? "<span class='badge badge-success'>".$activityreport->status."</span>" : "<span class='badge badge-warning'>".$activityreport->status."</span>";
                    })
                    ->addColumn('dates', function($activityreport) {
                        return getDateRange($activityreport->actual_start_date, $activityreport->actual_end_date);
                    })
                    ->addColumn('action', function($activityreport) {
                      return view('activity-report.action', compact('activityreport'));
                    })
                    ->rawColumns(['status'])
                    ->setTotalRecords($count)
                    ->skipPaging()
                    ->make(true);
        }

        return view('activity-report.contributor');
    }
    
    public function forApproval(Request $request)
    {
        session(['side-nav' => 'nav-activity-report-approval']);
        
       if($request->ajax())
        {
            $start = $request->input('start');
            $length = $request->input('length');
            $search = $request->input('search.value');

        $activityreport = $this->activityreportservice->getForApprovalByRole($start,$length,$search);
        $count = $this->activityreportservice->countForApprovalByRole($search);

          return DataTables::of($activityreport)
                    ->addColumn('project', function($activityreport) {
                        return $activityreport->project->short_name;
                    })
                    ->addColumn('status', function($activityreport) {
                        return $activityreport->status=='approved' ? "<span class='badge badge-success'>".$activityreport->status."</span>" : "<span class='badge badge-warning'>".$activityreport->status."</span>";
                    })
                    ->addColumn('dates', function($activityreport) {
                        return getDateRange($activityreport->actual_start_date, $activityreport->actual_end_date);
                    })
                    ->addColumn('action', function($activityreport) {
                      return view('activity-report.action', compact('activityreport'));
                    })
                    ->rawColumns(['status'])
                    ->setTotalRecords($count)
                    ->skipPaging()
                    ->make(true);
        }

        return view('activity-report.for-approval');
    }

    public function create()
    {
        $projects = Project::isactive()->exceptco()->get();
        return view('activity-report.create', compact('projects'));
    }

    public function store(Request $request)
    {
        \DB::beginTransaction();

        try {

            $id = $this->activityreportservice->createActivityReport($request);

            $this->activityreportservice->syncProjectOutput($request->output, $id, false);

            $this->activityreportservice->syncProjectActivity($request->activity, $id, false);

            $this->activityreportservice->createActivityReportItems($id, $request);
        
            \DB::commit();

            flash('Activity Report has been successfully saved.')->success();

            return view('activity-report.index');

        } catch (QueryException $e) {
            \DB::rollback();

            abort(403, $e->getMessage());
 
        }
    }

    public function edit($id)
    {
        $id =  $id ? (isset(Hashids::decode($id)[0]) ? Hashids::decode($id)[0] : null) : null;

        $activityreport = $this->activityreportservice->findActivityReport($id);

        $projects = Project::isactive()->exceptco()->get();
        $outputs = ProjectOutput::all();
        $activities = ProjectActivity::all();

        return view('activity-report.edit', compact('activityreport','projects','outputs','activities'));
    }


    public function update(Request $request, $id)
    {

        $id =  $id ? (isset(Hashids::decode($id)[0]) ? Hashids::decode($id)[0] : null) : null;

        $activityreport = $this->activityreportservice->findActivityReport($id);

        \DB::beginTransaction();

        try {

             $areport = $this->activityreportservice->updateActivityReport($id, $request);

             $this->activityreportservice->deleteActivityReportItems($id);

             $this->activityreportservice->createActivityReportItems($id, $request);
        
            \DB::commit();

            $action = $request->action;

            if($action=='submit') {

                $this->activityreportservice->actionActivityReport($id, null, 'pending');

                $activityreport->notify(new ActivityReportQueued());
                if($activityreport->project->meal_id) {
                    $activityreport->project->meal->notify(new ActivityReportReviewerQueued($activityreport));
                }
                $this->mealmanager->notify(new ActivityReportReviewerQueued($activityreport));

                flash('Activity Report has been successfully submitted.')->success();
                return redirect()->route('activity-report.index');
            }

            if($action=='revise') {
                 $changes = $this->getChanges($areport);

                if($changes) {
                    $dirtyAttributes = "Updated the following sections: ".$changes;
                } else {
                    $dirtyAttributes = "Updated some items. Please review the items in the Challenges Met, Photos, or Annexes.";
                }
            
                $this->activityreportservice->actionActivityReport($id, $dirtyAttributes, 'updated');
            }


            flash('Activity Report has been successfully updated.')->success();

            return redirect()->back();

        } catch (QueryException $e) {
            \DB::rollback();

            abort(403, $e->getMessage());
 
        }
    }

    public function contribute(Request $request, $id)
    {

        $id =  $id ? (isset(Hashids::decode($id)[0]) ? Hashids::decode($id)[0] : null) : null;

        $activityreport = $this->activityreportservice->findActivityReport($id);

        \DB::beginTransaction();

        try {

             $areport = $this->activityreportservice->contributorUpdateActivityReport($id, $request);

             $this->activityreportservice->contributorDeleteActivityReportItems($id);

             $this->activityreportservice->contributorCreateActivityReportItems($id, $request);
        
            \DB::commit();

            $changes = $this->getChanges($areport);

            if($changes) {
                $dirtyAttributes = "Updated the following sections: ".$changes;
            } else {
                $dirtyAttributes = "Updated some items. Please review the items in the Challenges Met, Photos, or Annexes.";
            }

            $this->activityreportservice->actionActivityReport($id, $dirtyAttributes, 'updated');

            flash('Activity Report has been successfully updated.')->success();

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

        $activityreport = $this->activityreportservice->findActivityReport($id);

        $qr = QrCode::size(100)->generate(URL::route('activity-report.verify', Hashids::encode($activityreport->id)));

         if($activityreport->status!='approved') {

            $statuses = ['disapproved' => "Disapproved", 'revision' => 'For Revision', 'pending' => 'For Approval', 'reviewed' => 'For Approval', 'endorsed' => 'For Approval', 'active' => 'Preview'];

            $status = $statuses[$activityreport->status];
        } else {
            $status = '';
        }

        $pdf = PDF::setOptions(['isPhpEnabled' => true, 'isHtml5ParserEnabled' => true, 'isRemoteEnabled' => true, 'tempDir' => base_path(), 'chroot'  => base_path()])->loadView('activity-report.view-pdf', compact('activityreport','qr','status'))->setPaper('letter', 'portrait');

        $filename = 'ActivityReport'.$activityreport->activity_code.'_'.date('Y-m-d', strtotime(today())).'.pdf';

        return $pdf->stream($filename);
    }

    public function destroy($id)
    {
        $activityreport = $this->activityreportservice->findActivityReport($id);

        \DB::beginTransaction();

        try {
         
         $activityreport->projectoutputs()->detach();
         $activityreport->projectactivities()->detach();
         $activityreport->contributors()->detach();
         $activityreport->participants()->delete();
         $activityreport->challenges()->delete();
         $activityreport->photos()->delete();
         $activityreport->annexes()->delete();
         $activityreport->actions()->delete();
         $activityreport->delete();

         \DB::commit();

         flash('Activity Report has been successfully deleted.')->success();

         return redirect()->route('activity-report.index');

        } catch (QueryException $e) {
            \DB::rollback();

            abort(500, $e->getMessage());
        }
    }


    public function createReport($id)
    {
        session(['side-nav' => 'nav-activity-report']);

        $id =  $id ? (isset(Hashids::decode($id)[0]) ? Hashids::decode($id)[0] : null) : null;

        $activitydesign = $this->activitydesign->findOrFail($id);
        $reviewers = $activitydesign->pivotreviewers->pluck('id')->toArray();
        $contributors = $activitydesign->contributors->pluck('id')->toArray();

        \DB::beginTransaction();

        try {

            $id = $this->activityreportservice->createActivityReportByDesign($activitydesign);

            $this->activityreportservice->syncProjectOutput($activitydesign->projectoutputs->pluck('id'), $id, false);

            $this->activityreportservice->syncProjectActivity($activitydesign->projectactivities->pluck('id'), $id, false);

            $this->activityreportservice->createActivityReportParticipant($id, $activitydesign->participants->toArray());

            if($activitydesign->contributors->count() > 0) {
                $this->activityreportservice->assignActivityReportContributor($id, array_merge($reviewers,$contributors));
            } else {
                $this->activityreportservice->assignActivityReportContributor($id, $reviewers);
            }

        \DB::commit();

            $activityreport = $this->activityreportservice->findActivityReport($id);

            $activityreport->notify(new ActivityReportQueued());

            return redirect()->route('activity-report.edit', Hashids::encode($id));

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

        $activityreport = $this->activityreportservice->findActivityReport($id);

        return view('activity-report.show',compact('activityreport'));

    }

    public function addComment(Request $request, ActivityReport $activityreport)
    {

        \DB::beginTransaction();

        try {

            $newComment = $this->activityreportservice->actionActivityReport($activityreport->id, $request->comment);

            \DB::commit();

                if($activityreport->user_id!=auth()->user()->id) {
                    $this->notifyComment($activityreport->requester, $activityreport, $newComment);
                }

                if($activityreport->sups_id!=auth()->user()->id) {
                    $this->notifyComment($activityreport->supervisor, $activityreport, $newComment);
                }

                if($activityreport->project->meal_id && $activityreport->project->meal_id!=auth()->user()->id) {
                    $this->notifyComment($activityreport->project->meal, $activityreport, $newComment);
                }

                if($this->mealmanager->id!=auth()->user()->id) {
                    $this->notifyComment($this->mealmanager, $activityreport, $newComment);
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


    public function approval(Request $request)
    {

        if (!$request->activityreport_id) {
            abort(404,'Not Found');
         }

        $status = $request->status;
        try {
            \DB::beginTransaction();

                $this->activityreportservice->updateStatusByAction($request->activityreport_id, $request);

                $this->activityreportservice->actionActivityReport($request->activityreport_id, $request->comments, $status, auth()->user()->id);
                
            \DB::commit();

                $activityreport = $this->activityreportservice->findActivityReport($request->activityreport_id);

                if($status=='reviewed') {
                    $activityreport->supervisor->notify(new ActivityReportApproverQueued($activityreport));
                }

                if($status=="approved" || $status=="disapproved") {
                    $activityreport->notify(new ActivityReportQueued());
                }
                
                flash('Activity Report status has been successfully updated.')->success();
                return redirect()->back();

            } catch (QueryException $e) {
            \DB::rollback();

            abort(500, $e->getMessage());
 
        }

    }


    public function recall($id)
    {
        $id =  $id ? (isset(Hashids::decode($id)[0]) ? Hashids::decode($id)[0] : null) : null;

        $activityreport = $this->activityreportservice->findActivityReport($id);

        if ($activityreport->status!='pending') {
            flash('Action not allowed.')->error();
            return redirect()->back();
        }

        \DB::beginTransaction();

        try {

            $this->activityreportservice->recallActivityReport($activityreport->id);

            $this->activityreportservice->actionActivityReport($activityreport->id, null, 'recalled');
            
            \DB::commit();

            $action = 'recall';
            $activityreport = $this->activityreportservice->findActivityReport($id);
            $activityreport->notify(new ActivityReportQueued($action));
            if($activityreport->project->meal_id) {
                $activityreport->project->meal->notify(new ActivityReportReviewerQueued($activityreport, $action));
            }
            $this->mealmanager->notify(new ActivityReportReviewerQueued($activityreport, $action));
            $activityreport->supervisor->notify(new ActivityReportApproverQueued($activityreport, $action));

            flash('Activity Report has been successfully recalled.')->success();
            return redirect()->route('activity-report.index');

        } catch (QueryException $e) {
            \DB::rollback();

            abort(500, $e->getMessage());
        }
    }


    public function verify($id)
    {
        $id =  $id ? (isset(Hashids::decode($id)[0]) ? Hashids::decode($id)[0] : null) : null;

        $activityreport = $this->activityreportservice->findApprovedActivityReport($id);

        if (!$activityreport) {
            abort(404,'Not Found');
         }

        return view('activity-report.verify', compact('activityreport'));
    }


    private function notifyComment($recipient, $activityreport, $comment)
    {
        $recipient->notify(new ActivityReportCommentQueued($activityreport, $comment, auth()->user()->full_name));
    }

    private function getChanges($activityReport)
    {
        $array = array_keys($activityReport->getChanges());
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
