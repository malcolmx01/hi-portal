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
class ActivityDesignComment extends Mailable
{
    use Queueable, SerializesModels;


    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($staff, $activitydesign, array $comment, $commenter)
    {
        $this->staff = $staff;
        $this->activitydesign = $activitydesign;
        $this->comment = $comment;
        $this->commenter = $commenter;
    }

    protected function url()
    {
        
        return URL::route('activity-design.show',Hashids::encode($this->activitydesign->id));

    }


    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject('HI Activity Design: '.$this->activitydesign->activity_code.' comments added by '.$this->commenter)
                    ->markdown('activity-design.emails.comment')
                    ->with([
                        'first_name' => $this->staff->first_name,
                        'comments' => $this->comment['comment'],
                        'date' => $this->comment['date'],
                        'commenter' => $this->commenter,
                        'url' => $this->url(),
                        'activitydesign' => $this->activitydesign
                    ]);
    }
}
