<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProblemRequest;
use App\Models\User;
use App\Notifications\AdminMessageReceived;
use App\Notifications\RequestStatusUpdated;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ProblemRequestController extends Controller
{
    public function index(Request $request): View
    {
        $showArchived = $request->boolean('archived');
        $requestsQuery = $showArchived
            ? ProblemRequest::onlyTrashed()
            : ProblemRequest::query();

        $requests = $requestsQuery
            ->orderByDesc('reported_at')
            ->orderByDesc('id')
            ->get();

        $totalCount = $requests->count();
        $archivedCount = ProblemRequest::onlyTrashed()->count();
        $openCount = $requests->where('status', 'open')->count();
        $progressCount = $requests->where('status', 'progress')->count();
        $resolvedCount = $requests->where('status', 'resolved')->count();
        $highPriorityOpenCount = $requests
            ->where('status', 'open')
            ->where('priority', 'high')
            ->count();
        $resolutionRate = $totalCount > 0
            ? (int) round($resolvedCount / $totalCount * 100)
            : 0;
        $technicians = $requests->pluck('assigned_to')->filter()->unique()->values();
        $employees = User::query()
            ->where('role', 'employee')
            ->orderBy('name')
            ->get(['id', 'name', 'email']);

        return view('admin.problem-requests', compact(
            'requests',
            'totalCount',
            'openCount',
            'progressCount',
            'resolvedCount',
            'highPriorityOpenCount',
            'resolutionRate',
            'technicians',
            'employees',
            'showArchived',
            'archivedCount',
        ));
    }

    public function sendMessage(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'recipient_id' => [
                'required',
                'integer',
                Rule::exists('users', 'id')
                    ->where('role', 'employee')
                    ->whereNull('archived_at'),
            ],
            'subject' => ['required', 'string', 'max:120'],
            'message' => ['required', 'string', 'max:2000'],
        ]);

        $employee = User::query()->findOrFail($validated['recipient_id']);
        $employee->notify(new AdminMessageReceived(
            $validated['subject'],
            $validated['message'],
        ));

        return to_route('admin.problem-requests')
            ->with('status', "Message sent to {$employee->name}.");
    }

    public function update(Request $request, ProblemRequest $problemRequest): RedirectResponse
    {
        $validated = $request->validate([
            'priority' => ['required', Rule::in(ProblemRequest::PRIORITIES)],
            'status' => ['required', Rule::in(ProblemRequest::STATUSES)],
            'assigned_to' => ['nullable', 'string', 'max:120'],
            'ticket_serial_number' => ['sometimes', 'nullable', 'string', 'max:120'],
            'ticket_equipment_type' => ['sometimes', 'nullable', 'string', 'max:160'],
            'ticket_inspection_defects' => ['sometimes', 'nullable', 'string', 'max:4000'],
            'ticket_service_rendered' => ['sometimes', 'nullable', 'string', 'max:4000'],
            'ticket_remarks' => ['sometimes', 'nullable', 'string', 'max:4000'],
            'ticket_service_technician' => [
                'sometimes',
                'nullable',
                'string',
                'max:120',
                Rule::requiredIf($request->input('ticket_signature_mode') === 'electronic'),
            ],
            'ticket_noted_by' => ['sometimes', 'nullable', 'string', 'max:120'],
            'ticket_acknowledged_by' => ['sometimes', 'nullable', 'string', 'max:120'],
            'ticket_signature_mode' => ['sometimes', 'required', Rule::in(['electronic', 'pen'])],
            'ticket_signature_data' => [
                'nullable',
                'string',
                'max:50000',
                Rule::requiredIf($request->input('ticket_signature_mode') === 'electronic'),
                'regex:/^data:image\\/png;base64,[A-Za-z0-9+\\/]+={0,2}$/',
            ],
        ]);

        if (array_key_exists('ticket_signature_mode', $validated)) {
            if ($validated['ticket_signature_mode'] === 'electronic') {
                $signatureData = $validated['ticket_signature_data'];
                $encodedSignature = substr($signatureData, strlen('data:image/png;base64,'));
                $decodedSignature = base64_decode($encodedSignature, true);

                if ($decodedSignature === false || ! str_starts_with($decodedSignature, "\x89PNG\r\n\x1a\n")) {
                    throw ValidationException::withMessages([
                        'ticket_signature_data' => 'The electronic signature must be a valid PNG image.',
                    ]);
                }
            } else {
                $validated['ticket_signature_data'] = null;
            }
        } else {
            unset($validated['ticket_signature_data']);
        }

        $statusChanged = $problemRequest->status !== $validated['status'];

        DB::transaction(function () use ($problemRequest, $validated, $statusChanged): void {
            $problemRequest->update($validated);

            if ($statusChanged && $problemRequest->user !== null) {
                $problemRequest->user->notify(new RequestStatusUpdated(
                    $problemRequest->request_number,
                    $problemRequest->status,
                ));
            }
        });

        return to_route('admin.problem-requests')
            ->with('status', 'Problem request updated successfully.');
    }

    public function archive(ProblemRequest $problemRequest): RedirectResponse
    {
        $problemRequest->delete();

        return to_route('admin.problem-requests')
            ->with('status', 'Problem request archived successfully.');
    }

    public function restore(ProblemRequest $problemRequest): RedirectResponse
    {
        abort_unless($problemRequest->trashed(), 404);

        $problemRequest->restore();

        return to_route('admin.archive')
            ->with('status', 'Problem request restored successfully.');
    }

    public function ticket(ProblemRequest $problemRequest): JsonResponse
    {
        return response()->json([
            'ticket_serial_number' => $problemRequest->ticket_serial_number,
            'ticket_equipment_type' => $problemRequest->ticket_equipment_type,
            'ticket_inspection_defects' => $problemRequest->ticket_inspection_defects,
            'ticket_service_rendered' => $problemRequest->ticket_service_rendered,
            'ticket_remarks' => $problemRequest->ticket_remarks,
            'ticket_service_technician' => $problemRequest->ticket_service_technician,
            'ticket_noted_by' => $problemRequest->ticket_noted_by,
            'ticket_acknowledged_by' => $problemRequest->ticket_acknowledged_by,
            'ticket_signature_mode' => $problemRequest->ticket_signature_mode,
            'ticket_signature_data' => $problemRequest->ticket_signature_data,
        ]);
    }

    public function downloadAttachment(ProblemRequest $problemRequest): StreamedResponse
    {
        $attachmentPath = $problemRequest->attachment_path;

        abort_if($attachmentPath === null || ! Storage::exists($attachmentPath), 404);

        return Storage::download($attachmentPath, basename($attachmentPath));
    }
}
