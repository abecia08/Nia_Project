<?php

namespace Database\Seeders;

use App\Models\Computer;
use App\Models\Software;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoInventorySeeder extends Seeder
{
    private const TARGET_RECORD_COUNT = 10;

    public function run(): void
    {
        if (! app()->environment('local')) {
            $this->command?->warn('Demo inventory is only created in the local environment.');

            return;
        }

        User::factory()
            ->count(max(0, self::TARGET_RECORD_COUNT - User::query()->count()))
            ->create(['role' => 'employee']);

        $employee = User::query()->where('role', 'employee')->first();

        if ($employee === null) {
            $employee = User::factory()->create(['role' => 'employee']);
        }

        $currentComputerCount = Computer::query()->count();

        for ($index = $currentComputerCount; $index < self::TARGET_RECORD_COUNT; $index++) {
            $status = Computer::STATUSES[$index % count(Computer::STATUSES)];
            $attributes = ['status' => $status];

            if ($status === 'assigned') {
                $attributes['user_id'] = $employee->id;
            }

            Computer::factory()->create($attributes);
        }

        $computerIds = Computer::query()->pluck('id')->all();
        $missingSoftwareCount = max(0, self::TARGET_RECORD_COUNT - Software::query()->count());

        for ($index = 0; $index < $missingSoftwareCount; $index++) {
            Software::factory()->create([
                'target_computer_id' => $computerIds[$index % count($computerIds)],
            ]);
        }

        $this->command?->info(sprintf(
            'Demo data ensured: %d users, %d computers, %d software titles.',
            User::query()->count(),
            Computer::query()->count(),
            Software::query()->count(),
        ));
    }
}
