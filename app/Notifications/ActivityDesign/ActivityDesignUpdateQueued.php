<?php

namespace App\Notifications\ActivityDesign;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\URL;
use Auth;
use Hashids;

class ActivityDesignUpdateQueued extends Notification implements ShouldQueue
{
    use Queueable;

    private $activitydesign;
    private $changes;
    private $user;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct($activitydesign, $changes, $user)
    {
         $this->activitydesign = $activitydesign;
         $this->changes = $changes;
         $this->user = $user;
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
        $url = URL::route('activity-design.show',Hashids::encode($this->activitydesign->id));
        $user = $this->user->id == $notifiable->id ? 'You' : $this->user->full_name;
        $message = $this->changes ? $user.' updated the following section/s:' : $user.' updated some of the items. Please review the items in the Indicative Workplan, Indicative Budget, or Annexes.';
        return (new MailMessage)
                    ->subject('HI Activity Design: '.$this->activitydesign->activity_code.' - Updated')
                    ->greeting('Hi '. $notifiable->first_name.',')
                    ->line($message)
                    ->line($this->changes)
                    ->action('Take me to the Activity Design', $url)
                    ->line('This is an automated message and cannot receive replies.');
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
