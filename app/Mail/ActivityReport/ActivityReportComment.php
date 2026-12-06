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
class ActivityReportComment extends Mailable
{
    use Queueable, SerializesModels;


    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($staff, $activityreport, array $comment, $commenter)
    {
        $this->staff = $staff;
        $this->activityreport = $activityreport;
        $this->comment = $comment;
        $this->commenter = $commenter;
    }

    protected function url()
    {
        
        return URL::route('activity-report.show',Hashids::encode($this->activityreport->id));

    }


    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject('HI Activity Report: '.$this->activityreport->activity_code.' comments added by '.$this->commenter)
                    ->markdown('activity-report.emails.comment')
                    ->with([
                        'first_name' => $this->staff->first_name,
                        'comments' => $this->comment['comment'],
                        'date' => $this->comment['date'],
                        'commenter' => $this->commenter,
                        'url' => $this->url(),
                        'activityreport' => $this->activityreport
                    ]);
    }
}
