<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    protected $fillable = ['jurusan_id', 'kode', 'nama', 'deskripsi', 'is_active'];

    public function jurusan(): BelongsTo
    {
        return $this->belongsTo(Jurusan::class);
    }
}
