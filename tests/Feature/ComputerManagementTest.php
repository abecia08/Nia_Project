<?php

namespace Tests\Feature;

use App\Models\Computer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ComputerManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_register_a_computer(): void
    {
        $admin = User::factory()->create([
            'employee_number' => 'ADMIN201',
            'role' => 'admin',
        ]);
        $employee = User::factory()->create([
            'employee_number' => 'EMP201',
        ]);

        $response = $this->actingAs($admin)->post(route('admin.computers.store'), [
            'device_type' => 'Laptop',
            'asset_id' => 'IT-0249',
            'serial_number' => '5CD4491X',
            'manufacturer' => 'HP',
            'model' => 'EliteBook 840 G11',
            'processor' => 'Intel Core Ultra 7',
            'memory' => '16 GB',
            'storage_type' => 'NVMe SSD',
            'storage_capacity' => '512 GB',
            'operating_system' => 'Windows 11 Pro',
            'screen_size' => '14 in',
            'graphics' => 'Integrated graphics',
            'location' => 'HQ · IT storage',
            'status' => 'assigned',
            'user_id' => $employee->id,
            'assigned_at' => '2026-12-01',
            'warranty_expires' => '2029-11-24',
        ]);

        $response->assertRedirect(route('admin.computers'))
            ->assertSessionHas('status', 'Computer registered successfully.');
        $this->assertDatabaseHas('computers', [
            'device_type' => 'Laptop',
            'asset_id' => 'IT-0249',
            'serial_number' => '5CD4491X',
            'manufacturer' => 'HP',
            'model' => 'EliteBook 840 G11',
            'storage' => '512 GB NVMe SSD',
            'storage_type' => 'NVMe SSD',
            'storage_capacity' => '512 GB',
            'screen_size' => '14 in',
            'graphics' => 'Integrated graphics',
            'monitor_asset_id' => null,
            'status' => 'assigned',
            'user_id' => $employee->id,
        ]);

        $computer = Computer::where('asset_id', 'IT-0249')->firstOrFail();
        $this->assertSame('2029-11-24', $computer->warranty_expires->toDateString());
        $this->assertSame('2026-12-01', $computer->assigned_at->toDateString());
    }

    public function test_admin_can_register_a_desktop_with_monitor_and_peripherals(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $employee = User::factory()->create();

        $this->actingAs($admin)
            ->post(route('admin.computers.store'), [
                'device_type' => 'Desktop',
                'asset_id' => 'DESK-001',
                'serial_number' => 'DESK-SERIAL-001',
                'manufacturer' => 'Dell',
                'model' => 'OptiPlex 7020',
                'processor' => 'Intel Core i7',
                'memory' => '32 GB',
                'storage_type' => 'NVMe SSD',
                'storage_capacity' => '1 TB',
                'operating_system' => 'Windows 11 Pro',
                'monitor_asset_id' => 'MON-001',
                'monitor_serial_number' => 'MON-SERIAL-001',
                'monitor_manufacturer' => 'Dell',
                'monitor_model' => 'P2425H',
                'monitor_screen_size' => '24 in',
                'monitor_resolution' => '1920 × 1080',
                'peripherals' => ['Keyboard', 'USB-C dock'],
                'location' => 'Head office',
                'status' => 'assigned',
                'user_id' => $employee->id,
                'assigned_at' => '2026-12-05',
                'warranty_expires' => '2030-12-05',
            ])
            ->assertRedirect(route('admin.computers'))
            ->assertSessionHas('status', 'Computer registered successfully.');

        $computer = Computer::where('asset_id', 'DESK-001')->firstOrFail();

        $this->assertDatabaseHas('computers', [
            'id' => $computer->id,
            'device_type' => 'Desktop',
            'storage' => '1 TB NVMe SSD',
            'monitor_asset_id' => 'MON-001',
            'monitor_serial_number' => 'MON-SERIAL-001',
            'monitor_manufacturer' => 'Dell',
            'monitor_model' => 'P2425H',
            'monitor_screen_size' => '24 in',
            'monitor_resolution' => '1920 × 1080',
        ]);
        $this->assertSame(['Keyboard', 'USB-C dock'], $computer->peripherals);
        $this->assertSame('2026-12-05', $computer->assigned_at->toDateString());

        $this->get(route('admin.computers'))
            ->assertOk()
            ->assertSee('data-computer-device-type="Desktop"', false)
            ->assertSee('data-computer-monitor-asset-id="MON-001"', false)
            ->assertSee('data-computer-peripherals="Keyboard, USB-C dock"', false)
            ->assertSee('data-computer-detail="monitor-resolution"', false);
    }

    public function test_desktop_registration_requires_monitor_information(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->from(route('admin.computers'))
            ->post(route('admin.computers.store'), [
                'device_type' => 'Desktop',
                'asset_id' => 'DESK-002',
                'serial_number' => 'DESK-SERIAL-002',
                'manufacturer' => 'Dell',
                'model' => 'OptiPlex 7020',
                'processor' => 'Intel Core i7',
                'memory' => '32 GB',
                'storage_type' => 'NVMe SSD',
                'storage_capacity' => '1 TB',
                'operating_system' => 'Windows 11 Pro',
                'location' => 'Head office',
                'status' => 'available',
            ])
            ->assertRedirect(route('admin.computers'))
            ->assertSessionHasErrors([
                'monitor_asset_id',
                'monitor_serial_number',
                'monitor_manufacturer',
                'monitor_model',
                'monitor_screen_size',
                'monitor_resolution',
            ]);

        $this->assertDatabaseMissing('computers', ['asset_id' => 'DESK-002']);
    }

    public function test_computer_registration_modal_defaults_to_desktop(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('admin.computers'))
            ->assertOk()
            ->assertSee('name="device_type" required data-computer-device-type', false)
            ->assertSee('value="Desktop" selected', false)
            ->assertDontSee('value="Laptop" selected', false)
            ->assertSee('data-device-section="Desktop"', false)
            ->assertSee('data-device-section="Laptop"', false)
            ->assertSee('data-device-section="shared"', false)
            ->assertSee('aria-labelledby="computer-system-unit-heading" hidden disabled', false)
            ->assertSee('aria-labelledby="computer-laptop-heading" hidden disabled', false)
            ->assertSee('aria-labelledby="computer-assignment-heading" hidden disabled', false)
            ->assertSee('Device Information')
            ->assertSee('Assignment Information')
            ->assertSee('Monitor Information')
            ->assertSee('Laptop Information');
    }

    public function test_admin_cannot_assign_a_computer_to_an_archived_user(): void
    {
        $admin = User::factory()->create([
            'employee_number' => 'ADMIN205',
            'role' => 'admin',
        ]);
        $archivedEmployee = User::factory()->create(['employee_number' => 'EMP-ARCHIVED']);
        $archivedEmployee->delete();

        $this->actingAs($admin)
            ->from(route('admin.computers'))
            ->post(route('admin.computers.store'), [
                'device_type' => 'Laptop',
                'asset_id' => 'IT-ARCHIVE-01',
                'serial_number' => 'SERIAL-ARCHIVE-01',
                'manufacturer' => 'HP',
                'model' => 'EliteBook 840',
                'processor' => 'Intel Core i5',
                'memory' => '16 GB',
                'storage_type' => 'NVMe SSD',
                'storage_capacity' => '512 GB',
                'operating_system' => 'Windows 11 Pro',
                'screen_size' => '14 in',
                'graphics' => 'Integrated graphics',
                'location' => 'Head office',
                'status' => 'assigned',
                'user_id' => $archivedEmployee->id,
                'assigned_at' => '2026-12-10',
            ])
            ->assertRedirect(route('admin.computers'))
            ->assertSessionHasErrors('user_id');

        $this->assertDatabaseMissing('computers', ['asset_id' => 'IT-ARCHIVE-01']);
    }

    public function test_admin_cannot_assign_a_computer_to_another_admin(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $otherAdmin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->from(route('admin.computers'))
            ->post(route('admin.computers.store'), [
                'device_type' => 'Laptop',
                'asset_id' => 'IT-ADMIN-ASSIGN',
                'serial_number' => 'SERIAL-ADMIN-ASSIGN',
                'manufacturer' => 'HP',
                'model' => 'EliteBook 840',
                'processor' => 'Intel Core i5',
                'memory' => '16 GB',
                'storage_type' => 'NVMe SSD',
                'storage_capacity' => '512 GB',
                'operating_system' => 'Windows 11 Pro',
                'screen_size' => '14 in',
                'graphics' => 'Integrated graphics',
                'location' => 'Head office',
                'status' => 'assigned',
                'user_id' => $otherAdmin->id,
                'assigned_at' => '2026-12-10',
            ])
            ->assertRedirect(route('admin.computers'))
            ->assertSessionHasErrors('user_id');

        $this->assertDatabaseMissing('computers', ['asset_id' => 'IT-ADMIN-ASSIGN']);
    }

    public function test_assigned_computer_requires_an_assignment_date(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $employee = User::factory()->create(['role' => 'employee']);

        $this->actingAs($admin)
            ->from(route('admin.computers'))
            ->post(route('admin.computers.store'), [
                'device_type' => 'Laptop',
                'asset_id' => 'IT-NO-ASSIGNMENT-DATE',
                'serial_number' => 'SERIAL-NO-ASSIGNMENT-DATE',
                'manufacturer' => 'HP',
                'model' => 'EliteBook 840',
                'processor' => 'Intel Core i5',
                'memory' => '16 GB',
                'storage_type' => 'NVMe SSD',
                'storage_capacity' => '512 GB',
                'operating_system' => 'Windows 11 Pro',
                'screen_size' => '14 in',
                'graphics' => 'Integrated graphics',
                'location' => 'Head office',
                'status' => 'assigned',
                'user_id' => $employee->id,
            ])
            ->assertRedirect(route('admin.computers'))
            ->assertSessionHasErrors('assigned_at');

        $this->assertDatabaseMissing('computers', ['asset_id' => 'IT-NO-ASSIGNMENT-DATE']);
    }

    public function test_computer_registration_requires_identifiers_and_device_details(): void
    {
        $admin = User::factory()->create([
            'employee_number' => 'ADMIN202',
            'role' => 'admin',
        ]);

        $this->actingAs($admin)
            ->from(route('admin.computers'))
            ->post(route('admin.computers.store'), [])
            ->assertRedirect(route('admin.computers'))
            ->assertSessionHasErrors([
                'device_type',
                'asset_id',
                'serial_number',
                'manufacturer',
                'model',
                'processor',
                'memory',
                'storage_type',
                'storage_capacity',
                'operating_system',
                'location',
                'status',
            ]);

        $this->assertDatabaseCount('computers', 0);
    }

    public function test_computer_registration_rejects_unsupported_manufacturer_location_and_status(): void
    {
        $admin = User::factory()->create([
            'employee_number' => 'ADMIN205',
            'role' => 'admin',
        ]);

        $this->actingAs($admin)
            ->from(route('admin.computers'))
            ->post(route('admin.computers.store'), [
                'device_type' => 'Laptop',
                'asset_id' => 'IT-0249',
                'serial_number' => 'SERIAL-0249',
                'manufacturer' => 'Unlisted manufacturer',
                'model' => 'Unknown model',
                'processor' => 'Intel Core i5',
                'memory' => '16 GB',
                'storage_type' => 'NVMe SSD',
                'storage_capacity' => '512 GB',
                'operating_system' => 'Windows 11 Pro',
                'screen_size' => '14 in',
                'graphics' => 'Integrated graphics',
                'location' => 'Unlisted location',
                'status' => 'retired',
            ])
            ->assertRedirect(route('admin.computers'))
            ->assertSessionHasErrors(['manufacturer', 'location', 'status']);

        $this->assertDatabaseCount('computers', 0);
    }

    public function test_computer_registration_rejects_duplicate_ids_and_assignment_without_a_user(): void
    {
        $admin = User::factory()->create([
            'employee_number' => 'ADMIN203',
            'role' => 'admin',
        ]);
        Computer::factory()->create([
            'asset_id' => 'IT-1000',
            'serial_number' => 'SERIAL-1000',
        ]);

        $this->actingAs($admin)
            ->from(route('admin.computers'))
            ->post(route('admin.computers.store'), [
                'device_type' => 'Laptop',
                'asset_id' => 'IT-1000',
                'serial_number' => 'SERIAL-1000',
                'manufacturer' => 'HP',
                'model' => 'EliteBook',
                'processor' => 'Intel Core i5',
                'memory' => '16 GB',
                'storage_type' => 'NVMe SSD',
                'storage_capacity' => '512 GB',
                'operating_system' => 'Windows 11 Pro',
                'screen_size' => '14 in',
                'graphics' => 'Integrated graphics',
                'location' => 'Head office',
                'status' => 'assigned',
                'assigned_at' => '2026-12-10',
            ])
            ->assertRedirect(route('admin.computers'))
            ->assertSessionHasErrors(['asset_id', 'serial_number', 'user_id']);

        $this->assertDatabaseCount('computers', 1);
    }

    public function test_employee_cannot_register_a_computer(): void
    {
        $employee = User::factory()->create([
            'employee_number' => 'EMP202',
            'role' => 'employee',
        ]);

        $this->actingAs($employee)
            ->post(route('admin.computers.store'), [])
            ->assertForbidden();

        $this->assertDatabaseCount('computers', 0);
    }

    public function test_registered_computers_are_shown_in_inventory(): void
    {
        $admin = User::factory()->create([
            'employee_number' => 'ADMIN204',
            'role' => 'admin',
        ]);
        Computer::factory()->create([
            'asset_id' => 'IT-2001',
            'serial_number' => 'SERIAL-2001',
            'manufacturer' => 'Dell',
            'model' => 'Latitude 5440',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.computers'))
            ->assertOk()
            ->assertSee('Dell Latitude 5440')
            ->assertSee('IT-2001')
            ->assertSee('SERIAL-2001')
            ->assertSee('computer-device-icon', false)
            ->assertSee('IT assets inventory')
            ->assertSee('<th scope="col">IT Asset / Asset ID</th>', false);
    }

    public function test_computer_table_has_view_and_delete_actions_instead_of_warranty_column(): void
    {
        $admin = User::factory()->create([
            'employee_number' => 'ADMIN206',
            'role' => 'admin',
        ]);
        Computer::factory()->create([
            'asset_id' => 'IT-2002',
            'serial_number' => 'SERIAL-2002',
            'manufacturer' => 'HP',
            'model' => 'EliteBook 840',
            'warranty_expires' => '2029-11-24',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.computers'))
            ->assertOk()
            ->assertSee('Actions')
            ->assertSee('View HP EliteBook 840 details')
            ->assertSee('Archive HP EliteBook 840')
            ->assertSee('Computer details')
            ->assertSee('id="delete-confirmation-modal"', false)
            ->assertSee('data-computer-detail="warranty"', false)
            ->assertDontSee('<th scope="col">Warranty expires</th>', false);
    }

    public function test_admin_can_archive_a_computer(): void
    {
        $admin = User::factory()->create([
            'employee_number' => 'ADMIN207',
            'role' => 'admin',
        ]);
        $computer = Computer::factory()->create([
            'asset_id' => 'IT-2003',
            'serial_number' => 'SERIAL-2003',
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.computers.archive', $computer))
            ->assertRedirect(route('admin.computers'))
            ->assertSessionHas('status', 'Computer archived successfully.');

        $this->assertModelExists($computer);
        $this->assertTrue($computer->fresh()->trashed());
    }

    public function test_employee_cannot_archive_a_computer(): void
    {
        $employee = User::factory()->create([
            'employee_number' => 'EMP203',
            'role' => 'employee',
        ]);
        $computer = Computer::factory()->create([
            'asset_id' => 'IT-2004',
            'serial_number' => 'SERIAL-2004',
        ]);

        $this->actingAs($employee)
            ->delete(route('admin.computers.archive', $computer))
            ->assertForbidden();

        $this->assertModelExists($computer);
    }
}
