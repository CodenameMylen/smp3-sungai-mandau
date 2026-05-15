<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TeacherRegistration extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_lengkap',
        'email',
        'no_hp',
        'keahlian_jurusan',
        'nip',
        'alamat',
        'file_ktp',
        'file_ijazah',
        'status',
        'reviewed_at',
        'reviewed_by',
        'catatan',
    ];

    protected $casts = ['reviewed_at' => 'datetime'];
}
