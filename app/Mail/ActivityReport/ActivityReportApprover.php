<?php

namespace App\Mail\ActivityReport;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\URL;
use Hashids;
class ActivityReportApprover extends Mailable
{
    use Queueable, SerializesModels;


    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($staff, $activityreport, $action)
    {
        $this->staff = $staff;
        $this->activityreport = $activityreport;
        $this->action = $action;
    }

    protected function url()
    {
        $showUrl = URL::route('activity-report.pdf',Hashids::encode($this->activityreport->id));

        $approvalURl = URL::route('activity-report.show',Hashids::encode($this->activityreport->id));

        return ['showUrl' => $showUrl, 'approvalURl' => $approvalURl];
    }

    protected function status()
    {
        $title = '';

        if($this->action=='recall') {
            $title = $this->activityreport->activity_code.' - Recalled';
        } else {
            $title = $this->activityreport->activity_code.' submitted by '.$this->activityreport->full_name.' - For Approval';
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
        return $this->subject('HI Activity Report: '.$this->status()['title'])
                    ->markdown('activity-report.emails.approver')
                    ->with([
                        'first_name' => $this->staff->first_name,
                        'url' => $this->url(),
                        'activityreport' => $this->activityreport,
                    ]);
    }
}
