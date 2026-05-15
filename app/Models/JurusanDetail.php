<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JurusanDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'jurusan_id',
        'deskripsi_singkat',
        'program_pembelajaran',
        'tempat_magang',
        'prospek_karier',
        'sertifikasi_kompetensi',
        'fasilitas',
    ];

    protected $casts = [
        'program_pembelajaran' => 'array',
        'tempat_magang' => 'array',
        'prospek_karier' => 'array',
        'sertifikasi_kompetensi' => 'array',
        'fasilitas' => 'array',
    ];

    public function jurusan(): BelongsTo
    {
        return $this->belongsTo(Jurusan::class);
    }
}
