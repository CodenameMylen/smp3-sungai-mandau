<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

class BillPayment extends Model
{
    protected $fillable = ['bill_id', 'nominal_bayar', 'tanggal_bayar', 'metode_bayar', 'nomor_referensi', 'catatan'];

    protected $casts = ['tanggal_bayar' => 'datetime'];

    public function bill(): BelongsTo
    {
        return $this->belongsTo(Bill::class);
    }
}
