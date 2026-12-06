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
class ActivityDesignApprovalResult extends Mailable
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

        return ['showUrl' => $showUrl];
    }

    protected function status()
    {
        if($this->activitydesign->status=='approved') {
            return 'Approved';
        } else {
            return 'Disapproved';
        }
    }


    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject('HI Activity Design: '.$this->activitydesign->activity_code.' - '.$this->status())
                    ->markdown('activity-design.emails.approval-result')
                    ->with([
                        'first_name' => $this->staff->first_name,
                        'url' => $this->url(),
                        'activitydesign' => $this->activitydesign,
                    ]);
    }
}
