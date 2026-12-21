<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Computer;
use App\Models\ProblemRequest;
use App\Models\Software;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use RuntimeException;

class ArchiveController extends Controller
{
    public function index(): View
    {
        return view('admin.archive', [
            'users' => User::onlyTrashed()->orderByDesc('archived_at')->get(),
            'computers' => Computer::onlyTrashed()->orderByDesc('archived_at')->get(),
            'softwareTitles' => Software::onlyTrashed()->orderByDesc('archived_at')->get(),
            'problemRequests' => ProblemRequest::onlyTrashed()->orderByDesc('archived_at')->get(),
        ]);
    }

    public function destroyUser(User $user): RedirectResponse
    {
        abort_unless($user->trashed(), 404);

        $user->forceDelete();

        return to_route('admin.archive')->with('status', 'User permanently deleted.');
    }

    public function destroyComputer(Computer $computer): RedirectResponse
    {
        abort_unless($computer->trashed(), 404);

        $computer->forceDelete();

        return to_route('admin.archive')->with('status', 'Computer permanently deleted.');
    }

    public function destroySoftware(Software $software): RedirectResponse
    {
        abort_unless($software->trashed(), 404);

        $software->forceDelete();

        return to_route('admin.archive')->with('status', 'Software title permanently deleted.');
    }

    public function destroyProblemRequest(ProblemRequest $problemRequest): RedirectResponse
    {
        abort_unless($problemRequest->trashed(), 404);

        $attachmentPath = $problemRequest->attachment_path;
        $problemRequest->forceDelete();

        if ($attachmentPath !== null && ! Storage::delete($attachmentPath)) {
            throw new RuntimeException('Unable to delete the problem request attachment from storage.');
        }

        return to_route('admin.archive')->with('status', 'Problem request permanently deleted.');
    }
}
