<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Bill extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'nama_tagihan',
        'jenis_tagihan',
        'nominal',
        'total_terbayar',
        'status',
        'jatuh_tempo',
        'va_bank',
        'va_number',
        'va_generated_at',
        'va_expired_at',
        'va_status',
        'catatan',
    ];

    protected $casts = [
        'jatuh_tempo' => 'date',
        'va_generated_at' => 'datetime',
        'va_expired_at' => 'datetime',
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(BillPayment::class);
    }

    public function getSisaTagihanAttribute(): float
    {
        return max((float) $this->nominal - (float) $this->total_terbayar, 0);
    }
}
