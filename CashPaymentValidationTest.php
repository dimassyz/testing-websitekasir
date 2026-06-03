<?php

namespace Tests\Unit;

use App\Models\Category;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use App\Services\PosTransactionService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CashPaymentValidationTest extends TestCase
{
    use RefreshDatabase;

    public function test_cash_kurang_dari_total_asli_harus_ditolak(): void
    {
        $kasir = $this->user('kasir-cash-under-unit', 'kasir');
        $produk = $this->product('Menu Cash Unit', 15000, 3);

        app(PosTransactionService::class)->processPayment($kasir->id, [
            ['id' => $produk->id, 'quantity' => 1, 'price' => 15000],
        ], 'Cash', 1, 1000);

        $this->assertSame(0, Transaction::count());
    }

    public function test_cash_sama_dengan_total_asli_diterima_dengan_kembalian_nol(): void
    {
        $kasir = $this->user('kasir-cash-exact-unit', 'kasir');
        $produk = $this->product('Menu Cash Exact Unit', 15000, 3);

        $transaction = app(PosTransactionService::class)->processPayment($kasir->id, [
            ['id' => $produk->id, 'quantity' => 1, 'price' => 15000],
        ], 'Cash', 15000, 15000);

        $this->assertSame(0.0, (float) $transaction->change_amount);
        $this->assertSame(1, Transaction::count());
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

    private function product(string $name, int $price, int $stock): Product
    {
        $category = Category::firstOrCreate(['name' => 'Kategori Unit']);

        return Product::create([
            'category_id' => $category->id,
            'name' => $name,
            'price' => $price,
            'stock' => $stock,
            'image_url' => 'https://example.com/' . str($name)->slug() . '.jpg',
        ]);
    }
}
