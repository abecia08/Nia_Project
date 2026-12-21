<?php

namespace Database\Seeders;

use App\Models\ProblemRequest;
use Illuminate\Database\Seeder;

class ProblemRequestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (! app()->environment('local')) {
            $this->command?->warn('Sample problem requests are only created in the local environment.');

            return;
        }

        $requests = [
            [
                'request_number' => 'REQ-0248',
                'issue' => 'Unable to connect to VPN',
                'affected_asset' => 'IT-0093 · Lenovo ThinkPad T14',
                'requester' => 'Priya Patel',
                'category' => 'Network',
                'description' => null,
                'priority' => 'high',
                'assigned_to' => 'Alex Morgan',
                'status' => 'open',
                'reported_at' => '2025-06-18',
            ],
            [
                'request_number' => 'REQ-0247',
                'issue' => 'Laptop running slowly',
                'affected_asset' => 'IT-0108 · Dell Latitude 5440',
                'requester' => 'James Wilson',
                'category' => 'Hardware',
                'description' => null,
                'priority' => 'medium',
                'assigned_to' => 'Daniel Lee',
                'status' => 'progress',
                'reported_at' => '2025-06-18',
            ],
            [
                'request_number' => 'REQ-0246',
                'issue' => 'Software installation',
                'affected_asset' => 'IT-0087 · Apple MacBook Pro 14',
                'requester' => 'Sarah Chen',
                'category' => 'Software',
                'description' => null,
                'priority' => 'low',
                'assigned_to' => 'Alex Morgan',
                'status' => 'open',
                'reported_at' => '2025-06-17',
            ],
            [
                'request_number' => 'REQ-0245',
                'issue' => 'Monitor not detected',
                'affected_asset' => 'IT-0076 · Dell OptiPlex 7010',
                'requester' => 'Michael Brown',
                'category' => 'Hardware',
                'description' => null,
                'priority' => 'medium',
                'assigned_to' => 'Daniel Lee',
                'status' => 'progress',
                'reported_at' => '2025-06-17',
            ],
            [
                'request_number' => 'REQ-0244',
                'issue' => 'Password reset',
                'affected_asset' => 'Microsoft 365 Business',
                'requester' => 'Emily Davis',
                'category' => 'Account access',
                'description' => null,
                'priority' => 'low',
                'assigned_to' => 'Alex Morgan',
                'status' => 'resolved',
                'reported_at' => '2025-06-16',
            ],
            [
                'request_number' => 'REQ-0243',
                'issue' => 'Keyboard replacement',
                'affected_asset' => 'IT-0119 · HP EliteBook 840 G10',
                'requester' => 'Robert Garcia',
                'category' => 'Hardware',
                'description' => null,
                'priority' => 'low',
                'assigned_to' => 'Daniel Lee',
                'status' => 'resolved',
                'reported_at' => '2025-06-16',
            ],
        ];

        foreach ($requests as $request) {
            ProblemRequest::firstOrCreate(
                ['request_number' => $request['request_number']],
                $request,
            );
        }
    }
}
