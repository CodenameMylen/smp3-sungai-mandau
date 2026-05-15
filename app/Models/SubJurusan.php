<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SubJurusan extends Model
{
    use HasFactory;

    protected $fillable = ['jurusan_id', 'kode', 'nama', 'slug', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    public function jurusan(): BelongsTo
    {
        return $this->belongsTo(Jurusan::class);
    }
}
