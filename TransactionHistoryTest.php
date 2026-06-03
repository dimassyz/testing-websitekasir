<?php

namespace Tests\Unit;

use App\Models\Category;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class TransactionHistoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_transaction_detail_tetap_ada_saat_produk_dihapus(): void
    {
        $kasir = $this->user('kasir-history-unit', 'kasir');
        $produk = $this->product('Menu History Unit', 5000, 10);
        $transaction = $this->transaction($kasir, 5000);
        TransactionDetail::create([
            'transaction_id' => $transaction->id,
            'product_id' => $produk->id,
            'quantity' => 1,
            'price_per_item' => 5000,
        ]);

        $produk->delete();

        $this->assertSame(1, TransactionDetail::count());
    }

    public function test_histori_transaksi_tetap_punya_detail_setelah_produk_dihapus(): void
    {
        $kasir = $this->user('kasir-history-detail-unit', 'kasir');
        $produk = $this->product('Menu History Detail Unit', 5000, 10);
        $transaction = $this->transaction($kasir, 5000);
        TransactionDetail::create([
            'transaction_id' => $transaction->id,
            'product_id' => $produk->id,
            'quantity' => 1,
            'price_per_item' => 5000,
        ]);

        $produk->delete();

        $this->assertTrue($transaction->details()->exists());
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

    private function transaction(User $kasir, int $total): Transaction
    {
        return Transaction::create([
            'user_id' => $kasir->id,
            'total_amount' => $total,
            'payment_type' => 'QRIS',
            'transaction_time' => now(),
        ]);
    }
}
