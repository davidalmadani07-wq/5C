<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Tournament extends Model
{
    use HasFactory;

    public const STATUS = [
        'open' => 'Pendaftaran dibuka',
        'ongoing' => 'Berlangsung',
        'finished' => 'Selesai',
    ];

    public const REGISTRATION_STATUS = [
        'pending' => 'Menunggu',
        'approved' => 'Diterima',
        'rejected' => 'Ditolak',
    ];

    protected $fillable = ['name', 'start_date', 'end_date', 'registration_fee', 'status'];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    public function teams(): BelongsToMany
    {
        return $this->belongsToMany(Team::class)
            ->withPivot('registered_at', 'status', 'final_rank')
            ->withTimestamps();
    }
}
