<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SchoolClass extends Model
{
    protected $fillable = ['name', 'section'];

    public function students(): HasMany { return $this->hasMany(Student::class); }
    public function assignments(): HasMany { return $this->hasMany(Assignment::class); }
    public function exams(): HasMany { return $this->hasMany(Exam::class); }

    public function getLabelAttribute(): string
    {
        return trim($this->name.' '.($this->section ? '- '.$this->section : ''));
    }
}
