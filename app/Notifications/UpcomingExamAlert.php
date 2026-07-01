<?php

namespace App\Notifications;

use App\Models\Exam;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class UpcomingExamAlert extends Notification
{
    use Queueable;

    public function __construct(public Exam $exam) {}

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'upcoming_exam',
            'title' => 'Upcoming exam',
            'message' => "{$this->exam->subject->name} {$this->exam->name} is on {$this->exam->exam_date->format('D, d M')}.",
            'exam_id' => $this->exam->id,
        ];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Upcoming exam reminder')
            ->line("{$this->exam->subject->name} {$this->exam->name} is scheduled for {$this->exam->exam_date->format('l, d M Y')}.");
    }
}
