<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_a_user_account(): void
    {
        $admin = User::factory()->create([
            'employee_number' => 'ADMIN001',
            'role' => 'admin',
        ]);

        $response = $this->actingAs($admin)->post(route('admin.users.store'), [
            'name' => 'Casey Jones',
            'employee_number' => '123456',
            'email' => 'casey@example.test',
            'role' => 'employee',
            'password' => 'temporary-pass',
        ]);

        $response->assertRedirect(route('admin.users'))
            ->assertSessionHas('status', 'User created successfully.');
        $this->assertDatabaseHas('users', [
            'name' => 'Casey Jones',
            'employee_number' => '123456',
            'email' => 'casey@example.test',
            'role' => 'employee',
        ]);

        $createdUser = User::where('employee_number', '123456')->firstOrFail();
        $this->assertTrue(Hash::check('temporary-pass', $createdUser->password));
    }

    public function test_only_admins_can_create_user_accounts(): void
    {
        $employee = User::factory()->create([
            'employee_number' => 'EMP001',
            'role' => 'employee',
        ]);

        $this->actingAs($employee)
            ->post(route('admin.users.store'), [])
            ->assertForbidden();

        $this->assertDatabaseCount('users', 1);
    }

    public function test_user_creation_requires_all_account_fields(): void
    {
        $admin = User::factory()->create([
            'employee_number' => 'ADMIN002',
            'role' => 'admin',
        ]);

        $this->actingAs($admin)
            ->from(route('admin.users'))
            ->post(route('admin.users.store'), [])
            ->assertRedirect(route('admin.users'))
            ->assertSessionHasErrors([
                'name' => 'The name field is required.',
                'employee_number' => 'The employee number field is required.',
                'email' => 'The email field is required.',
                'role' => 'The role field is required.',
                'password' => 'The password field is required.',
            ]);

        $this->assertDatabaseCount('users', 1);
    }

    public function test_user_creation_rejects_duplicate_identifiers_and_invalid_passwords(): void
    {
        $admin = User::factory()->create([
            'employee_number' => 'ADMIN003',
            'role' => 'admin',
        ]);
        User::factory()->create([
            'employee_number' => '54321',
            'email' => 'existing@example.test',
        ]);

        $this->actingAs($admin)
            ->from(route('admin.users'))
            ->post(route('admin.users.store'), [
                'name' => 'Duplicate User',
                'employee_number' => '54321',
                'email' => 'existing@example.test',
                'role' => 'employee',
                'password' => 'short',
            ])
            ->assertRedirect(route('admin.users'))
            ->assertSessionHasErrors([
                'employee_number' => 'The employee number has already been taken.',
                'email' => 'The email has already been taken.',
                'password' => 'The password field must be at least 8 characters.',
            ]);

        $this->assertDatabaseCount('users', 2);
    }

    public function test_admin_can_view_user_action_icons_and_details(): void
    {
        $admin = User::factory()->create([
            'employee_number' => 'ADMIN004',
            'role' => 'admin',
        ]);
        $employee = User::factory()->create([
            'name' => 'Taylor Reed',
            'employee_number' => '24680',
            'email' => 'taylor.reed@example.test',
            'role' => 'employee',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.users'))
            ->assertOk()
            ->assertSee('View details for Taylor Reed')
            ->assertDontSee('taylor.reed@example.test')
            ->assertDontSee('Edit password for Taylor Reed')
            ->assertSee('Change password')
            ->assertSee('Archive Taylor Reed')
            ->assertSee('Archive selected')
            ->assertSee('Select users')
            ->assertSee('data-user-selection-toggle', false)
            ->assertSee('data-user-selection-actions hidden', false)
            ->assertSee('data-user-select-all', false)
            ->assertSee('data-user-select', false)
            ->assertSee('<th class="user-select-column" scope="col" hidden>', false)
            ->assertSee('<td class="user-select-column" hidden>', false)
            ->assertSee(route('admin.users.bulk-archive'))
            ->assertSee('id="delete-confirmation-modal"', false)
            ->assertSee('data-user-details-modal', false)
            ->assertSee('class="user-details-card"', false)
            ->assertSee('data-user-detail="name"', false)
            ->assertSee('data-user-detail="employee-number"', false);
    }

    public function test_admin_can_update_a_user_password(): void
    {
        $admin = User::factory()->create([
            'employee_number' => 'ADMIN005',
            'role' => 'admin',
        ]);
        $employee = User::factory()->create([
            'employee_number' => '13579',
            'password' => 'old-password',
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.users.password.update', $employee), [
                'password' => 'new-secure-password',
                'password_confirmation' => 'new-secure-password',
            ])
            ->assertRedirect(route('admin.users'))
            ->assertSessionHas('status', "Password updated for {$employee->name}.");

        $this->assertTrue(Hash::check('new-secure-password', $employee->fresh()->password));
    }

    public function test_user_password_update_rejects_mismatched_confirmation(): void
    {
        $admin = User::factory()->create([
            'employee_number' => 'ADMIN006',
            'role' => 'admin',
        ]);
        $employee = User::factory()->create([
            'employee_number' => '11223',
            'password' => 'old-password',
        ]);

        $this->actingAs($admin)
            ->from(route('admin.users').'?password_user='.$employee->id)
            ->patch(route('admin.users.password.update', $employee), [
                'password' => 'new-secure-password',
                'password_confirmation' => 'different-password',
            ])
            ->assertRedirect(route('admin.users').'?password_user='.$employee->id)
            ->assertSessionHasErrors('password');

        $this->assertTrue(Hash::check('old-password', $employee->fresh()->password));
    }

    public function test_admin_can_archive_another_user(): void
    {
        $admin = User::factory()->create([
            'employee_number' => 'ADMIN007',
            'role' => 'admin',
        ]);
        $employee = User::factory()->create([
            'employee_number' => '33445',
        ]);

        $this->actingAs($admin)
            ->followingRedirects()
            ->delete(route('admin.users.archive', $employee))
            ->assertOk()
            ->assertSee("{$employee->name} was archived.")
            ->assertSee('id="settings-modal"', false)
            ->assertSee('data-open-on-load="false"', false)
            ->assertDontSee('data-open-on-load="true"', false);

        $this->assertModelExists($employee);
        $this->assertTrue($employee->fresh()->trashed());
    }

    public function test_admin_cannot_archive_their_own_account(): void
    {
        $admin = User::factory()->create([
            'employee_number' => 'ADMIN008',
            'role' => 'admin',
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.users.archive', $admin))
            ->assertForbidden();

        $this->assertModelExists($admin);
    }

    public function test_admin_can_bulk_archive_selected_users_without_archiving_unselected_users(): void
    {
        $admin = User::factory()->create([
            'employee_number' => 'ADMIN-BULK-001',
            'role' => 'admin',
        ]);
        $firstUser = User::factory()->create();
        $secondUser = User::factory()->create();
        $unselectedUser = User::factory()->create();

        $this->actingAs($admin)
            ->from(route('admin.users'))
            ->delete(route('admin.users.bulk-archive'), [
                'users' => [$firstUser->id, $secondUser->id],
            ])
            ->assertRedirect(route('admin.users'))
            ->assertSessionHas('status', '2 users were archived.');

        $this->assertModelExists($firstUser);
        $this->assertModelExists($secondUser);
        $this->assertTrue($firstUser->fresh()->trashed());
        $this->assertTrue($secondUser->fresh()->trashed());
        $this->assertModelExists($unselectedUser);
        $this->assertFalse($unselectedUser->fresh()->trashed());
        $this->assertModelExists($admin);
    }

    public function test_bulk_archive_forbids_archiving_the_current_admin_and_keeps_all_selected_users(): void
    {
        $admin = User::factory()->create([
            'employee_number' => 'ADMIN-BULK-002',
            'role' => 'admin',
        ]);
        $employee = User::factory()->create();

        $this->actingAs($admin)
            ->delete(route('admin.users.bulk-archive'), [
                'users' => [$employee->id, $admin->id],
            ])
            ->assertForbidden();

        $this->assertModelExists($admin);
        $this->assertModelExists($employee);
    }

    public function test_bulk_archive_requires_at_least_one_selected_user(): void
    {
        $admin = User::factory()->create([
            'employee_number' => 'ADMIN-BULK-003',
            'role' => 'admin',
        ]);

        $this->actingAs($admin)
            ->from(route('admin.users'))
            ->delete(route('admin.users.bulk-archive'), ['users' => []])
            ->assertRedirect(route('admin.users'))
            ->assertSessionHasErrors('users');
    }

    public function test_bulk_archive_rejects_duplicate_user_ids(): void
    {
        $admin = User::factory()->create([
            'employee_number' => 'ADMIN-BULK-004',
            'role' => 'admin',
        ]);
        $employee = User::factory()->create();

        $this->actingAs($admin)
            ->from(route('admin.users'))
            ->delete(route('admin.users.bulk-archive'), [
                'users' => [$employee->id, $employee->id],
            ])
            ->assertRedirect(route('admin.users'))
            ->assertSessionHasErrors('users.1');

        $this->assertModelExists($employee);
    }

    public function test_bulk_archive_rejects_unknown_user_ids(): void
    {
        $admin = User::factory()->create([
            'employee_number' => 'ADMIN-BULK-005',
            'role' => 'admin',
        ]);

        $this->actingAs($admin)
            ->from(route('admin.users'))
            ->delete(route('admin.users.bulk-archive'), ['users' => [999999]])
            ->assertRedirect(route('admin.users'))
            ->assertSessionHasErrors('users.0');
    }

    public function test_admin_can_update_their_settings_and_change_password(): void
    {
        $admin = User::factory()->create([
            'name' => 'Original Admin',
            'email' => 'admin@example.test',
            'employee_number' => 'ADMIN-SETTINGS-1',
            'password' => 'old-password',
            'role' => 'admin',
        ]);

        $this->actingAs($admin)
            ->followingRedirects()
            ->patch(route('admin.settings.update'), [
                'name' => 'Updated Admin',
                'email' => 'updated-admin@example.test',
                'current_password' => 'old-password',
                'password' => 'new-secure-password',
                'password_confirmation' => 'new-secure-password',
            ])
            ->assertOk()
            ->assertSee('Settings updated successfully.')
            ->assertSee('data-open-on-load="true"', false);

        $this->assertDatabaseHas('users', [
            'id' => $admin->id,
            'name' => 'Updated Admin',
            'email' => 'updated-admin@example.test',
            'employee_number' => 'ADMIN-SETTINGS-1',
            'role' => 'admin',
        ]);
        $this->assertTrue(Hash::check('new-secure-password', $admin->fresh()->password));
    }

    public function test_admin_settings_update_requires_the_current_password_to_change_password(): void
    {
        $admin = User::factory()->create([
            'name' => 'Original Admin',
            'email' => 'admin.current@example.test',
            'employee_number' => 'ADMIN-SETTINGS-2',
            'password' => 'old-password',
            'role' => 'admin',
        ]);

        $this->actingAs($admin)
            ->from(route('admin.dashboard'))
            ->patch(route('admin.settings.update'), [
                'name' => 'Changed Name',
                'email' => 'admin.current@example.test',
                'current_password' => 'incorrect-password',
                'password' => 'new-secure-password',
                'password_confirmation' => 'new-secure-password',
            ])
            ->assertRedirect(route('admin.dashboard'))
            ->assertSessionHasErrors('current_password');

        $this->assertSame('Original Admin', $admin->fresh()->name);
        $this->assertTrue(Hash::check('old-password', $admin->fresh()->password));
    }

    public function test_employee_cannot_access_admin_settings_update(): void
    {
        $employee = User::factory()->create([
            'employee_number' => 'EMP-SETTINGS-1',
            'role' => 'employee',
        ]);

        $this->actingAs($employee)
            ->patch(route('admin.settings.update'), [
                'name' => 'Changed Name',
                'email' => 'changed@example.test',
            ])
            ->assertForbidden();
    }

    public function test_employee_cannot_change_passwords_or_archive_accounts(): void
    {
        $employee = User::factory()->create([
            'employee_number' => 'EMP002',
            'role' => 'employee',
        ]);
        $targetUser = User::factory()->create([
            'employee_number' => '55667',
            'password' => 'old-password',
        ]);

        $this->actingAs($employee)
            ->patch(route('admin.users.password.update', $targetUser), [
                'password' => 'new-secure-password',
                'password_confirmation' => 'new-secure-password',
            ])
            ->assertForbidden();

        $this->delete(route('admin.users.archive', $targetUser))->assertForbidden();
        $this->delete(route('admin.users.bulk-archive'), ['users' => [$targetUser->id]])
            ->assertForbidden();

        $this->assertModelExists($targetUser);
        $this->assertTrue(Hash::check('old-password', $targetUser->fresh()->password));
    }
}
