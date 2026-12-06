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
class ActivityDesignContributor extends Mailable
{
    use Queueable, SerializesModels;


    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($staff, $activitydesign, $action)
    {
        $this->staff = $staff;
        $this->activitydesign = $activitydesign;
        $this->action = $action;
    }

    protected function url()
    {

        $showUrl = URL::route('activity-design.pdf',Hashids::encode($this->activitydesign->id));

        $approvalURl = URL::route('activity-design.show',Hashids::encode($this->activitydesign->id));

        return ['showUrl' => $showUrl, 'approvalURl' => $approvalURl];
    }


    protected function status()
    {
        $title = '';

        if($this->action=='recall') {
            $title = $this->activitydesign->activity_code.' - Recalled';
        } else {
            $title = $this->activitydesign->activity_code.' submitted by '.$this->activitydesign->full_name.' - For Review';
        }

        return ['title' => $title];

    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject('HI Activity Design: '.$this->status()['title'])
                    ->markdown('activity-design.emails.contributor')
                    ->with([
                        'full_name' => $this->staff->full_name,
                        'url' => $this->url(),
                        'activitydesign' => $this->activitydesign
                    ]);
    }
}
