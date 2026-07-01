<?php

namespace App\Console\Commands;

use App\Models\Student;
use App\Notifications\LowAttendanceAlert;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Notification;

class SendLowAttendanceAlerts extends Command
{
    protected $signature = 'alerts:low-attendance {--threshold=75}';
    protected $description = 'Notify students and parents when attendance drops below the threshold.';

    public function handle(): int
    {
        $threshold = (float) $this->option('threshold');
        $sent = 0;

        Student::with(['user', 'parents'])->each(function (Student $student) use ($threshold, &$sent) {
            $rate = $student->attendanceRate();
            if ($rate >= $threshold) {
                return;
            }

            $recipients = $student->parents->push($student->user)->filter();
            if ($recipients->isEmpty()) {
                return;
            }

            Notification::send($recipients, new LowAttendanceAlert($student, $rate));
            $sent += $recipients->count();
        });

        $this->info("Low-attendance alerts sent: {$sent}");

        return self::SUCCESS;
    }
}
