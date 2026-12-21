<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Hidden(['license_email', 'license_password'])]
class SoftwareLicenseAssignment extends Model
{
    protected $fillable = [
        'software_id',
        'user_id',
        'computer_id',
        'license_email',
        'license_password',
        'seat_number',
        'status',
        'released_at',
    ];

    public function software(): BelongsTo
    {
        return $this->belongsTo(Software::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function computer(): BelongsTo
    {
        return $this->belongsTo(Computer::class);
    }

    protected function casts(): array
    {
        return [
            'released_at' => 'datetime',
            'license_email' => 'encrypted',
            'license_password' => 'encrypted',
        ];
    }
}
