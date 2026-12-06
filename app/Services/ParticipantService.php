<?php

namespace App\Services;

use App\Models\Participant;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class ParticipantService
{
	public function __construct(Participant $participant)
	{
		$this->participant = $participant;
	}

	public function getByUserRole($start, $length)
	{
		$participants = $this->getAll($start, $length);

		// if(auth()->user()->hasRole('superadministrator') || auth()->user()->project_id == 1) {
    //     $participants = $this->getAll($start, $length);
    // } else {
    //     $participants = $this->getByProject($start, $length);
    // }

    return $participants;
	}

	public function getAll($start, $length)
	{
		return $this->participant->with('project','activities','province','region')->orderBy('created_at', 'desc')->offset($start)->limit($length)->get();

	}

	public function getByIds($id)
	{
		return $this->participant->with('region','province','city','barangay')->whereIn('id',$id)->get();

	}

	public function getByProject($start, $length)
	{
		return $this->participant->with('project','activities','province','region')->where('project_id',auth()->user()->project_id)->orderBy('created_at', 'desc')->offset($start)->limit($length)->get();
	}

	public function getByRegionId($id)
	{
		return $this->participant->where('region_id',$id)->toBase()->get();
	}

	public function getByProvinceId($id)
	{
		return $this->participant->where('province_id',$id)->toBase()->get();
	}

	public function getByCityId($id)
	{
		return $this->participant->where('city_id',$id)->toBase()->get();
	}

	public function getByBarangayId($id)
	{
		return $this->participant->where('barangay_id',$id)->toBase()->get();
	}


	public function countByUserRole()
	{

		$participants = $this->countAll();
		
		// if(auth()->user()->hasRole('superadministrator') || auth()->user()->project_id == 1) {
    //     $participants = $this->countAll();
    // } else {
    //     $participants = $this->countByProject();
    // }

    return $participants;
	}

	public function countAll()
	{
		return $this->participant->toBase()->count();
	}

	public function countByProject()
	{
		return $this->participant->where('project_id',auth()->user()->project_id)->toBase()->count();
	}

	public function findById($id)
	{
		return $this->participant->findOrFail($id);
	}


	public function createParticipantProfile($request)
	{

		$latestParticipant = $this->findLatestParticipant();
    $last_number = $latestParticipant ? mb_substr($latestParticipant->puid, 4) : 0;
    $next_number = str_pad((int)$last_number + 1, 6, '0', STR_PAD_LEFT); 
    $columns = ['hh_f_5','hh_f_6','hh_f_18','hh_f_50','hh_f_60','hh_m_5','hh_m_6','hh_m_18','hh_m_50','hh_m_60',
  							'v_hh_female','v_old','v_child','v_osy','v_medical','v_ip','v_solo_parent','v_lactating',
  							'wgq_seeing','wgq_hearing','wgq_mobility','wgq_cognitive','wgq_selfcare','wgq_communication'];

		$attributes = [
			"first_name" => mb_strtoupper($request->first_name, 'UTF-8'),
  		"middle_name" => mb_strtoupper($request->middle_name, 'UTF-8'),
  		"last_name" => mb_strtoupper($request->last_name, 'UTF-8'),
  		"extension_name" => mb_strtoupper($request->extension_name, 'UTF-8'),
			'cellno' => $request->cellno,
			'gender_id' => $request->gender_id,
			'age' => $request->age,
			'birth_date' => $request->birth_date==null ? null : date('Y-m-d', strtotime($request->birth_date)),
			'participant_type_id' => $request->participant_type_id,
			'puid' => date('Y').$next_number,
			'project_id' => $request->project_id,
      'region_id' => $request->region_id,
      'province_id' => $request->province_id,
      'city_id' => $request->city_id,
      'barangay_id' => $request->barangay_id,
      'office' => $request->office,
			'designation' => $request->designation,
			'disability_type_id' => $request->disability_type_id,
			'disability_cause' => $request->disability_cause,
			'representative_name' => $request->representative_name,
			'year' => date('Y'),
			'isactive' => 1,
			'created_at' => Carbon::now(),
			'updated_at' => Carbon::now(),
		];

		foreach ($columns as $column) {
      if($request->has($column)) {
        $attributes[$column] = $request->$column;
      }
    }

		$this->participant->insert($attributes);
	}


	public function updateParticipantProfile($request, $id)
	{
		$columns = ['hh_f_5','hh_f_6','hh_f_18','hh_f_50','hh_f_60','hh_m_5','hh_m_6','hh_m_18','hh_m_50','hh_m_60',
  							'v_hh_female','v_old','v_child','v_osy','v_medical','v_ip','v_solo_parent','v_lactating',
  							'wgq_seeing','wgq_hearing','wgq_mobility','wgq_cognitive','wgq_selfcare','wgq_communication'];
		$attributes = [
			"first_name" => mb_strtoupper($request->first_name, 'UTF-8'),
  		"middle_name" => mb_strtoupper($request->middle_name, 'UTF-8'),
  		"last_name" => mb_strtoupper($request->last_name, 'UTF-8'),
  		"extension_name" => mb_strtoupper($request->extension_name, 'UTF-8'),
			'cellno' => $request->cellno,
			'gender_id' => $request->gender_id,
			'age' => $request->age,
			'birth_date' => $request->birth_date==null ? null : date('Y-m-d', strtotime($request->birth_date)),
			'participant_type_id' => $request->participant_type_id,
			'project_id' => $request->project_id,
      'region_id' => $request->region_id,
      'province_id' => $request->province_id,
      'city_id' => $request->city_id,
      'barangay_id' => $request->barangay_id,
      'office' => $request->office,
			'designation' => $request->designation,
			'disability_type_id' => $request->disability_type_id,
			'disability_cause' => $request->disability_cause,
			'representative_name' => $request->representative_name,
			'updated_at' => Carbon::now(),
		];

		foreach ($columns as $column) {
      $attributes[$column] = $request->has($column) ? $request->$column : null;
    }

		$this->participant->find($id)->update($attributes);
	}

	public function search($query)
  {

  	return $this->participant->search($query)->get();

    // if(auth()->user()->hasRole('superadministrator') || auth()->user()->project_id == 1) {

    //   return $this->participant->search($query)->get();

    // } else {
     
    //   return $this->participant->where('project_id', auth()->user()->project_id)->search($query)->get();
      
    // }

  }

  private function findLatestParticipant() 
  {
      return $this->participant->where('year', date('Y'))->orderBy('id','desc')->first();

  }


  public function searchParticipant($query)
 	{

 		return $this->participant->select('participants.id as id',DB::raw("CONCAT(participants.first_name,' ',participants.last_name,' (',participants.puid,')',' - ',ref_region.short_name) as text"))
		->leftJoin('ref_region', 'participants.region_id', '=', 'ref_region.id')
		->where(function ($q) use ($query) {
		    $q->where('first_name', 'LIKE', '%'. $query. '%')
		     	->orWhere('last_name', 'LIKE', '%'. $query. '%')
		     	->orWhereRaw("CONCAT(first_name, ' ', last_name) LIKE '%".$query."%' ");
		})
		->orderBy('first_name', 'asc')
		->paginate(100);

  }



}


