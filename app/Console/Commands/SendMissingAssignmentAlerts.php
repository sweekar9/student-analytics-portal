<?php

namespace App\Console\Commands;

use App\Models\AssignmentSubmission;
use App\Notifications\MissingAssignmentAlert;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Notification;

class SendMissingAssignmentAlerts extends Command
{
    protected $signature = 'alerts:missing-assignments';
    protected $description = 'Flag overdue, unsubmitted assignments and notify students and parents.';

    public function handle(): int
    {
        $sent = 0;

        AssignmentSubmission::with(['assignment.subject', 'student.user', 'student.parents'])
            ->whereIn('status', ['pending', 'missing'])
            ->whereHas('assignment', fn ($q) => $q->whereDate('due_date', '<', now()))
            ->each(function (AssignmentSubmission $submission) use (&$sent) {
                // Escalate to "missing" once overdue.
                if ($submission->status !== 'missing') {
                    $submission->update(['status' => 'missing']);
                }

                $student = $submission->student;
                $recipients = $student->parents->push($student->user)->filter();
                if ($recipients->isEmpty()) {
                    return;
                }

                Notification::send($recipients, new MissingAssignmentAlert($submission));
                $sent += $recipients->count();
            });

        $this->info("Missing-assignment alerts sent: {$sent}");

        return self::SUCCESS;
    }
}
