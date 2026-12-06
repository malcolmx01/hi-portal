<?php

namespace App\Mail\ActivityDesign;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\URL;
use Hashids;
class ActivityDesignBudgetHolder extends Mailable
{
    use Queueable, SerializesModels;


    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($staff, $activitydesign)
    {
        $this->staff = $staff;
        $this->activitydesign = $activitydesign;
    }

    protected function url()
    {
        $showUrl = URL::route('activity-design.pdf',Hashids::encode($this->activitydesign->id));

        $approvalURl = URL::route('activity-design.show',Hashids::encode($this->activitydesign->id));

        return ['showUrl' => $showUrl, 'approvalURl' => $approvalURl];
    }


    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject('HI Activity Design: '.$this->activitydesign->activity_code.' submitted by '.$this->activitydesign->full_name.' - For Approval')
                    ->markdown('activity-design.emails.budget-holder-approval')
                    ->with([
                        'first_name' => $this->staff->first_name,
                        'url' => $this->url(),
                        'activitydesign' => $this->activitydesign,
                    ]);
    }
}
