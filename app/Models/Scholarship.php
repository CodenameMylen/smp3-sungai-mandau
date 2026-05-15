<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Scholarship extends Model
{
    use HasFactory;

    protected $fillable = ['nama', 'deskripsi', 'periode_mulai', 'periode_selesai', 'is_active'];

    protected $casts = ['periode_mulai' => 'date', 'periode_selesai' => 'date', 'is_active' => 'boolean'];
}
