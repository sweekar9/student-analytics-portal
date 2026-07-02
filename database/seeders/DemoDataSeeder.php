<?php

namespace Database\Seeders;

use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\Attendance;
use App\Models\Exam;
use App\Models\ExamResult;
use App\Models\Role;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        mt_srand(42); // reproducible demo data

        $subjects = collect([
            ['Mathematics', 'MATH'], ['Science', 'SCI'],
            ['English', 'ENG'], ['History', 'HIST'],
        ])->map(fn ($s) => Subject::updateOrCreate(['code' => $s[1]], ['name' => $s[0]]));

        $classes = collect([
            SchoolClass::firstOrCreate(['name' => 'Grade 9', 'section' => 'A']),
            SchoolClass::firstOrCreate(['name' => 'Grade 10', 'section' => 'A']),
        ]);

        $studentRoleId = Role::where('name', Role::STUDENT)->value('id');
        $parentRoleId = Role::where('name', Role::PARENT)->value('id');

        // Attach the pre-seeded "Sam Student" to a real student profile.
        $sam = User::where('email', 'student@school.test')->first();
        $students = collect();
        $students->push($this->makeStudent($sam, $classes[1], 1, 'ADM-0001'));

        // Extra students, each with a login.
        $names = ['Mia Chen', 'Leo Novak', 'Aria Patel', 'Ben Osei', 'Nora Haddad'];
        foreach ($names as $i => $name) {
            $user = User::updateOrCreate(
                ['email' => 'student'.($i + 1).'@school.test'],
                ['name' => $name, 'password' => Hash::make('password'), 'role_id' => $studentRoleId]
            );
            $class = $classes[$i % 2];
            $students->push($this->makeStudent($user, $class, $i + 2, 'ADM-'.str_pad($i + 2, 4, '0', STR_PAD_LEFT)));
        }

        // Link "Pat Parent" to Sam + one more child.
        $pat = User::where('email', 'parent@school.test')->first();
        $pat->update(['role_id' => $parentRoleId]);
        $students[0]->parents()->syncWithoutDetaching([$pat->id]);
        $students[1]->parents()->syncWithoutDetaching([$pat->id]);

        $this->seedAttendance($students);
        $this->seedAssignments($students, $classes, $subjects);
        $this->seedExams($students, $classes, $subjects);

        $this->command?->info('Demo data seeded: '.$students->count().' students.');
    }

    private function makeStudent(User $user, SchoolClass $class, int $roll, string $adm): Student
    {
        return Student::updateOrCreate(
            ['user_id' => $user->id],
            ['school_class_id' => $class->id, 'roll_no' => $roll, 'admission_no' => $adm]
        );
    }

    private function seedAttendance($students): void
    {
        foreach ($students as $idx => $student) {
            // Make one student fall below the 75% threshold on purpose.
            $absentBias = $idx === 2 ? 35 : 8;

            for ($d = 30; $d >= 1; $d--) {
                $date = Carbon::today()->subDays($d);
                if ($date->isWeekend()) {
                    continue;
                }
                $roll = mt_rand(1, 100);
                $status = $roll <= $absentBias ? 'absent' : ($roll <= $absentBias + 8 ? 'late' : 'present');

                Attendance::updateOrCreate(
                    ['student_id' => $student->id, 'date' => $date->toDateString()],
                    ['status' => $status]
                );
            }
        }
    }

    private function seedAssignments($students, $classes, $subjects): void
    {
        foreach ($classes as $class) {
            foreach ($subjects->take(3) as $subject) {
                foreach (['Homework 1', 'Project Draft'] as $n => $title) {
                    $due = Carbon::today()->subDays(10 - $n * 5);
                    $assignment = Assignment::updateOrCreate(
                        ['school_class_id' => $class->id, 'subject_id' => $subject->id, 'title' => $subject->code.' '.$title],
                        ['due_date' => $due, 'max_points' => 100, 'description' => 'Auto-generated demo assignment.']
                    );

                    foreach ($students->where('school_class_id', $class->id) as $student) {
                        $roll = mt_rand(1, 100);
                        [$status, $points, $submittedAt] = match (true) {
                            $roll <= 15 => ['missing', null, null],
                            $roll <= 30 => ['pending', null, null],
                            default     => ['graded', mt_rand(55, 98), $due->copy()->subDay()],
                        };

                        AssignmentSubmission::updateOrCreate(
                            ['assignment_id' => $assignment->id, 'student_id' => $student->id],
                            ['status' => $status, 'points' => $points, 'submitted_at' => $submittedAt]
                        );
                    }
                }
            }
        }
    }

    private function seedExams($students, $classes, $subjects): void
    {
        foreach ($classes as $class) {
            foreach ($subjects->take(3) as $subject) {
                // Two past exams + one upcoming (drives the exam reminder).
                $schedule = [
                    ['Unit Test', Carbon::today()->subDays(40)],
                    ['Midterm', Carbon::today()->subDays(15)],
                    ['Final Prep Test', Carbon::today()->addDays(4)],
                ];

                foreach ($schedule as [$name, $date]) {
                    $exam = Exam::updateOrCreate(
                        ['school_class_id' => $class->id, 'subject_id' => $subject->id, 'name' => $name],
                        ['exam_date' => $date, 'max_marks' => 100]
                    );

                    if ($date->isFuture()) {
                        continue; // no results yet for upcoming exams
                    }

                    foreach ($students->where('school_class_id', $class->id) as $student) {
                        ExamResult::updateOrCreate(
                            ['exam_id' => $exam->id, 'student_id' => $student->id],
                            ['marks_obtained' => mt_rand(35, 97)]
                        );
                    }
                }
            }
        }
    }
}
