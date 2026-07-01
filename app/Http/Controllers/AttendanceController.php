<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\SchoolClass;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AttendanceController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        // Staff view: mark attendance for a chosen class/date.
        if ($user->isAdmin() || $user->isTeacher()) {
            $classes = SchoolClass::orderBy('name')->get();
            $classId = $request->integer('class_id') ?: optional($classes->first())->id;
            $date = $request->date('date')?->toDateString() ?? now()->toDateString();

            $roster = Student::with('user')
                ->where('school_class_id', $classId)
                ->orderBy('roll_no')
                ->get()
                ->map(function ($student) use ($date) {
                    $student->today = $student->attendances()
                        ->whereDate('date', $date)->value('status');
                    return $student;
                });

            return view('attendance.staff', compact('classes', 'classId', 'date', 'roster'));
        }

        // Student/parent view: read-only attendance history for visible students.
        $students = Student::visibleTo($user)->with(['user', 'attendances' => fn ($q) => $q->latest('date')->limit(30)])->get();

        return view('attendance.history', compact('students'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'class_id' => ['required', 'exists:school_classes,id'],
            'date' => ['required', 'date'],
            'status' => ['required', 'array'],
            'status.*' => ['in:present,absent,late'],
        ]);

        foreach ($data['status'] as $studentId => $status) {
            Attendance::updateOrCreate(
                ['student_id' => $studentId, 'date' => $data['date']],
                ['status' => $status, 'recorded_by' => $request->user()->id],
            );
        }

        return back()->with('status', 'Attendance saved for '.$data['date'].'.');
    }
}
