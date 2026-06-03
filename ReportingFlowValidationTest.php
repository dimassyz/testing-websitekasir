<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ReportingFlowValidationTest extends TestCase
{
    use RefreshDatabase;

    public function test_laporan_admin_menolak_tanggal_awal_lebih_besar_dari_tanggal_akhir(): void
    {
        $admin = $this->user('admin-reporting-flow', 'admin');

        $response = $this->actingAs($admin)->get(route('admin.laporan.index', [
            'start_date' => '2026-05-31',
            'end_date' => '2026-05-01',
        ]));

        $response->assertSessionHasErrors(['start_date']);
    }

    public function test_export_laporan_menolak_format_tanggal_invalid(): void
    {
        $admin = $this->user('admin-export-flow', 'admin');

        $response = $this->actingAs($admin)->get(route('admin.laporan.export', [
            'start_date' => 'bukan-tanggal',
            'end_date' => '2026-05-01',
        ]));

        $response->assertSessionHasErrors(['start_date']);
    }

    public function test_riwayat_kasir_menolak_tanggal_awal_lebih_besar_dari_tanggal_akhir(): void
    {
        $kasir = $this->user('kasir-reporting-flow', 'kasir');

        $response = $this->actingAs($kasir)->get(route('kasir.pos.history', [
            'start_date' => '2026-05-31',
            'end_date' => '2026-05-01',
        ]));

        $response->assertSessionHasErrors(['start_date']);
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
