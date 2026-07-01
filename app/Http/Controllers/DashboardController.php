<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\Exam;
use App\Models\SchoolClass;
use App\Models\Student;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();

        return match (true) {
            $user->isAdmin()   => $this->admin(),
            $user->isTeacher() => $this->teacher(),
            $user->isStudent(),
            $user->isParent()  => $this->family($user),
            default            => view('dashboard.blank'),
        };
    }

    private function admin(): View
    {
        $students = Student::all();
        $avgAttendance = $students->count()
            ? round($students->avg(fn ($s) => $s->attendanceRate()), 1)
            : 0;

        // Average exam % per subject for a quick school-wide bar chart.
        $bySubject = Exam::with('subject', 'results')->get()
            ->groupBy(fn ($e) => $e->subject->name)
            ->map(function ($exams) {
                $pcts = $exams->flatMap(fn ($e) => $e->results->map(
                    fn ($r) => $e->max_marks ? $r->marks_obtained / $e->max_marks * 100 : 0
                ));
                return round($pcts->avg() ?? 0, 1);
            });

        return view('dashboard.admin', [
            'studentCount' => $students->count(),
            'classCount' => SchoolClass::count(),
            'examCount' => Exam::count(),
            'avgAttendance' => $avgAttendance,
            'subjectLabels' => $bySubject->keys(),
            'subjectAverages' => $bySubject->values(),
        ]);
    }

    private function teacher(): View
    {
        return view('dashboard.teacher', [
            'studentCount' => Student::count(),
            'upcomingExams' => Exam::whereBetween('exam_date', [now(), now()->addDays(14)])
                ->with('subject', 'schoolClass')->orderBy('exam_date')->get(),
            'toGrade' => Assignment::withCount(['submissions as ungraded' => fn ($q) =>
                $q->where('status', 'submitted')])->get()->sum('ungraded'),
        ]);
    }

    private function family($user): View
    {
        $students = Student::visibleTo($user)
            ->with(['user', 'schoolClass', 'examResults.exam'])
            ->get()
            ->map(function (Student $s) {
                $s->rate = $s->attendanceRate();
                $s->overall = $s->examResults->count()
                    ? round($s->examResults->avg(fn ($r) => $r->percentage()), 1) : null;
                $s->missing = $s->submissions()->where('status', 'missing')->count();
                $s->trend = $s->examResults
                    ->sortBy(fn ($r) => $r->exam->exam_date)
                    ->map(fn ($r) => ['label' => $r->exam->name, 'value' => $r->percentage()])
                    ->values();
                return $s;
            });

        return view('dashboard.family', compact('students'));
    }
}
