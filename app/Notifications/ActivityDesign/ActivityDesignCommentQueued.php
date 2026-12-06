<?php

namespace App\Notifications\ActivityDesign;

use App\Mail\ActivityDesign\ActivityDesignComment as Mailable;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ActivityDesignCommentQueued extends Notification implements ShouldQueue
{
    use Queueable;

    private $activitydesign;
    private $comment;
    private $commenter;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct($activitydesign, array $comment, $commenter)
    {
         $this->activitydesign = $activitydesign;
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
        return (new Mailable($notifiable, $this->activitydesign, $this->comment, $this->commenter))->to($notifiable->email);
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
