<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $students = Student::visibleTo($request->user())
            ->with(['user', 'schoolClass'])
            ->get();

        return view('reports.index', compact('students'));
    }

    public function show(Request $request, Student $student): View
    {
        $this->authorizeStudent($request, $student);

        return view('reports.card', $this->buildReport($student));
    }

    public function download(Request $request, Student $student): StreamedResponse
    {
        $this->authorizeStudent($request, $student);
        $report = $this->buildReport($student);

        $filename = 'report-card-'.$student->admission_no.'.csv';

        return response()->streamDownload(function () use ($report) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Report Card', $report['student']->name]);
            fputcsv($out, ['Class', optional($report['student']->schoolClass)->label]);
            fputcsv($out, ['Attendance %', $report['attendanceRate']]);
            fputcsv($out, []);
            fputcsv($out, ['Subject', 'Exam', 'Marks', 'Max', 'Percentage']);
            foreach ($report['examRows'] as $row) {
                fputcsv($out, $row);
            }
            fputcsv($out, []);
            fputcsv($out, ['Assignments submitted', $report['assignmentsDone']]);
            fputcsv($out, ['Assignments missing', $report['assignmentsMissing']]);
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv']);
    }

    /** Build the aggregate data used by both the printable card and the CSV. */
    private function buildReport(Student $student): array
    {
        $student->load(['user', 'schoolClass', 'examResults.exam.subject', 'submissions']);

        $examRows = $student->examResults->map(fn ($r) => [
            $r->exam->subject->name,
            $r->exam->name,
            $r->marks_obtained,
            $r->exam->max_marks,
            $r->percentage().'%',
        ])->all();

        // Chart series: exam percentage over time.
        $timeline = $student->examResults
            ->sortBy(fn ($r) => $r->exam->exam_date)
            ->map(fn ($r) => [
                'label' => $r->exam->subject->name.' '.$r->exam->name,
                'value' => $r->percentage(),
            ])->values();

        $overallAvg = $student->examResults->count()
            ? round($student->examResults->avg(fn ($r) => $r->percentage()), 1)
            : null;

        return [
            'student' => $student,
            'attendanceRate' => $student->attendanceRate(),
            'examRows' => $examRows,
            'timeline' => $timeline,
            'overallAvg' => $overallAvg,
            'assignmentsDone' => $student->submissions->whereIn('status', ['submitted', 'graded'])->count(),
            'assignmentsMissing' => $student->submissions->where('status', 'missing')->count(),
        ];
    }

    private function authorizeStudent(Request $request, Student $student): void
    {
        $visible = Student::visibleTo($request->user())->whereKey($student->id)->exists();
        abort_unless($visible, 403);
    }
}
