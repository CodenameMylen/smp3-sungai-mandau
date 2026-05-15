<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AttendanceSession extends Model
{
    use HasFactory;

    protected $fillable = ['meeting_id', 'teacher_subject_class_id', 'dibuka_pada', 'ditutup_pada', 'is_open'];

    protected $casts = ['dibuka_pada' => 'datetime', 'ditutup_pada' => 'datetime', 'is_open' => 'boolean'];

    public function teacherSubjectClass(): BelongsTo
    {
        return $this->belongsTo(TeacherSubjectClass::class);
    }

    public function meeting(): BelongsTo
    {
        return $this->belongsTo(Meeting::class);
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }
}
