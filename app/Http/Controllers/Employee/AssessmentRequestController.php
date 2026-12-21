<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\ProblemRequest;
use App\Models\User;
use App\Notifications\NewProblemRequestReceived;
use App\Notifications\ProblemRequestSubmitted;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use RuntimeException;

class AssessmentRequestController extends Controller
{
    private const CATEGORIES = [
        'hardware' => 'Hardware',
        'software' => 'Software',
        'network' => 'Network',
        'access' => 'Account or access',
        'other' => 'Other',
    ];

    public function create(Request $request): View
    {
        $user = $request->user();
        abort_unless($user instanceof User, 403);
        $affectedItems = $this->affectedItems($user);
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:120'],
            'category' => ['nullable', Rule::in(array_keys(self::CATEGORIES))],
            'status' => ['nullable', Rule::in(ProblemRequest::STATUSES)],
        ]);
        $ticketCounts = $user->problemRequests()
            ->selectRaw(
                'COUNT(*) as total_tickets,
                COALESCE(SUM(CASE WHEN status = ? THEN 1 ELSE 0 END), 0) as pending_tickets,
                COALESCE(SUM(CASE WHEN status = ? THEN 1 ELSE 0 END), 0) as in_progress_tickets',
                ['open', 'progress'],
            )
            ->first();
        $requestsQuery = $user->problemRequests();

        if (! empty($filters['search'])) {
            $search = '%'.$filters['search'].'%';
            $requestsQuery->where(function (Builder $query) use ($search): void {
                $query->where('request_number', 'like', $search)
                    ->orWhere('issue', 'like', $search)
                    ->orWhere('affected_asset', 'like', $search)
                    ->orWhere('category', 'like', $search);
            });
        }
    
        if (! empty($filters['category'])) {
            $requestsQuery->where('category', $filters['category']);
        }

        if (! empty($filters['status'])) {
            $requestsQuery->where('status', $filters['status']);
        }

        return view('employee.request-assessment', [
            'categories' => self::CATEGORIES,
            'affectedItems' => $affectedItems,
            'filters' => $filters,
            'inProgressTickets' => (int) ($ticketCounts->in_progress_tickets ?? 0),
            'pendingTickets' => (int) ($ticketCounts->pending_tickets ?? 0),
            'requests' => $requestsQuery
                ->orderByDesc('created_at')
                ->orderByDesc('id')
                ->paginate(10)
                ->withQueryString(),
            'statusLabels' => [
                'open' => 'Pending',
                'progress' => 'In Progress',
                'resolved' => 'Resolved',
            ],
            'totalTickets' => (int) ($ticketCounts->total_tickets ?? 0),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user instanceof User, 403);
        $affectedItems = $this->affectedItems($user);

        $validated = $request->validate([
            'issue' => ['required', 'string', 'max:255'],
            'affected_item' => ['required', 'string', Rule::in(array_keys($affectedItems))],
            'other_affected_asset' => ['nullable', 'string', 'max:255', 'required_if:affected_item,other'],
            'category' => ['required', Rule::in(array_keys(self::CATEGORIES))],
            'description' => ['required', 'string', 'max:4000'],
            'priority' => ['required', Rule::in(ProblemRequest::PRIORITIES)],
            'attachment' => ['nullable', 'file', 'mimes:pdf,png,jpg,jpeg,doc,docx,txt', 'max:5120'],
        ]);

        $selectedAffectedItem = $affectedItems[$validated['affected_item']];
        $validated['affected_asset'] = $this->resolveAffectedAsset($validated, $selectedAffectedItem);
        unset($validated['affected_item'], $validated['other_affected_asset']);

        $attachmentPath = null;

        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('problem-requests');

            if ($attachmentPath === false) {
                throw new RuntimeException('Unable to store the assessment request attachment.');
            }
        }

        unset($validated['attachment']);

        $problemRequest = $user->problemRequests()->create([
            ...$validated,
            'request_number' => 'REQ-'.(string) Str::ulid(),
            'requester' => $user->name,
            'attachment_path' => $attachmentPath,
            'ticket_serial_number' => $selectedAffectedItem['serial_number'] ?? null,
            'ticket_equipment_type' => $selectedAffectedItem['equipment_type'] ?? null,
            'assigned_to' => null,
            'status' => 'open',
            'reported_at' => now()->toDateString(),
        ]);

        $administrators = User::query()->where('role', 'admin')->get();
        Notification::send($administrators, new NewProblemRequestReceived($problemRequest));
        $user->notify(new ProblemRequestSubmitted($problemRequest));

        return to_route('employee.dashboard')
            ->with('status', "Assessment request {$problemRequest->request_number} was submitted to IT.");
    }

    /**
     * @return array<string, array{label: string, serial_number: ?string, equipment_type: string}>
     */
    private function affectedItems(User $user): array
    {
        $items = [
            'other' => [
                'label' => 'Other device or service',
                'serial_number' => null,
                'equipment_type' => 'Other device or service',
            ],
        ];

        $computers = $user->computers()
            ->orderBy('asset_id')
            ->get(['id', 'asset_id', 'manufacturer', 'model', 'serial_number']);

        foreach ($computers as $computer) {
            $items['computer:'.$computer->id] = [
                'label' => "{$computer->manufacturer} {$computer->model} · {$computer->asset_id}",
                'serial_number' => $computer->serial_number ?: $computer->asset_id,
                'equipment_type' => 'Computer',
            ];
        }

        $softwareAssignments = $user->softwareLicenseAssignments()
            ->where('status', 'assigned')
            ->with('software:id,name,version')
            ->orderBy('software_id')
            ->orderBy('id')
            ->get();

        foreach ($softwareAssignments as $assignment) {
            $version = $assignment->software->version ? ' '.$assignment->software->version : '';
            $items['software:'.$assignment->id] = [
                'label' => $assignment->software->name.$version,
                'serial_number' => null,
                'equipment_type' => 'Software license',
            ];
        }

        return $items;
    }

    /**
     * @param  array<string, mixed>  $validated
     * @param  array{label: string, serial_number: ?string, equipment_type: string}  $selectedAffectedItem
     */
    private function resolveAffectedAsset(array $validated, array $selectedAffectedItem): string
    {
        if ($validated['affected_item'] === 'other') {
            return $validated['other_affected_asset'];
        }

        return $selectedAffectedItem['label'];
    }
}
