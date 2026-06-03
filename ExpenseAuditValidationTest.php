<?php

namespace Tests\Unit;

use App\Models\Expense;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ExpenseAuditValidationTest extends TestCase
{
    use RefreshDatabase;

    public function test_update_pengeluaran_tidak_boleh_mengubah_user_id_pencatat(): void
    {
        $adminA = $this->user('admin-expense-unit-a', 'admin');
        $adminB = $this->user('admin-expense-unit-b', 'admin');
        $expense = Expense::create([
            'user_id' => $adminA->id,
            'description' => 'Biaya awal',
            'amount' => 1000,
            'expense_date' => '2026-05-01',
        ]);

        $this->actingAs($adminA)->put(route('admin.pengeluaran.update', $expense), [
            'description' => 'Biaya update',
            'amount' => 2000,
            'expense_date' => '2026-05-02',
            'user_id' => $adminB->id,
        ]);

        $this->assertSame($adminA->id, $expense->fresh()->user_id);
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
