<?php

namespace Tests\Feature;

use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class StaffTransactionRelationFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_tidak_boleh_mengubah_role_akun_sendiri(): void
    {
        $admin = $this->user('admin-self-flow', 'admin');

        $this->actingAs($admin)->put(route('admin.staf.update', $admin), [
            'full_name' => 'ADMIN SELF FLOW',
            'username' => 'admin-self-flow',
            'email' => 'admin-self-flow@example.com',
            'role' => 'kasir',
        ]);

        $this->assertSame('admin', $admin->fresh()->role);
    }

    public function test_kasir_dengan_transaksi_tidak_boleh_dihapus_dan_harus_redirect_dengan_error(): void
    {
        $admin = $this->user('admin-delete-flow', 'admin');
        $kasir = $this->user('kasir-delete-flow', 'kasir');
        Transaction::create([
            'user_id' => $kasir->id,
            'total_amount' => 5000,
            'payment_type' => 'QRIS',
            'transaction_time' => now(),
        ]);

        $response = $this->actingAs($admin)->delete(route('admin.staf.destroy', $kasir));

        $response->assertRedirect(route('admin.staf.index'));
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('users', ['id' => $kasir->id]);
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
