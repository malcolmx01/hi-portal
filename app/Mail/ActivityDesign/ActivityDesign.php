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
class ActivityDesign extends Mailable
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
           $url = URL::route('activity-design.edit',Hashids::encode($this->staff->id));
        } else {
            $url = URL::route('activity-design.pdf',Hashids::encode($this->staff->id));
        }

        $recall = URL::route('activity-design.recall',Hashids::encode($this->staff->id));

        return ['url' => $url, 'recall' => $recall];

    }

    protected function status()
    {
        $status = '';
        $title = '';

        if($this->staff->status=="active") {
            $status = "Your activity design has been created successfully.";
            $title = "Created";
        }else {
            $status = "Your activity design has been submitted for review and approval.";
            $title = $this->staff->emergency ? "Pending Approval" : "Pending Review";
            
        }

        if($this->action=='recall') {
            $status = "Your activity design has been recalled successfully.";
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
        return $this->subject('HI Activity Design: '.$this->staff->activity_code.' - '.$this->status()['title'])
                    ->markdown('activity-design.emails.submit')
                    ->with([
                        'full_name' => $this->staff->full_name,
                        'url' => $this->url(),
                        'status' => $this->status()['status'],
                        'activitydesign' => $this->staff
                    ]);
    }
}
