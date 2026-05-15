<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HomeroomStudentGrade extends Model
{
    use HasFactory;

    protected $fillable = [
        'school_class_id',
        'student_id',
        'wali_kelas_id',
        'semester',
        'tahun_ajaran',
        'nilai_akhir',
        'akreditasi',
        'catatan',
    ];
}
