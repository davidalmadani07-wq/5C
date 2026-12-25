<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Booking extends Model
{
    use HasFactory;

    public const STATUS = [
        'pending' => 'Menunggu',
        'confirmed' => 'Dikonfirmasi',
        'done' => 'Selesai',
        'cancelled' => 'Dibatalkan',
    ];

    protected $fillable = [
        'user_id', 'field_id', 'booking_date',
        'start_time', 'end_time', 'total_price', 'status',
    ];

    protected $casts = ['booking_date' => 'date'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function field(): BelongsTo
    {
        return $this->belongsTo(Field::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function latestPayment(): HasOne
    {
        return $this->hasOne(Payment::class)->latestOfMany();
    }

    /** Booking masih aktif dan belum punya pembayaran yang diperiksa atau diterima. */
    public function bisaDibayar(): bool
    {
        return in_array($this->status, ['pending', 'confirmed'], true)
            && $this->total_price > 0
            && ! $this->payments()->whereIn('status', ['pending', 'approved'])->exists();
    }
}
