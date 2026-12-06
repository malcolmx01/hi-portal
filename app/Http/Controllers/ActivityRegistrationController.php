<?php

namespace App\Http\Controllers;

use App\Models\ActivityParticipant;
use App\Models\Region;
use App\Services\ActivityService;
use App\Services\ParticipantService;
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

class ActivityRegistrationController extends Controller
{

    public function __construct(ActivityService $activityservice, ParticipantService $participantservice, ActivityParticipant $activityparticipant) 
    {

        $this->activityservice = $activityservice;
        $this->participantservice = $participantservice;
        $this->activityparticipant = $activityparticipant;

        ini_set('max_execution_time', 0);
        ini_set('memory_limit', '256M');
       
    }

    public function index(Request $request, $id)
    {
        session(['side-nav' => 'nav-activity']);

        $id =  $id ? (isset(Hashids::decode($id)[0]) ? Hashids::decode($id)[0] : null) : null;

        $activity = $this->activityservice->findActivityById($id);
        $participant = $this->participantservice->getByIds($activity->participants->pluck('id'));

        if ($request->ajax()) {
            return DataTables::of($participant)
                ->addColumn('full_name', function ($participant) {
                    return mb_strtoupper($participant->full_name, 'UTF-8'); 
                })
                ->addColumn('sex', function ($participant) {
                    return $participant->gender;
                })
                ->addColumn('location', function ($participant) {
                    return $participant->location;
                })
                ->addColumn('action', function ($participant) use ($activity) {
                    return view('activity.registration.action', compact('participant', 'activity'));
                })
                ->addIndexColumn()
                ->make(true);

        }

        $regions = Region::whereHas('participants', function ($query) {
                        $query->where('region_id','!=',null);
                    })->get();
        return view('activity.registration.index', compact('activity','regions'));
    }


    public function addParticipantSearch(Request $request)
    {
        $search = $request->get('q');

        $result = $this->participantservice->searchParticipant($search);

        return json_encode($result);
    }

    public function addParticipantStore(Request $request)
    {

        $date = Carbon::now();
        $activity = $this->activityservice->findActivityById($request->activity_id);
        $activity_participant = $this->activityparticipant->where('participant_id', $request->participant_id)->where('activity_id', $request->activity_id)->first();

        if ($activity_participant) {
            flash('This participant is already registered.')->info();
            return redirect()->back();

        } else {
            $activity->participants()->attach($request->participant_id);
            flash('Participant successfully added.')->success();
            return redirect()->back();
        }

    }

    public function addLocationParticipantStore(Request $request)
    {

        $date = Carbon::now();
        $activity = $this->activityservice->findActivityById($request->activity_id);
        $activity_participant = $this->activityparticipant->where('activity_id', $request->activity_id)->first();

        if($request->barangay_id) {
            $participants = $this->participantservice->getByBarangayId($request->barangay_id);
        } elseif ($request->city_id) {
            $participants = $this->participantservice->getByCityId($request->city_id);
        } elseif ($request->province_id) {
            $participants = $this->participantservice->getByProvinceId($request->province_id);
        } else {
            $participants = $this->participantservice->getByRegionId($request->region_id);
        }

        if ($participants->count()==0) {
            flash('No participants found in the selected location.')->info();
            return redirect()->back();
        }

        $activity->participants()->sync($participants->pluck('id'), false);

        flash('Participants successfully added.')->success();
        return redirect()->back();

    }

    public function deleteParticipant(Request $request)
    {

        $data = explode('_', $request->id);

        $activity_participant = $this->activityparticipant->where('participant_id', $data[0])->where('activity_id', $data[1])->first();

        $activity_participant->delete();

        flash('Participant has been successfully removed.')->success();
        return redirect()->back();
    }

    public function deleteAllParticipant(Request $request)
    {
        $activity = $this->activityservice->findActivityById($request->id);

        $activity->participants()->sync(array());

        flash('All participants have been successfully removed.')->success();
        return redirect()->back();
    }


