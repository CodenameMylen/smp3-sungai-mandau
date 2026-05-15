<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SchoolProfile extends Model
{
    use HasFactory;

    protected $fillable = ['nama_sekolah', 'alamat', 'email', 'telepon', 'visi', 'misi', 'logo', 'google_maps_embed'];
}
