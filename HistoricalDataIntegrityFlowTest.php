<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class HistoricalDataIntegrityFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_produk_dihapus_tidak_boleh_menghapus_detail_transaksi(): void
    {
        $kasir = $this->user('kasir-history-flow', 'kasir');
        $produk = $this->product('Menu History Flow', 5000, 10);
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

    public function test_kategori_dihapus_tidak_boleh_menghapus_produk(): void
    {
        $category = Category::create(['name' => 'Kategori History Flow']);
        Product::create([
            'category_id' => $category->id,
            'name' => 'Produk History Flow',
            'price' => 1000,
            'stock' => 5,
        ]);

        $category->delete();

        $this->assertSame(1, Product::count());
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
        $category = Category::firstOrCreate(['name' => 'Kategori Feature']);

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
