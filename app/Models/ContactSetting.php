<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactSetting extends Model
{
    use HasFactory;

    protected $fillable = ['nama_kontak', 'whatsapp_number', 'email', 'facebook', 'instagram', 'youtube'];
}
