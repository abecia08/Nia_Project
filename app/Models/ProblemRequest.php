<?php

namespace App\Models;

use Database\Factories\ProblemRequestFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'request_number',
    'issue',
    'affected_asset',
    'requester',
    'category',
    'description',
    'attachment_path',
    'priority',
    'assigned_to',
    'status',
    'reported_at',
    'ticket_serial_number',
    'ticket_equipment_type',
    'ticket_inspection_defects',
    'ticket_service_rendered',
    'ticket_remarks',
    'ticket_service_technician',
    'ticket_noted_by',
    'ticket_acknowledged_by',
    'ticket_signature_mode',
    'ticket_signature_data',
])]
class ProblemRequest extends Model
{
    public const DELETED_AT = 'archived_at';

    public const PRIORITIES = ['low', 'medium', 'high'];

    public const STATUSES = ['open', 'progress', 'resolved'];

    /** @use HasFactory<ProblemRequestFactory> */
    use HasFactory, SoftDeletes;

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'reported_at' => 'date',
            'archived_at' => 'datetime',
        ];
    }
}
