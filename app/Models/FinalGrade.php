<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FinalGrade extends Model
{
    use HasFactory;

    protected $fillable = [
        'teacher_subject_class_id',
        'student_id',
        'tugas_1',
        'tugas_2',
        'tugas_3',
        'tugas_4',
        'uts',
        'uas',
        'nilai_akhir',
        'akreditasi',
    ];
}
