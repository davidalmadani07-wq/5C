<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    use HasFactory;

    public const STATUS = [
        'pending' => 'Diperiksa',
        'approved' => 'Lunas',
        'rejected' => 'Ditolak',
    ];

    public const WARNA = [
        'pending' => 'warning',
        'approved' => 'success',
        'rejected' => 'danger',
    ];

    protected $fillable = ['booking_id', 'amount', 'proof_path', 'status', 'note', 'verified_by', 'verified_at'];

    protected $casts = ['verified_at' => 'datetime'];

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    /** Admin yang memeriksa pembayaran. */
    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}
