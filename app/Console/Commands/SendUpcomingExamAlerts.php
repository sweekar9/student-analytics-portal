<?php

namespace App\Console\Commands;

use App\Models\Exam;
use App\Notifications\UpcomingExamAlert;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Notification;

class SendUpcomingExamAlerts extends Command
{
    protected $signature = 'alerts:upcoming-exams {--days=7}';
    protected $description = 'Remind students and parents about exams scheduled in the coming days.';

    public function handle(): int
    {
        $days = (int) $this->option('days');
        $sent = 0;

        Exam::with(['subject', 'schoolClass.students.user', 'schoolClass.students.parents'])
            ->whereBetween('exam_date', [now()->toDateString(), now()->addDays($days)->toDateString()])
            ->each(function (Exam $exam) use (&$sent) {
                foreach ($exam->schoolClass->students as $student) {
                    $recipients = $student->parents->push($student->user)->filter();
                    if ($recipients->isEmpty()) {
                        continue;
                    }
                    Notification::send($recipients, new UpcomingExamAlert($exam));
                    $sent += $recipients->count();
                }
            });

        $this->info("Upcoming-exam alerts sent: {$sent}");

        return self::SUCCESS;
    }
}