    public function attendanceTemplateDownload($id, $level)
    {

        $activity = $this->activityservice->findActivityById($id);

        if($activity->activity_type==2) {
            $spreadsheet = IOFactory::load(public_path("templates/Distribution List Template.xlsx"));
        } else {
            $spreadsheet = IOFactory::load(public_path("templates/Attendance Sheet Template.xlsx"));
        }
        

        if($level=='barangay') {
            $barangays = $activity->participants->groupBy('barangay_id')->all();
            $filename = $this->attendanceBarangay($activity, $barangays, $spreadsheet);
        } elseif ($level=='city') {
            $cities = $activity->participants->groupBy('city_id')->all();
            $filename = $this->attendanceCity($activity, $cities, $spreadsheet);
        } elseif ($level=='province') {
            $provinces = $activity->participants->groupBy('province_id')->all();
            $filename = $this->attendanceProvince($activity, $provinces, $spreadsheet);
        } elseif ($level=='region') {
            $regions = $activity->participants->groupBy('region_id')->all();
            $filename = $this->attendanceRegion($activity, $regions, $spreadsheet);
        } else {
            $filename = $this->attendanceNational($activity, $spreadsheet);
        }

        $writer = IOFactory::createWriter($spreadsheet, "Xlsx");
        $response =  new StreamedResponse(
         function () use ($writer) {
             $writer->save('php://output');
         }
        );
        $response->headers->set('Content-Type', 'application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        $response->headers->set('Content-Disposition', 'attachment;filename="'.$filename.'"');
        $response->headers->set('Cache-Control','max-age=0');

        return $response;

    }

    private function attendanceNational($activity, $spreadsheet)
    {
        if($activity->participants->count() > 0) {

            $sheet = $spreadsheet->getActiveSheet();
            $sheet->setCellValue('B2', "Region:");
            $sheet->setCellValue('K2', "");

            $this->setCellData($activity->participants, $activity, $sheet);
        }

        return $activity->activity_code.'_national_template.xlsx';

    }

    private function attendanceRegion($activity, $regions, $spreadsheet)
    {
        if($activity->participants->count() > 0) {
            foreach ($regions as $participants) {
                $region = preg_replace('/[^a-z0-9]/i', '_', $participants[0]->region->short_name);
                $new_sheet = clone $spreadsheet->getSheetByName("Template");
                $new_sheet->setTitle($region);
                $spreadsheet->addSheet($new_sheet);
                $spreadsheet->setActiveSheetIndexByName($region);
                $sheet = $spreadsheet->getActiveSheet();

                $sheet->setCellValue('B2', "Region:");
                $sheet->setCellValue('K2', "");
                $sheet->setCellValue('C2', mb_strtoupper($participants[0]->region->short_name, 'UTF-8'));

                $this->setCellData($participants, $activity, $sheet);
            }
        }

        return $activity->activity_code.'_regional_template.xlsx';

    }

    private function attendanceProvince($activity, $provinces, $spreadsheet)
    {
        if($activity->participants->count() > 0) {
            foreach ($provinces as $participants) {
                $province = preg_replace('/[^a-z0-9]/i', '_', $participants[0]->province->name);
                $new_sheet = clone $spreadsheet->getSheetByName("Template");
                $new_sheet->setTitle($province);
                $spreadsheet->addSheet($new_sheet);
                $spreadsheet->setActiveSheetIndexByName($province);
                $sheet = $spreadsheet->getActiveSheet();

                $sheet->setCellValue('B2', "Province:");
                $sheet->setCellValue('K2', "Region:");
                $sheet->setCellValue('C2', mb_strtoupper($participants[0]->province->name, 'UTF-8'));
                $sheet->setCellValue('L2', mb_strtoupper($participants[0]->region->short_name, 'UTF-8'));

                $this->setCellData($participants, $activity, $sheet);
            }
        }

        return $activity->activity_code.'_province_template.xlsx';

    }

    private function attendanceCity($activity, $cities, $spreadsheet)
    {
    
        if($activity->participants->count() > 0) {
            foreach ($cities as $participants) {
                $city_name = $participants[0]->city->name;
                $province_name = $participants[0]->province->name;

                $title = $city_name ? preg_replace('/[^a-z0-9]/i', '_', $city_name) : "No_City";
                $city = $city_name ? mb_strtoupper($city_name, 'UTF-8') : "";
                $province = $province_name ? mb_strtoupper($province_name, 'UTF-8') : "";
                $new_sheet = clone $spreadsheet->getSheetByName("Template");
                $new_sheet->setTitle($title);
                $spreadsheet->addSheet($new_sheet);
                $spreadsheet->setActiveSheetIndexByName($title);
                $sheet = $spreadsheet->getActiveSheet();

                $sheet->setCellValue('B2', "City/Municipality:");
                $sheet->setCellValue('K2', "Province:");
                $sheet->setCellValue('C2', $city);
                $sheet->setCellValue('L2', $province);

                $this->setCellData($participants, $activity, $sheet);
            }
        } 

        return $activity->activity_code.'_city_mun_template.xlsx';

    }

    private function attendanceBarangay($activity, $barangays, $spreadsheet)
    {

        if($activity->participants->count() > 0) {

            foreach ($barangays as $participants) {
                $brgy_name = $participants[0]->barangay->name;
                $city_name = $participants[0]->city->name;

                $title = $brgy_name ? preg_replace('/[^a-z0-9]/i', '_', $brgy_name) : 'No_Barangay';
                $barangay = $brgy_name ? mb_strtoupper($brgy_name, 'UTF-8') : "";
                $city =  $city_name ? mb_strtoupper($city_name, 'UTF-8') : "";
                $new_sheet = clone $spreadsheet->getSheetByName("Template");
                $new_sheet->setTitle($title);
                $spreadsheet->addSheet($new_sheet);
                $spreadsheet->setActiveSheetIndexByName($title);
                $sheet = $spreadsheet->getActiveSheet();

                $sheet->setCellValue('B2', "Barangay:");
                $sheet->setCellValue('K2', "City/Municipality:");
                $sheet->setCellValue('C2', $barangay);
                $sheet->setCellValue('L2', $city);

                $this->setCellData($participants, $activity, $sheet);
               
 
            }
        } 

        return $activity->activity_code.'_barangay_template.xlsx';

    }

    private function setCellData($participants, $activity, $sheet)
    {
        $sheet->setCellValue('C4', $activity->activity_title);
        $sheet->setCellValue('L4', $activity->activity_code);
        $sheet->setCellValue('C5', date('M d, Y', strtotime($activity->start_date)));
        $sheet->setCellValue('G5', date('M d, Y', strtotime($activity->end_date)));
        $row = 9;
        $num=1;
        foreach ($participants->sortBy('last_name') as $participant) {
            $sheet->setCellValue('A'.$row, $num);
            $sheet->setCellValue('B'.$row, mb_strtoupper($participant->first_name, 'UTF-8'));
            $sheet->setCellValue('C'.$row, mb_strtoupper($participant->middle_name, 'UTF-8'));
            $sheet->setCellValue('D'.$row, mb_strtoupper($participant->last_name, 'UTF-8'));
            $sheet->setCellValue('E'.$row, mb_strtoupper($participant->extension_name, 'UTF-8'));
            $sheet->setCellValue('F'.$row, $participant->age);
            $sheet->setCellValue('G'.$row, ($participant->gender_id=1 ? 'M' : 'F') );
            $sheet->setCellValue('H'.$row, $participant->disability->short_name);
            $sheet->setCellValue('I'.$row, $participant->designation);
            $sheet->setCellValue('J'.$row, $participant->cellno);
            $row++;
            $num++;
        }
    }

}
