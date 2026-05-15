<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TaskSubmission extends Model
{
    use HasFactory;

    protected $fillable = [
        'task_id',
        'student_id',
        'file_tugas',
        'submitted_at',
        'status_pengumpulan',
        'nilai',
        'catatan_guru',
        'graded_at',
    ];

    protected $casts = ['submitted_at' => 'datetime', 'graded_at' => 'datetime'];
}
