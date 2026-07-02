<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    private function userWithRole(string $roleName): User
    {
        $role = Role::create(['name' => $roleName, 'label' => ucfirst($roleName)]);

        return User::factory()->create(['role_id' => $role->id]);
    }

    public function test_students_cannot_reach_staff_only_attendance_store(): void
    {
        $student = $this->userWithRole(Role::STUDENT);

        $this->actingAs($student)
            ->post('/attendance', [])
            ->assertForbidden();
    }

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }
}
