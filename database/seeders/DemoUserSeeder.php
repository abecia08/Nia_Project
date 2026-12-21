<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DemoUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (! app()->environment('local')) {
            $this->command?->warn('Demo accounts are only created in the local environment.');

            return;
        }

        $demoUsers = [
            [
                'employee_number' => 'ADMIN001',
                'name' => 'Temporary Admin',
                'email' => 'admin@nia-x.local',
                'role' => 'admin',
            ],
            [
                'employee_number' => 'EMP001',
                'name' => 'Temporary Employee',
                'email' => 'employee@nia-x.local',
                'role' => 'employee',
            ],
        ];
        $credentialLines = [
            'Temporary NIA-X CIMS demo credentials',
            'These accounts are for local development only.',
            '',
        ];

        foreach ($demoUsers as $attributes) {
            $password = Str::password(20);

            User::updateOrCreate(
                ['employee_number' => $attributes['employee_number']],
                [...$attributes, 'password' => $password],
            );

            $credentialLines[] = ucfirst($attributes['role']);
            $credentialLines[] = "Employee number: {$attributes['employee_number']}";
            $credentialLines[] = "Password: {$password}";
            $credentialLines[] = '';
        }

        $credentialsFile = base_path('temp-credentials.txt');
        $written = file_put_contents($credentialsFile, implode(PHP_EOL, $credentialLines));

        if ($written === false) {
            throw new \RuntimeException('Could not write temporary credentials to the project root.');
        }

        $this->command?->info("Temporary credentials written to {$credentialsFile}");
    }
}
