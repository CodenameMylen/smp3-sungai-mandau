<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Schedule extends Model
{
    use HasFactory;

    protected $fillable = ['teacher_subject_class_id', 'hari_ke', 'jam_mulai', 'jam_selesai', 'ruangan'];

    public function teacherSubjectClass(): BelongsTo
    {
        return $this->belongsTo(TeacherSubjectClass::class);
    }

    public function meetings(): HasMany
    {
        return $this->hasMany(Meeting::class);
    }
}
