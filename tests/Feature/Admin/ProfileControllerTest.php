<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProfileControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_and_update_their_profile_and_picture(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create([
            'name' => 'Nia Admin',
            'email' => 'admin@example.test',
            'employee_number' => 'ADMIN001',
            'password' => 'old-password',
            'role' => 'admin',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.profile'))
            ->assertOk()
            ->assertSee('My Profile')
            ->assertSee('Profile Information')
            ->assertSee('href="'.route('admin.profile').'"', false)
            ->assertSee('action="'.route('admin.profile.update').'"', false);

        $this->patch(route('admin.profile.update'), [
            'name' => 'Nia Administrator',
            'email' => 'nia.admin@example.test',
            'employee_number' => 'FORGED-ID',
            'role' => 'employee',
            'department' => 'Information Technology',
            'position' => 'System Administrator',
            'profile_picture' => UploadedFile::fake()->image('admin.png', 100, 100),
        ])->assertRedirect(route('admin.profile'));

        $picturePath = $admin->fresh()->profile_picture_path;

        $this->assertDatabaseHas('users', [
            'id' => $admin->id,
            'name' => 'Nia Administrator',
            'email' => 'nia.admin@example.test',
            'employee_number' => 'ADMIN001',
            'role' => 'admin',
            'department' => 'Information Technology',
            'position' => 'System Administrator',
            'profile_picture_path' => $picturePath,
        ]);
        Storage::disk('public')->assertExists($picturePath);
    }

    public function test_employee_cannot_access_admin_profile_routes(): void
    {
        $employee = User::factory()->create(['role' => 'employee']);

        $this->actingAs($employee)
            ->get(route('admin.profile'))
            ->assertForbidden();
        $this->patch(route('admin.profile.update'), [])
            ->assertForbidden();
    }
}
