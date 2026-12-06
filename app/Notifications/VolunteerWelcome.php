<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/** Sent once after registration. Contains the registration ID, never the password. */
class VolunteerWelcome extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public readonly string $registrationId) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Welcome to Voice of Tenkasi')
            ->greeting('Hello '.$notifiable->first_name.',')
            ->line('Thank you for registering as a volunteer.')
            ->line('Your registration ID is: '.$this->registrationId)
            ->line('Sign in with this ID and the password you chose. We will never ask you for your password by email.')
            ->action('Sign in', route('login'))
            ->line('Thank you for giving your time to the community.');
    }
}
