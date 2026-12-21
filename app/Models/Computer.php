<?php

namespace App\Models;

use Database\Factories\ComputerFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'asset_id',
    'serial_number',
    'device_type',
    'manufacturer',
    'model',
    'processor',
    'memory',
    'storage',
    'storage_type',
    'storage_capacity',
    'operating_system',
    'screen_size',
    'graphics',
    'monitor_asset_id',
    'monitor_serial_number',
    'monitor_manufacturer',
    'monitor_model',
    'monitor_screen_size',
    'monitor_resolution',
    'peripherals',
    'location',
    'status',
    'user_id',
    'assigned_at',
    'warranty_expires',
])]
class Computer extends Model
{
    public const DELETED_AT = 'archived_at';

    public const STATUSES = ['available', 'assigned', 'maintenance', 'offline'];

    public const DEVICE_TYPES = ['Desktop', 'Laptop'];

    public const MANUFACTURERS = ['HP', 'Apple', 'Dell', 'Lenovo', 'Other'];

    public const PROCESSORS = [
        'Intel Core i3',
        'Intel Core i5',
        'Intel Core i7',
        'Intel Core i9',
        'Intel Core Ultra 5',
        'Intel Core Ultra 7',
        'Intel Core Ultra 9',
        'AMD Ryzen 3',
        'AMD Ryzen 5',
        'AMD Ryzen 7',
        'AMD Ryzen 9',
        'Apple M1',
        'Apple M2',
        'Apple M3',
        'Apple M4',
        'Other',
    ];

    public const MEMORY_OPTIONS = ['4 GB', '8 GB', '16 GB', '32 GB', '64 GB', '128 GB', 'Other'];

    public const STORAGE_TYPES = ['HDD', 'SATA SSD', 'NVMe SSD', 'eMMC', 'Other'];

    public const STORAGE_CAPACITIES = ['128 GB', '256 GB', '512 GB', '1 TB', '2 TB', '4 TB', 'Other'];

    public const OPERATING_SYSTEMS = ['Windows 11 Pro', 'Windows 11 Home', 'macOS', 'Ubuntu', 'Other'];

    public const LAPTOP_SCREEN_SIZES = ['11.6 in', '12.5 in', '13.3 in', '14 in', '15.6 in', '16 in', '17.3 in', 'Other'];

    public const MONITOR_SCREEN_SIZES = ['19 in', '21.5 in', '23.8 in', '24 in', '27 in', '32 in', 'Other'];

    public const MONITOR_RESOLUTIONS = ['1366 × 768', '1600 × 900', '1920 × 1080', '2560 × 1440', '3840 × 2160', 'Other'];

    public const GRAPHICS_OPTIONS = [
        'Integrated graphics',
        'NVIDIA GeForce',
        'AMD Radeon',
        'Apple GPU',
        'Other',
    ];

    public const LOCATIONS = ['HQ · IT storage', 'Head office', 'Branch office', 'Warehouse'];

    /** @use HasFactory<ComputerFactory> */
    use HasFactory, SoftDeletes;

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function softwareLicenseAssignments(): HasMany
    {
        return $this->hasMany(SoftwareLicenseAssignment::class);
    }

    protected function casts(): array
    {
        return [
            'assigned_at' => 'date',
            'warranty_expires' => 'date',
            'peripherals' => 'array',
        ];
    }
}
