<?php

namespace Tests\Unit;

use App\Models\Category;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\User;
use App\Services\PosTransactionService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use RuntimeException;
use Tests\TestCase;

class StockValidationTest extends TestCase
{
    use RefreshDatabase;

    public function test_stok_tidak_cukup_ditolak_dan_stok_tetap(): void
    {
        $kasir = $this->user('kasir-stock-under-unit', 'kasir');
        $produk = $this->product('Menu Stok Under Unit', 7000, 1);

        try {
            app(PosTransactionService::class)->processPayment($kasir->id, [
                ['id' => $produk->id, 'quantity' => 2, 'price' => 7000],
            ], 'QRIS', 14000);

            $this->fail('Transaksi stok tidak cukup seharusnya ditolak.');
        } catch (RuntimeException $exception) {
            $this->assertSame('Stok Menu Stok Under Unit tidak mencukupi.', $exception->getMessage());
        }

        $this->assertSame(1, $produk->fresh()->stock);
        $this->assertSame(0, Transaction::count());
    }

    public function test_stok_berkurang_setelah_transaksi_valid(): void
    {
        $kasir = $this->user('kasir-stock-valid-unit', 'kasir');
        $produk = $this->product('Menu Stok Valid Unit', 5000, 10);

        app(PosTransactionService::class)->processPayment($kasir->id, [
            ['id' => $produk->id, 'quantity' => 3, 'price' => 5000],
        ], 'QRIS', 15000);

        $this->assertSame(7, $produk->fresh()->stock);
        $this->assertSame(1, TransactionDetail::count());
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
