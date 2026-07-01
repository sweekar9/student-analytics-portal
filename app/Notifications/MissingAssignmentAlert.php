<?php

namespace App\Notifications;

use App\Models\AssignmentSubmission;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class MissingAssignmentAlert extends Notification
{
    use Queueable;

    public function __construct(public AssignmentSubmission $submission) {}

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toArray(object $notifiable): array
    {
        $a = $this->submission->assignment;

        return [
            'type' => 'missing_assignment',
            'title' => 'Missing assignment',
            'message' => "\"{$a->title}\" ({$a->subject->name}) was due {$a->due_date->format('d M')} and is still not submitted.",
            'assignment_id' => $a->id,
        ];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $a = $this->submission->assignment;

        return (new MailMessage)
            ->subject('Missing assignment')
            ->line("\"{$a->title}\" for {$a->subject->name} is overdue and not yet submitted.");
    }
}
