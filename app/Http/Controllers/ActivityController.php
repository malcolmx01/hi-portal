<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Region;
use App\Services\ActivityService;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Vinkla\Hashids\Facades\Hashids;
use Yajra\DataTables\DataTables;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class ActivityController extends Controller
{

    public function __construct(ActivityService $activityservice) 
    {

        $this->activityservice = $activityservice;

        ini_set('max_execution_time', 0);
        ini_set('memory_limit', '256M');
       
    }

    public function index(Request $request)
    {
        session(['side-nav' => 'nav-activity']);

        if($request->ajax())
        {
          
          $start = $request->input('start');
          $length = $request->input('length');
          $search = $request->input('search.value');
          $limit = $start+$length;
          $filter = $request->filter;
          $activity = $this->activityservice->validateUserRole($limit, $search, $filter, $start, $length);
          $count = $this->activityservice->countByUserRole($search, $filter);
          return DataTables::of($activity)
                   ->addColumn('project', function($activity) {
                                return $activity->project->short_name; 
                            })
                    ->addColumn('manager', function($activity) {
                                return $activity->manager->fullname; 
                            })
                   ->addColumn('date_range', function($activity) {
                        return $activity->dateRange(); 
                    })
                    ->addColumn('action', function($activity) {
                      return view('activity.action', compact('activity'));
                    })
                    ->setTotalRecords($count)
                    ->skipPaging()
                    ->make(true);
        }

        return view('activity.index');
    }


    public function create()
    {
        $projects = Project::isactive()->exceptco()->get();

        $regions = Region::all();
        
        return view('activity.create', compact('projects','regions'));
    }
    
    public function store(Request $request)
    {

        \DB::beginTransaction();

        try {

             $this->activityservice->createActivity($request);
        
            \DB::commit();

           
            flash('Activity has been successfully created.')->success();
            return redirect()->route('activity.index');

        } catch (QueryException $e) {
            \DB::rollback();

            abort(500, $e->getMessage());
 
        }
    }

    public function edit($id)
    {
        $id =  $id ? (isset(Hashids::decode($id)[0]) ? Hashids::decode($id)[0] : null) : null;

        $activity = $this->activityservice->findActivityById($id);

        $projects = Project::isactive()->exceptco()->get();

        $regions = Region::all();
        
        return view('activity.edit', compact('activity','projects','regions'));
    }

    public function update(Request $request, $id)
    {

        $id =  $id ? (isset(Hashids::decode($id)[0]) ? Hashids::decode($id)[0] : null) : null;

        $activity = $this->activityservice->findActivityById($id);

        \DB::beginTransaction();

        try {

             $this->activityservice->updateActivity($id, $request);
        
            \DB::commit();

           
            flash('Activity has been successfully updated.')->success();
            return redirect()->back();

        } catch (QueryException $e) {
            \DB::rollback();

            abort(500, $e->getMessage());
 
        }
    }


    public function destroy($id)
    {
        $activity = $this->activityservice->findActivityById($id);

        \DB::beginTransaction();

        try {
            
         $activity->participants()->sync(array());
         $activity->delete();

         \DB::commit();

         flash('Activity has been successfully deleted.')->success();

         return redirect()->route('activity.index');

        } catch (QueryException $e) {
            \DB::rollback();

            abort(500, $e->getMessage());
        }
    }


    public function getActivityQrCode($id, $link)
    {
        $id = $id ? (isset(Hashids::decode($id)[0]) ? Hashids::decode($id)[0] : null) : null;

        $activity = $this->activityservice->findActivityById($id);

        if($link=='pre_test') {
            $url = $activity->pre_test;
        } elseif($link=='post_test') {
            $url = $activity->post_test;
        } elseif($link=='tna') {
            $url = $activity->tna;
        } else {
            $url = $activity->registration;
        }

        $qr = QrCode::size(200)->generate($url);

        return view('activity.activity-link-qr', compact('activity', 'qr', 'url','link'));

    }


}
