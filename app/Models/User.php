<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = ['name', 'email', 'password', 'role_id'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    /** The student profile, if this user is a student. */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class, 'id', 'user_id');
    }

    public function hasRole(string ...$names): bool
    {
        return $this->role && in_array($this->role->name, $names, true);
    }

    public function isAdmin(): bool   { return $this->hasRole(Role::ADMIN); }
    public function isTeacher(): bool { return $this->hasRole(Role::TEACHER); }
    public function isStudent(): bool { return $this->hasRole(Role::STUDENT); }
    public function isParent(): bool  { return $this->hasRole(Role::PARENT); }
}
