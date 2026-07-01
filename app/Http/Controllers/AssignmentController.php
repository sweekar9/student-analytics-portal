<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AssignmentController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        if ($user->isAdmin() || $user->isTeacher()) {
            $assignments = Assignment::with(['subject', 'schoolClass'])
                ->withCount([
                    'submissions as submitted_count' => fn ($q) => $q->whereIn('status', ['submitted', 'graded']),
                    'submissions as missing_count' => fn ($q) => $q->where('status', 'missing'),
                ])
                ->latest('due_date')
                ->get();

            return view('assignments.staff', compact('assignments'));
        }

        // Student / parent: assignments and each student's submission state.
        $students = Student::visibleTo($user)->with([
            'submissions.assignment.subject',
        ])->get();

        return view('assignments.student', compact('students'));
    }

    /** A student marks their own submission as submitted. */
    public function submit(Request $request, AssignmentSubmission $submission): RedirectResponse
    {
        abort_unless($request->user()->isStudent()
            && $submission->student->user_id === $request->user()->id, 403);

        $submission->update([
            'status' => 'submitted',
            'submitted_at' => now(),
        ]);

        return back()->with('status', 'Marked as submitted.');
    }

    /** A teacher records points for a submission. */
    public function grade(Request $request, AssignmentSubmission $submission): RedirectResponse
    {
        abort_unless($request->user()->isAdmin() || $request->user()->isTeacher(), 403);

        $data = $request->validate([
            'points' => ['required', 'integer', 'min:0', 'max:'.$submission->assignment->max_points],
        ]);

        $submission->update(['points' => $data['points'], 'status' => 'graded']);

        return back()->with('status', 'Grade saved.');
    }
}
