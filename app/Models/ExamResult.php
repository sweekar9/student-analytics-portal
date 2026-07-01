<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ExamResult extends Model
{
    protected $fillable = ['exam_id', 'student_id', 'marks_obtained'];

    public function exam(): BelongsTo { return $this->belongsTo(Exam::class); }
    public function student(): BelongsTo { return $this->belongsTo(Student::class); }

    public function percentage(): float
    {
        $max = $this->exam?->max_marks ?: 100;
        return round($this->marks_obtained / $max * 100, 1);
    }
}
