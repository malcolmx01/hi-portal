<?php

namespace App\Notifications\ActivityReport;

use App\Mail\ActivityReport\ActivityReportComment as Mailable;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ActivityReportCommentQueued extends Notification implements ShouldQueue
{
    use Queueable;

    private $activityreport;
    private $comment;
    private $commenter;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct($activityreport, array $comment, $commenter)
    {
         $this->activityreport = $activityreport;
         $this->comment = $comment;
         $this->commenter = $commenter;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable)
    {
        return (new Mailable($notifiable, $this->activityreport, $this->comment, $this->commenter))->to($notifiable->email);
    }

    /**
     * Get the array representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function toArray($notifiable)
    {
        return [
            //
        ];
    }
}
