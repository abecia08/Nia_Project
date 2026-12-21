<?php

namespace App\Models;

use Database\Factories\SoftwareFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'name',
    'version',
    'publisher',
    'category',
    'license_type',
    'license_count',
    'seats_used',
    'renewal_date',
    'target_computer_id',
    'product_key',
    'activation_date',
    'duration_months',
])]
class Software extends Model
{
    public const DELETED_AT = 'archived_at';

    public const CATEGORIES = ['productivity', 'design', 'operating_system', 'engineering', 'communication', 'utility', 'other'];

    public const LICENSE_TYPES = ['Subscription', 'Perpetual', 'Volume License', 'Freeware'];

    /** @use HasFactory<SoftwareFactory> */
    use HasFactory, SoftDeletes;

    public function targetComputer(): BelongsTo
    {
        return $this->belongsTo(Computer::class, 'target_computer_id');
    }

    public function licenseAssignments(): HasMany
    {
        return $this->hasMany(SoftwareLicenseAssignment::class);
    }

    public function accounts(): HasMany
    {
        return $this->hasMany(SoftwareAccount::class);
    }

    public function activeLicenseAssignments(): HasMany
    {
        return $this->licenseAssignments()->where('status', 'assigned');
    }

    public function assignedSeatCount(): int
    {
        return $this->activeLicenseAssignments()->count();
    }

    public function availableSeatCount(): int
    {
        return max(0, (int) ($this->license_count ?? 0) - $this->assignedSeatCount());
    }

    public function durationLabel(): string
    {
        $durationMonths = $this->duration_months;

        if ($durationMonths === null) {
            return '—';
        }

        if ($durationMonths % 12 === 0) {
            $years = intdiv($durationMonths, 12);

            return $years.' '.($years === 1 ? 'year' : 'years');
        }

        return $durationMonths.' '.($durationMonths === 1 ? 'month' : 'months');
    }

    public function licenseStatus(): string
    {
        if ($this->license_type === 'Perpetual') {
            return 'Active';
        }

        if ($this->renewal_date === null) {
            return 'Active';
        }

        if ($this->renewal_date->lt(today())) {
            return 'Expired';
        }

        if ($this->renewal_date->lte(today()->addDays(30))) {
            return 'Expiring Soon';
        }

        return 'Active';
    }

    protected function casts(): array
    {
        return [
            'license_count' => 'integer',
            'seats_used' => 'integer',
            'renewal_date' => 'date',
            'activation_date' => 'date',
            'duration_months' => 'integer',
            'product_key' => 'encrypted',
        ];
    }
}
