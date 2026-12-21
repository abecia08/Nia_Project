<?php

namespace Tests\Feature;

use App\Models\Computer;
use App\Models\Software;
use App\Models\SoftwareLicenseAssignment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class SoftwareManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_add_a_software_license(): void
    {
        $admin = User::factory()->create([
            'employee_number' => 'ADMIN301',
            'role' => 'admin',
        ]);

        $response = $this->actingAs($admin)->post(route('admin.software.store'), [
            'name' => 'Design Studio',
            'version' => '2026.1',
            'publisher' => 'Example Publisher',
            'category' => 'design',
            'license_type' => 'Subscription',
            'license_count' => 25,
            'seats_used' => 0,
            'product_key' => 'SUB-TEST-KEY',
            'activation_date' => '2026-06-30',
            'duration' => 1,
            'duration_unit' => 'years',
            'target_computer_id' => Computer::factory()->create([
                'asset_id' => 'IT-3301',
            ])->id,
        ]);

        $response->assertRedirect(route('admin.software'))
            ->assertSessionHas('status', 'Software title added successfully.');
        $this->assertDatabaseHas('software', [
            'name' => 'Design Studio',
            'version' => '2026.1',
            'publisher' => 'Example Publisher',
            'category' => 'design',
            'license_type' => 'Subscription',
            'license_count' => 25,
            'seats_used' => 0,
            'target_computer_id' => Computer::where('asset_id', 'IT-3301')->value('id'),
        ]);

        $software = Software::where('name', 'Design Studio')->firstOrFail();
        $this->assertSame(12, $software->duration_months);
        $this->assertSame('2027-06-30', $software->renewal_date->toDateString());
        $this->get(route('admin.software'))
            ->assertOk()
            ->assertSee('1 year');
    }

    public function test_admin_cannot_assign_software_to_archived_users(): void
    {
        $admin = User::factory()->create([
            'employee_number' => 'ADMIN302',
            'role' => 'admin',
        ]);
        $archivedEmployee = User::factory()->create();
        $archivedEmployee->delete();

        $this->actingAs($admin)
            ->from(route('admin.software'))
            ->post(route('admin.software.store'), [
                'name' => 'Archived Assignment Test',
                'version' => '1.0',
                'publisher' => 'Example Publisher',
                'category' => 'utility',
                'license_type' => 'Subscription',
                'product_key' => 'ARCHIVE-TEST-KEY',
                'activation_date' => '2026-01-01',
                'duration' => 12,
                'duration_unit' => 'months',
                'license_count' => 2,
                'assignments' => [
                    [
                        'seat_number' => 1,
                        'user_id' => $archivedEmployee->id,
                        'license_email' => 'license@example.test',
                        'license_password' => 'license-password',
                    ],
                ],
            ])
            ->assertRedirect(route('admin.software'))
            ->assertSessionHasErrors('assignments.0.user_id');

        $this->assertDatabaseMissing('software', ['name' => 'Archived Assignment Test']);
    }

    public function test_freeware_can_be_added_without_license_seats(): void
    {
        $admin = User::factory()->create([
            'employee_number' => 'ADMIN302',
            'role' => 'admin',
        ]);

        $this->actingAs($admin)
            ->post(route('admin.software.store'), [
                'name' => 'Open Archive Tool',
                'publisher' => 'Community Publisher',
                'category' => 'utility',
                'license_type' => 'Freeware',
                'target_computer_id' => Computer::factory()->create()->id,
            ])
            ->assertRedirect(route('admin.software'));

        $this->assertDatabaseHas('software', [
            'name' => 'Open Archive Tool',
            'license_type' => 'Freeware',
            'license_count' => null,
            'seats_used' => 0,
            'renewal_date' => null,
        ]);
    }

    public function test_software_registration_requires_subscription_renewal_and_valid_seat_counts(): void
    {
        $admin = User::factory()->create([
            'employee_number' => 'ADMIN303',
            'role' => 'admin',
        ]);

        $this->actingAs($admin)
            ->from(route('admin.software'))
            ->post(route('admin.software.store'), [
                'name' => 'Design Studio',
                'publisher' => 'Example Publisher',
                'category' => 'design',
                'license_type' => 'Subscription',
                'license_count' => 10,
                'seats_used' => 12,
                'product_key' => 'SUB-TEST-KEY',
                'activation_date' => '2026-06-30',
                'duration' => 12,
                'duration_unit' => 'months',
                'target_computer_id' => Computer::factory()->create()->id,
            ])
            ->assertRedirect(route('admin.software'))
            ->assertSessionHasErrors(['seats_used']);

        $this->assertDatabaseCount('software', 0);
    }

    public function test_software_can_be_targeted_to_an_existing_computer(): void
    {
        $admin = User::factory()->create([
            'employee_number' => 'ADMIN305',
            'role' => 'admin',
        ]);
        $computer = Computer::factory()->create([
            'asset_id' => 'IT-3305',
            'manufacturer' => 'Dell',
            'model' => 'Latitude 5440',
        ]);

        $this->actingAs($admin)
            ->post(route('admin.software.store'), [
                'name' => 'Device Security Suite',
                'publisher' => 'Example Security',
                'category' => 'utility',
                'license_type' => 'Perpetual',
                'license_count' => 1,
                'seats_used' => 1,
                'product_key' => 'PERPETUAL-TEST-KEY',
                'target_computer_id' => $computer->id,
            ])
            ->assertRedirect(route('admin.software'));

        $this->assertDatabaseHas('software', [
            'name' => 'Device Security Suite',
            'target_computer_id' => $computer->id,
        ]);

        $this->get(route('admin.software'))
            ->assertOk()
            ->assertSee('Installed on')
            ->assertSee('Dell Latitude 5440')
            ->assertDontSee('<small>IT-3305</small>', false);
    }

    public function test_software_can_be_created_without_a_deployment_target(): void
    {
        $admin = User::factory()->create([
            'employee_number' => 'ADMIN306',
            'role' => 'admin',
        ]);

        $this->actingAs($admin)
            ->from(route('admin.software'))
            ->post(route('admin.software.store'), [
                'name' => 'Device Security Suite',
                'publisher' => 'Example Security',
                'category' => 'utility',
                'license_type' => 'Perpetual',
                'license_count' => 1,
                'seats_used' => 1,
                'product_key' => 'PERPETUAL-TEST-KEY',
            ])
            ->assertRedirect(route('admin.software'))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('software', [
            'name' => 'Device Security Suite',
            'target_computer_id' => null,
        ]);

        $this->get(route('admin.software'))
            ->assertOk()
            ->assertSee('Not applicable');
    }

    public function test_software_target_must_be_an_existing_computer(): void
    {
        $admin = User::factory()->create([
            'employee_number' => 'ADMIN307',
            'role' => 'admin',
        ]);

        $this->actingAs($admin)
            ->from(route('admin.software'))
            ->post(route('admin.software.store'), [
                'name' => 'Device Security Suite',
                'publisher' => 'Example Security',
                'category' => 'utility',
                'license_type' => 'Perpetual',
                'license_count' => 1,
                'seats_used' => 1,
                'product_key' => 'PERPETUAL-TEST-KEY',
                'target_computer_id' => 999999,
            ])
            ->assertRedirect(route('admin.software'))
            ->assertSessionHasErrors('target_computer_id');

        $this->assertDatabaseCount('software', 0);
    }

    public function test_license_duration_cannot_exceed_ten_years(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->from(route('admin.software'))
            ->post(route('admin.software.store'), [
                'name' => 'Long License',
                'publisher' => 'Example Publisher',
                'category' => 'utility',
                'license_type' => 'Subscription',
                'product_key' => 'LONG-LICENSE-KEY',
                'activation_date' => '2026-01-01',
                'duration' => 11,
                'duration_unit' => 'years',
                'license_count' => 1,
            ])
            ->assertRedirect(route('admin.software'))
            ->assertInvalid(['duration' => 'greater than 10']);

        $this->assertDatabaseCount('software', 0);
    }

    public function test_admin_can_update_software_duration_in_years(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $software = Software::factory()->create([
            'license_type' => 'Subscription',
            'activation_date' => '2026-03-01',
            'duration_months' => 12,
            'renewal_date' => '2027-03-01',
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.software.update', $software), [
                'name' => $software->name,
                'version' => $software->version,
                'publisher' => $software->publisher,
                'category' => $software->category,
                'license_type' => 'Subscription',
                'activation_date' => '2026-03-01',
                'duration' => 2,
                'duration_unit' => 'years',
                'license_count' => 10,
            ])
            ->assertRedirect(route('admin.software'))
            ->assertSessionHasNoErrors();

        $software->refresh();
        $this->assertSame(24, $software->duration_months);
        $this->assertSame('2028-03-01', $software->renewal_date->toDateString());
    }

    public function test_admin_can_create_multiple_license_seat_assignments(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $employee = User::factory()->create(['role' => 'employee', 'email' => 'employee@example.test']);

        $this->actingAs($admin)
            ->post(route('admin.software.store'), [
                'name' => 'Assigned Suite',
                'publisher' => 'Example Publisher',
                'category' => 'productivity',
                'license_type' => 'Volume License',
                'product_key' => 'VOLUME-TEST-KEY',
                'activation_date' => '2026-01-01',
                'duration' => 12,
                'duration_unit' => 'months',
                'license_count' => 2,
                'assignments' => [[
                    'seat_number' => 1,
                    'user_id' => $employee->id,
                    'license_email' => 'license-login@example.test',
                    'license_password' => 'secret-license-password',
                ]],
            ])
            ->assertRedirect(route('admin.software'))
            ->assertSessionHasNoErrors();

        $software = Software::where('name', 'Assigned Suite')->firstOrFail();
        $this->assertSame(1, $software->assignedSeatCount());
        $this->assertSame(1, $software->availableSeatCount());
        $this->assertSame('2027-01-01', $software->renewal_date->toDateString());
        $assignment = $software->licenseAssignments()->firstOrFail();
        $this->assertSame('license-login@example.test', $assignment->license_email);
        $this->assertSame('secret-license-password', $assignment->license_password);
        $this->assertNotSame('license-login@example.test', DB::table('software_license_assignments')->where('id', $assignment->id)->value('license_email'));
        $this->assertNotSame('secret-license-password', DB::table('software_license_assignments')->where('id', $assignment->id)->value('license_password'));
        $this->assertArrayNotHasKey('license_email', $assignment->toArray());
        $this->assertArrayNotHasKey('license_password', $assignment->toArray());
        $this->assertDatabaseHas('software_license_assignments', [
            'software_id' => $software->id,
            'user_id' => $employee->id,
            'seat_number' => 1,
            'status' => 'assigned',
        ]);

        $this->get(route('admin.software'))
            ->assertOk()
            ->assertSee('license-login@example.test')
            ->assertDontSee('secret-license-password');
    }

    public function test_license_assignments_require_a_valid_email_and_password(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $employee = User::factory()->create(['role' => 'employee']);

        $this->actingAs($admin)
            ->from(route('admin.software'))
            ->post(route('admin.software.store'), [
                'name' => 'Credential Validation Suite',
                'publisher' => 'Example Publisher',
                'category' => 'utility',
                'license_type' => 'Perpetual',
                'product_key' => 'PERPETUAL-VALIDATION-KEY',
                'license_count' => 1,
                'assignments' => [[
                    'seat_number' => 1,
                    'user_id' => $employee->id,
                    'license_email' => 'not-an-email',
                    'license_password' => '',
                ]],
            ])
            ->assertRedirect(route('admin.software'))
            ->assertInvalid([
                'assignments.0.license_email' => 'valid email address',
                'assignments.0.license_password' => 'required',
            ]);

        $this->assertDatabaseCount('software', 0);
        $this->assertDatabaseCount('software_license_assignments', 0);
    }

    public function test_license_assignments_reject_computer_fields(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $employee = User::factory()->create(['role' => 'employee']);
        $computer = Computer::factory()->create();

        $this->actingAs($admin)
            ->from(route('admin.software'))
            ->post(route('admin.software.store'), [
                'name' => 'No Equipment Assignment Suite',
                'publisher' => 'Example Publisher',
                'category' => 'utility',
                'license_type' => 'Perpetual',
                'product_key' => 'PERPETUAL-EQUIPMENT-KEY',
                'license_count' => 1,
                'assignments' => [[
                    'seat_number' => 1,
                    'user_id' => $employee->id,
                    'license_email' => 'license@example.test',
                    'license_password' => 'license-password',
                    'computer_id' => $computer->id,
                ]],
            ])
            ->assertRedirect(route('admin.software'))
            ->assertInvalid(['assignments.0' => 'array']);

        $this->assertDatabaseCount('software', 0);
        $this->assertDatabaseCount('software_license_assignments', 0);
    }

    public function test_admin_can_add_multiple_encrypted_login_accounts_to_software(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $software = Software::factory()->create(['name' => 'Mail Client']);

        $this->actingAs($admin)
            ->post(route('admin.software.accounts.store', $software), [
                'account_name' => 'Shared mailbox',
                'username' => 'mail-login@example.test',
                'password' => 'secret-mail-password',
                'password_confirmation' => 'secret-mail-password',
            ])
            ->assertRedirect(route('admin.software'))
            ->assertSessionHas('status', 'Software account added successfully.');

        $account = $software->accounts()->firstOrFail();
        $this->assertSame('mail-login@example.test', $account->username);
        $this->assertSame('secret-mail-password', $account->password);
        $this->assertNotSame('mail-login@example.test', DB::table('software_accounts')->where('id', $account->id)->value('username'));
        $this->assertNotSame('secret-mail-password', DB::table('software_accounts')->where('id', $account->id)->value('password'));
        $this->assertArrayNotHasKey('username', $account->toArray());
        $this->assertArrayNotHasKey('password', $account->toArray());

        $this->post(route('admin.software.accounts.store', $software), [
            'account_name' => 'Support mailbox',
            'username' => 'support-login@example.test',
            'password' => 'secret-support-password',
            'password_confirmation' => 'secret-support-password',
        ])->assertSessionHas('status', 'Software account added successfully.');

        $this->assertSame(2, $software->accounts()->count());

        $this->actingAs($admin)
            ->get(route('admin.software'))
            ->assertOk()
            ->assertSee('Shared mailbox')
            ->assertSee('••••••••')
            ->assertDontSee('mail-login@example.test')
            ->assertDontSee('secret-mail-password');
    }

    public function test_employee_cannot_add_software_login_accounts(): void
    {
        $employee = User::factory()->create(['role' => 'employee']);
        $software = Software::factory()->create();

        $this->actingAs($employee)
            ->post(route('admin.software.accounts.store', $software), [])
            ->assertForbidden();

        $this->assertDatabaseCount('software_accounts', 0);
    }

    public function test_software_account_password_confirmation_is_required(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $software = Software::factory()->create();

        $this->actingAs($admin)
            ->from(route('admin.software'))
            ->post(route('admin.software.accounts.store', $software), [
                'account_name' => 'Shared mailbox',
                'username' => 'mail-login@example.test',
                'password' => 'secret-mail-password',
                'password_confirmation' => 'different-password',
                'account_software_id' => $software->id,
            ])
            ->assertRedirect(route('admin.software'))
            ->assertSessionHasErrors(['password'], null, 'softwareAccount');

        $this->assertDatabaseCount('software_accounts', 0);
    }

    public function test_assignment_capacity_and_duplicate_seats_are_rejected(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $employee = User::factory()->create(['role' => 'employee']);

        $this->actingAs($admin)
            ->from(route('admin.software'))
            ->post(route('admin.software.store'), [
                'name' => 'Capacity Suite',
                'publisher' => 'Example Publisher',
                'category' => 'utility',
                'license_type' => 'Perpetual',
                'product_key' => 'PERPETUAL-CAPACITY-KEY',
                'license_count' => 1,
                'assignments' => [
                    ['seat_number' => 1, 'user_id' => $employee->id, 'license_email' => 'first@example.test', 'license_password' => 'first-password'],
                    ['seat_number' => 1, 'user_id' => $employee->id, 'license_email' => 'second@example.test', 'license_password' => 'second-password'],
                ],
            ])
            ->assertRedirect(route('admin.software'))
            ->assertSessionHasErrors('assignments');

        $this->assertDatabaseCount('software', 0);
    }

    public function test_admin_can_release_a_license_seat_without_deleting_history(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $employee = User::factory()->create(['role' => 'employee']);
        $computer = Computer::factory()->create();
        $software = Software::factory()->create([
            'license_type' => 'Perpetual',
            'license_count' => 1,
            'seats_used' => 1,
        ]);
        $assignment = SoftwareLicenseAssignment::create([
            'software_id' => $software->id,
            'user_id' => $employee->id,
            'computer_id' => $computer->id,
            'seat_number' => 1,
            'status' => 'assigned',
        ]);

        $this->actingAs($admin)
            ->post(route('admin.software.assignments.release', [$software, $assignment]))
            ->assertRedirect(route('admin.software'))
            ->assertSessionHas('status', 'License seat released successfully.');

        $this->assertDatabaseHas('software_license_assignments', [
            'id' => $assignment->id,
            'status' => 'released',
        ]);
        $this->assertSame(0, $software->fresh()->assignedSeatCount());
        $this->assertSame(1, $software->fresh()->availableSeatCount());
    }

    public function test_employee_cannot_add_software(): void
    {
        $employee = User::factory()->create([
            'employee_number' => 'EMP301',
            'role' => 'employee',
        ]);

        $this->actingAs($employee)
            ->post(route('admin.software.store'), [])
            ->assertForbidden();

        $this->assertDatabaseCount('software', 0);
    }

    public function test_software_catalog_displays_saved_titles(): void
    {
        $admin = User::factory()->create([
            'employee_number' => 'ADMIN304',
            'role' => 'admin',
        ]);
        Software::factory()->create([
            'name' => 'Secure Notes',
            'version' => '4.2',
            'publisher' => 'Example Publisher',
            'license_count' => 10,
            'seats_used' => 6,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.software'))
            ->assertOk()
            ->assertSee('Secure Notes')
            ->assertSee('Example Publisher')
            ->assertSee('License seats')
            ->assertSee('Assigned seats')
            ->assertSee('10')
            ->assertSee('6')
            ->assertSee('Version')
            ->assertSee('Category')
            ->assertSee('Add software')
            ->assertSee('Save software')
            ->assertSee('Duration')
            ->assertSee('data-software-duration-unit', false)
            ->assertSee('value="years"', false)
            ->assertSee('License Email')
            ->assertSee('License Password')
            ->assertSee('data-assignment-license-email', false)
            ->assertSee('data-assignment-license-password', false)
            ->assertDontSee('Install software on computer')
            ->assertDontSee('data-assignment-computer', false)
            ->assertDontSee('Unit / department');
    }

    public function test_software_catalog_shows_only_summary_fields_with_view_and_delete_actions(): void
    {
        $admin = User::factory()->create([
            'employee_number' => 'ADMIN308',
            'role' => 'admin',
        ]);
        $software = Software::factory()->create([
            'name' => 'Secure Notes',
            'version' => '4.2',
            'publisher' => 'Example Publisher',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.software'))
            ->assertOk()
            ->assertSee('Actions')
            ->assertSee('View Secure Notes details')
            ->assertSee('software-name-icon', false)
            ->assertSee('Archive Secure Notes')
            ->assertSee('Software details')
            ->assertSee('id="delete-confirmation-modal"', false)
            ->assertSee('data-software-detail="version"', false)
            ->assertDontSee('<th scope="col">Version</th>', false)
            ->assertDontSee('<th scope="col">Category</th>', false)
            ->assertDontSee('<th scope="col">Renewal</th>', false);
    }

    public function test_admin_can_archive_a_software_title(): void
    {
        $admin = User::factory()->create([
            'employee_number' => 'ADMIN309',
            'role' => 'admin',
        ]);
        $software = Software::factory()->create([
            'name' => 'Temporary Utility',
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.software.archive', $software))
            ->assertRedirect(route('admin.software'))
            ->assertSessionHas('status', 'Software title archived successfully.');

        $this->assertModelExists($software);
        $this->assertTrue($software->fresh()->trashed());
    }

    public function test_employee_cannot_archive_a_software_title(): void
    {
        $employee = User::factory()->create([
            'employee_number' => 'EMP302',
            'role' => 'employee',
        ]);
        $software = Software::factory()->create();

        $this->actingAs($employee)
            ->delete(route('admin.software.archive', $software))
            ->assertForbidden();

        $this->assertModelExists($software);
    }
}
