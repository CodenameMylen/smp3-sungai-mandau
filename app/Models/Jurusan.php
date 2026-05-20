<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Jurusan extends Model
{
    use HasFactory;

    protected $fillable = ['kode', 'nama', 'slug', 'deskripsi', 'is_active', 'kuota_ppdb'];

    protected $casts = [
        'is_active' => 'boolean',
        'kuota_ppdb' => 'integer',
    ];

    public function subJurusans(): HasMany
    {
        return $this->hasMany(SubJurusan::class);
    }

    public function detail(): HasOne
    {
        return $this->hasOne(JurusanDetail::class);
    }
}
