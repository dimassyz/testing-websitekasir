<?php

namespace Tests\Unit;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class StaffAccountRuleTest extends TestCase
{
    use RefreshDatabase;

    public function test_tambah_staf_dengan_data_valid_berhasil(): void
    {
        $admin = $this->user('admin-staff-create-unit', 'admin');

        $this->actingAs($admin)->post(route('admin.staf.store'), [
            'full_name' => 'KASIR BARU UNIT',
            'username' => 'kasir-baru-unit',
            'email' => 'kasir-baru-unit@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'kasir',
        ]);

        $this->assertDatabaseHas('users', [
            'username' => 'kasir-baru-unit',
            'role' => 'kasir',
        ]);
    }

    public function test_edit_staf_dengan_data_valid_berhasil(): void
    {
        $admin = $this->user('admin-staff-edit-unit', 'admin');
        $kasir = $this->user('kasir-staff-edit-unit', 'kasir');

        $this->actingAs($admin)->put(route('admin.staf.update', $kasir), [
            'full_name' => 'KASIR EDIT UNIT',
            'username' => 'kasir-staff-edit-unit-new',
            'email' => 'kasir-staff-edit-unit-new@example.com',
            'role' => 'kasir',
        ]);

        $this->assertSame('kasir-staff-edit-unit-new', $kasir->fresh()->username);
    }

    private function user(string $username, string $role): User
    {
        return User::create([
            'full_name' => strtoupper($username),
            'username' => $username,
            'email' => $username . '@example.com',
            'password' => Hash::make('password123'),
            'role' => $role,
        ]);
    }
}
