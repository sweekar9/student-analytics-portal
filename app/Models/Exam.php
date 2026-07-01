<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Exam extends Model
{
    protected $fillable = ['school_class_id', 'subject_id', 'name', 'exam_date', 'max_marks'];
    protected $casts = ['exam_date' => 'date'];

    public function schoolClass(): BelongsTo { return $this->belongsTo(SchoolClass::class); }
    public function subject(): BelongsTo { return $this->belongsTo(Subject::class); }
    public function results(): HasMany { return $this->hasMany(ExamResult::class); }

    public function averageMarks(): float
    {
        return round((float) $this->results()->avg('marks_obtained'), 2);
    }
}
