<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentRegistration extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'nama_lengkap',
        'email',
        'tempat_lahir',
        'tanggal_lahir',
        'alamat',
        'no_hp_siswa',
        'no_hp_orang_tua',
        'jurusan_id',
        'sub_jurusan_id',
        'nilai_bahasa_indonesia',
        'nilai_matematika',
        'nilai_ipa',
        'nilai_bahasa_inggris',
        'nilai_rata_rata',
        'foto',
        'file_kk',
        'file_ijazah_smp',
        'status',
        'reviewed_at',
        'reviewed_by',
        'catatan',
        'assigned_nisn',
        'assigned_nomor_induk',
        'assigned_password_hint',
    ];

    protected $casts = [
        'reviewed_at' => 'datetime',
        'tanggal_lahir' => 'date',
        'nilai_bahasa_indonesia' => 'decimal:2',
        'nilai_matematika' => 'decimal:2',
        'nilai_ipa' => 'decimal:2',
        'nilai_bahasa_inggris' => 'decimal:2',
        'nilai_rata_rata' => 'decimal:2',
    ];

    public function jurusan(): BelongsTo
    {
        return $this->belongsTo(Jurusan::class);
    }

    public function subJurusan(): BelongsTo
    {
        return $this->belongsTo(SubJurusan::class);
    }
}
