<?php

namespace App\Notifications;

use App\Models\Student;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class LowAttendanceAlert extends Notification
{
    use Queueable;

    public function __construct(public Student $student, public float $rate) {}

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'low_attendance',
            'title' => 'Low attendance',
            'message' => "{$this->student->name}'s attendance has dropped to {$this->rate}%.",
            'student_id' => $this->student->id,
        ];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Low attendance alert')
            ->line("{$this->student->name}'s attendance is now {$this->rate}%, below the 75% threshold.")
            ->line('Please follow up with the school if needed.');
    }
}
