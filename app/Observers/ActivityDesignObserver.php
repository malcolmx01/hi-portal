<?php

namespace App\Observers;

use App\Models\ActivityDesign;
use App\Notifications\ActivityDesign\ActivityDesignUpdateQueued;

class ActivityDesignObserver
{

    public $afterCommit = true;

    /**
     * Handle the ActivityDesign "created" event.
     *
     * @param  \App\Models\ActivityDesign  $activityDesign
     * @return void
     */
    public function created(ActivityDesign $activityDesign)
    {
        //
    }

    /**
     * Handle the ActivityDesign "updated" event.
     *
     * @param  \App\Models\ActivityDesign  $activityDesign
     * @return void
     */
    public function updated(ActivityDesign $activityDesign)
    {   

        if($activityDesign->status=='pending' || $activityDesign->status=='reviewed' || $activityDesign->status=='endorsed') {
            if($activityDesign->wasChanged()) {
                $changes = $this->getChanges($activityDesign);
                if($changes) {
                    $activityDesign->requester->notify(new ActivityDesignUpdateQueued($activityDesign, $changes, auth()->user()));
                    $activityDesign->supervisor->notify(new ActivityDesignUpdateQueued($activityDesign, $changes, auth()->user()));

                    foreach ($activityDesign->reviewers as $reviewer) {
                        if($activityDesign->supervisor->id!=$reviewer->user->id) {
                            $reviewer->user->notify(new ActivityDesignUpdateQueued($activityDesign, $changes, auth()->user()));
                        }
                    }

                    if($activityDesign->contributors->count() > 0) {
                        foreach ($activityDesign->contributors as $contributor) {
                            if($activityDesign->supervisor->id!=$contributor->id && !$activityDesign->pivotreviewers->contains($contributor->id)) {
                                $contributor->notify(new ActivityDesignUpdateQueued($activityDesign, $changes, auth()->user()));
                            }
                        }
                    }
                }
            }
        }

        
        
    }


    /**
     * Handle the ActivityDesign "deleted" event.
     *
     * @param  \App\Models\ActivityDesign  $activityDesign
     * @return void
     */
    public function deleted(ActivityDesign $activityDesign)
    {
        //
    }

    /**
     * Handle the ActivityDesign "restored" event.
     *
     * @param  \App\Models\ActivityDesign  $activityDesign
     * @return void
     */
    public function restored(ActivityDesign $activityDesign)
    {
        //
    }

    /**
     * Handle the ActivityDesign "force deleted" event.
     *
     * @param  \App\Models\ActivityDesign  $activityDesign
     * @return void
     */
    public function forceDeleted(ActivityDesign $activityDesign)
    {
        //
    }

    private function getChanges($activityDesign)
    {
        $arrayFields = ['rationale', 'objectives', 'expected_output', 'activity_agenda', 'materials', 'human_resources', 'logistical_need', 'risk', 'mitigation_plan'];

        $array = array_keys($activityDesign->getChanges());

        if(in_array('status', $array)) {
            return false;
        }
        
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
