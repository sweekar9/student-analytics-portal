<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Student extends Model
{
    protected $fillable = ['user_id', 'school_class_id', 'admission_no', 'roll_no'];

    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function schoolClass(): BelongsTo { return $this->belongsTo(SchoolClass::class); }
    public function attendances(): HasMany { return $this->hasMany(Attendance::class); }
    public function submissions(): HasMany { return $this->hasMany(AssignmentSubmission::class); }
    public function examResults(): HasMany { return $this->hasMany(ExamResult::class); }

    public function parents(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'parent_student', 'student_id', 'parent_user_id');
    }

    public function getNameAttribute(): string
    {
        return $this->user?->name ?? 'Student #'.$this->id;
    }

    /**
     * Restrict a student query to the records a given user is allowed to see.
     * This is the core of role-based data isolation.
     */
    public function scopeVisibleTo(Builder $query, User $user): Builder
    {
        if ($user->isAdmin() || $user->isTeacher()) {
            return $query; // staff see all students
        }

        if ($user->isStudent()) {
            return $query->where('user_id', $user->id);
        }

        if ($user->isParent()) {
            return $query->whereHas('parents', fn ($q) => $q->where('users.id', $user->id));
        }

        return $query->whereRaw('1 = 0'); // no role -> nothing
    }

    /** Attendance percentage over all recorded days. */
    public function attendanceRate(): float
    {
        $total = $this->attendances()->count();
        if ($total === 0) return 100.0;
        $present = $this->attendances()->whereIn('status', ['present', 'late'])->count();
        return round($present / $total * 100, 1);
    }
}
