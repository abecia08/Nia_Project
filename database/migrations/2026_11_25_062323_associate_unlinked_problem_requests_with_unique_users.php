<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $userIdsByUniqueName = DB::table('users')
            ->select(['id', 'name'])
            ->get()
            ->groupBy('name')
            ->filter(fn (Collection $users): bool => $users->count() === 1)
            ->map(fn (Collection $users): int => (int) $users->first()->id);

        DB::table('problem_requests')
            ->whereNull('user_id')
            ->select(['id', 'requester'])
            ->chunkById(500, function (Collection $requests) use ($userIdsByUniqueName): void {
                $requestIdsByUser = [];

                foreach ($requests as $request) {
                    $userId = $userIdsByUniqueName->get($request->requester);

                    if ($userId !== null) {
                        $requestIdsByUser[$userId][] = $request->id;
                    }
                }

                foreach ($requestIdsByUser as $userId => $requestIds) {
                    DB::table('problem_requests')
                        ->whereNull('user_id')
                        ->whereIn('id', $requestIds)
                        ->update(['user_id' => $userId]);
                }
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // This backfill cannot be reversed without risking unlinking newer requests.
    }
};
