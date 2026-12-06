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
class ActivityReport extends Mailable
{
    use Queueable, SerializesModels;


    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($staff, $action)
    {
        $this->staff = $staff;
        $this->action = $action;
    }

    protected function url()
    {
        
        if($this->staff->status=="active") {
           $url = URL::route('activity-report.edit',Hashids::encode($this->staff->id));
        } else {
            $url = URL::route('activity-report.pdf',Hashids::encode($this->staff->id));
        }

        $recall = URL::route('activity-report.recall',Hashids::encode($this->staff->id));

        return ['url' => $url, 'recall' => $recall];

    }

    protected function status()
    {
        $status = '';
        $title = '';

        if($this->staff->status=="active") {
            $status = "Your activity report has been created successfully.";
            $title = "Created";
        }else if($this->staff->status=="approved"){
            $status = "Your activity report has been approved.";
            $title = "Approved";
        }else if($this->staff->status=="disapproved"){
            $status = "Your activity report has been disapproved.";
            $title = "Disapproved";
        }else {
            $status = "Your activity report has been submitted for review and approval.";
            $title = "Pending Approval";
            
        }

        if($this->action=='recall') {
            $status = "Your activity report has been recalled successfully.";
            $title = "Recalled";
        }

        return ['status' => $status, 'title' => $title];
    }


    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject('HI Activity Report: '.$this->staff->activity_code.' - '.$this->status()['title'])
                    ->markdown('activity-report.emails.submit')
                    ->with([
                        'full_name' => $this->staff->full_name,
                        'url' => $this->url(),
                        'status' => $this->status()['status'],
                        'activityreport' => $this->staff
                    ]);
    }
}
