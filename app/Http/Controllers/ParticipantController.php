<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests;
use App\Models\DisabilityCause;
use App\Models\DisabilityType;
use App\Models\Participant;
use App\Models\ParticipantType;
use App\Models\Project;
use App\Models\Region;
use App\Models\WgqChoice;
use App\Services\ParticipantService;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Yajra\DataTables\DataTables;


class ParticipantController extends Controller
{

    public function __construct(ParticipantService $participantservice)
    {
        $this->participantservice = $participantservice;
    }

    public function index(Request $request)
    {
        session()->forget('search_query');
        session(['side-nav' => 'nav-participant']);
        
        if($request->ajax())
        {
            $start = $request->input('start');
            $length = $request->input('length');

            $participant = $this->participantservice->getByUserRole($start, $length);
            $count = $this->participantservice->countByUserRole();
            return DataTables::of($participant)
                ->addColumn('full_name', function($participant) {
                          return ucwords($participant->full_name);
                        })
                 ->addColumn('gender', function($participant) {
                    return $participant->gender; 
                })
                ->addColumn('project', function($participant) {
                    return $participant->project->short_name;
                })
                ->addColumn('province', function($participant) {
                    return $participant->province->name.", ".$participant->region->short_name;
                })
                ->addColumn('action', function($participant) {
                  return view('participant.action', compact('participant'));
                })
                ->rawColumns(['action'])
                ->setTotalRecords($count)
                ->skipPaging()
                ->make(true);
            
        }

        return view('participant.index');
    }


    public function create()
    {
        $projects = Project::isactive()->exceptco()->get();

        $regions = Region::all();

        $disability_types = DisabilityType::all();

        $participant_types = ParticipantType::all();

        $wgq_chocies = WgqChoice::all();

        $disability_causes = DisabilityCause::all();

        return view('participant.create', compact('projects','regions','disability_types','participant_types','wgq_chocies','disability_causes'));
    }

    public function store(Request $request)
    {
        \DB::beginTransaction();

        try {

            $this->participantservice->createParticipantProfile($request);

            \DB::commit();

            flash('Participant profile has been successfully created')->success();

            return redirect()->route('participant.index');

        } catch (QueryException $e) {
            \DB::rollback();

            abort(500, $e->getMessage());
 
        }
    }

    public function edit($id)
    {
        $participant = $this->participantservice->findById($id);

        $projects = Project::isactive()->exceptco()->get();

        $regions = Region::all();

        $disability_types = DisabilityType::all();

        $participant_types = ParticipantType::all();

        $wgq_chocies = WgqChoice::all();

        $disability_causes = DisabilityCause::all();

        return view('participant.edit', compact('projects','regions','participant','disability_types','participant_types','wgq_chocies','disability_causes'));
    }


    public function update(Request $request, $id)
    {

        \DB::beginTransaction();

        try {

            $this->participantservice->updateParticipantProfile($request, $id);
            
            \DB::commit();


            flash('Participant profile has been updated successfully')->success();

            return redirect()->route('participant.edit', $id);

        } catch (QueryException $e) {
            \DB::rollback();

            abort(500, $e->getMessage());
 
        }
    }

    public function search(Request $request)
    {

      session(['search_query' => $request->full_text_search_query, 'side-nav' => 'nav-participant']);

      return redirect()->route('participant.result');
    }
  
     public function searchResult(Request $request)
    {

      $query = session('search_query');

      if($query)
      {
        $participants = $this->participantservice->search($query);
      } else {
        return redirect()->route('participant.index');
      }

      // if($request->ajax())
      //   {
      //     return DataTables::of($participant)
      //          ->addColumn('full_name', function($participant) {
      //                     return ucwords($participant->full_name);
      //                   })
      //            ->addColumn('gender', function($participant) {
      //               return $participant->gender; 
      //           })
      //           ->addColumn('project', function($participant) {
      //               return $participant->project->short_name;
      //           })
      //           ->addColumn('action', function($participant) {
      //             return view('participant.action', compact('participant'));
      //           })
      //           ->rawColumns(['action'])
      //           ->skipPaging()
      //           ->make(true);
            
      //   }


        return view('participant.search-result', compact('participants'));

    }


    public function destroy($id)
    {
        \DB::beginTransaction();

        try {
            $participant = $this->participantservice->findById($id);

            $participant->delete();

         \DB::commit();

         flash("Participant's record has been successfully deleted.")->success();

         return redirect()->back();

        } catch (QueryException $e) {
            \DB::rollback();

            abort(500, $e->getMessage());
        }
    }
   
}
