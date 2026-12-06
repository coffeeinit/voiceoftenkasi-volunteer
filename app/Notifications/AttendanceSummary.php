<?php

namespace App\Notifications;

use App\Services\Reports\VolunteerPdf;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Emails a volunteer their own attendance summary as a PDF attachment.
 * Sent only to the volunteer's own address, and only when an admin asks for it.
 */
class AttendanceSummary extends Notification implements ShouldQueue
{
    use Queueable;

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $pdf = app(VolunteerPdf::class)->forVolunteer($notifiable);

        return (new MailMessage)
            ->subject('Your volunteer hours summary')
            ->greeting('Hello '.$notifiable->first_name.',')
            ->line('Your volunteer details and attendance summary are attached.')
            ->attachData($pdf, 'attendance-summary-'.$notifiable->registration_id.'.pdf', ['mime' => 'application/pdf']);
    }
}
