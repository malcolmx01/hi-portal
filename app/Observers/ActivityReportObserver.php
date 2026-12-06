<?php

namespace App\Observers;

use App\Models\ActivityReport;
use App\Models\User;
use App\Notifications\ActivityReport\ActivityReportUpdateQueued;

class ActivityReportObserver
{
    public $afterCommit = true;

    public function __construct()
    {
        $this->mealmanager = User::whereHas('roles', function($q){
                            $q->where('name','meal-manager');
                        })->first();
    }
    
    /**
     * Handle the ActivityReport "created" event.
     *
     * @param  \App\Models\ActivityReport  $activityReport
     * @return void
     */
    public function created(ActivityReport $activityReport)
    {
        //
    }

    /**
     * Handle the ActivityReport "updated" event.
     *
     * @param  \App\Models\ActivityReport  $activityReport
     * @return void
     */
    public function updated(ActivityReport $activityReport)
    {
        if($activityReport->status=='pending' || $activityReport->status=='reviewed') {
            if($activityReport->wasChanged()) {
                $changes = $this->getChanges($activityReport);
                if($changes) {
                    $activityReport->requester->notify(new ActivityReportUpdateQueued($activityReport, $changes, auth()->user()));
                    $activityReport->supervisor->notify(new ActivityReportUpdateQueued($activityReport, $changes, auth()->user()));

                    if($activityReport->project->meal_id) {
                        $activityReport->project->meal->notify(new ActivityReportUpdateQueued($activityReport, $changes, auth()->user()));
                    }

                    $this->mealmanager->notify(new ActivityReportUpdateQueued($activityReport, $changes, auth()->user()));

                    if($activityReport->contributors->count() > 0) {
                        foreach ($activityReport->contributors as $contributor) {
                            if($activityReport->supervisor->id!=$contributor->id && $activityReport->project->meal_id!=$contributor->id && $this->mealmanager->id!=$contributor->id){
                                $contributor->notify(new ActivityReportUpdateQueued($activityReport, $changes, auth()->user()));
                            }
                           
                        }
                    }
                }
            }
        }
    }

    /**
     * Handle the ActivityReport "deleted" event.
     *
     * @param  \App\Models\ActivityReport  $activityReport
     * @return void
     */
    public function deleted(ActivityReport $activityReport)
    {
        //
    }

    /**
     * Handle the ActivityReport "restored" event.
     *
     * @param  \App\Models\ActivityReport  $activityReport
     * @return void
     */
    public function restored(ActivityReport $activityReport)
    {
        //
    }

    /**
     * Handle the ActivityReport "force deleted" event.
     *
     * @param  \App\Models\ActivityReport  $activityReport
     * @return void
     */
    public function forceDeleted(ActivityReport $activityReport)
    {
        //
    }

    private function getChanges($activityDesign)
    {
         $array = array_keys($activityDesign->getChanges());

        if(in_array('status', $array)) {
            return false;
        }

        $arrayFields = ['actual_output', 'good_practices', 'activity_evaluation', 'feedback', 'next_steps', 'attendance_link', 'documentation_link','photos_link','slides_link','notes_link'];
        
        if (in_array($array[0], $arrayFields)) {

            $lastKey = array_key_last($array);

            if ($lastKey !== null) {
                unset($array[$lastKey]);
            }

            $string = implode(', ', $array);
            $string = str_replace('_', ' ', $string);
            $string = ucwords($string);
            return $string;

        } else {
            return false;
        }
        
    }
}
