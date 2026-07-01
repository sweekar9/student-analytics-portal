<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ExamController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        if ($user->isAdmin() || $user->isTeacher()) {
            $exams = Exam::with(['subject', 'schoolClass'])
                ->withCount('results')
                ->latest('exam_date')
                ->get()
                ->each(fn ($e) => $e->average = $e->averageMarks());

            return view('exams.staff', compact('exams'));
        }

        // Student / parent: marks per exam alongside the class average (analysis).
        $students = Student::visibleTo($user)->with([
            'examResults.exam.subject',
        ])->get();

        return view('exams.student', compact('students'));
    }

    /** Detailed analysis for a single exam: distribution + ranking. */
    public function show(Request $request, Exam $exam): View
    {
        abort_unless($request->user()->isAdmin() || $request->user()->isTeacher(), 403);

        $results = $exam->results()->with('student.user')
            ->orderByDesc('marks_obtained')->get();

        $average = $exam->averageMarks();
        $highest = (float) $results->max('marks_obtained');
        $lowest = (float) $results->min('marks_obtained');
        $passCount = $results->where('marks_obtained', '>=', $exam->max_marks * 0.4)->count();

        return view('exams.analysis', compact('exam', 'results', 'average', 'highest', 'lowest', 'passCount'));
    }
}
