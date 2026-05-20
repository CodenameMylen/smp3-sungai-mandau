<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Teacher extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'nig',
        'nip',
        'jurusan_id',
        'sub_jurusan_id',
        'keahlian_jurusan',
        'tempat_lahir',
        'tanggal_lahir',
        'alamat_tinggal',
        'nama_ayah',
        'tempat_lahir_ayah',
        'tanggal_lahir_ayah',
        'pekerjaan_ayah',
        'nama_ibu',
        'tempat_lahir_ibu',
        'tanggal_lahir_ibu',
        'pekerjaan_ibu',
        'nama_wali',
        'hubungan_wali',
        'no_hp_wali',
        'jabatan_struktural',
        'urutan_struktur',
        'is_kepala_jurusan',
    ];

    protected $casts = [
        'is_kepala_jurusan' => 'boolean',
        'tanggal_lahir' => 'date',
        'tanggal_lahir_ayah' => 'date',
        'tanggal_lahir_ibu' => 'date',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function jurusan(): BelongsTo
    {
        return $this->belongsTo(Jurusan::class);
    }

    public function subJurusan(): BelongsTo
    {
        return $this->belongsTo(SubJurusan::class);
    }

    public function waliKelasClasses(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(SchoolClass::class, 'wali_kelas_id');
    }
}
