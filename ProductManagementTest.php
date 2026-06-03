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

class ProductManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_produk_yang_sudah_terjual_tidak_boleh_dihapus(): void
    {
        $produk = $this->product('Menu Sold Unit', 5000, 10);
        $transaction = $this->transaction($this->user('kasir-sold-unit', 'kasir'), 5000);
        TransactionDetail::create([
            'transaction_id' => $transaction->id,
            'product_id' => $produk->id,
            'quantity' => 1,
            'price_per_item' => 5000,
        ]);

        $produk->delete();

        $this->assertDatabaseHas('products', ['id' => $produk->id]);
    }

    public function test_hapus_kategori_tidak_boleh_menghapus_produk(): void
    {
        $category = Category::create(['name' => 'Kategori Cascade Unit']);
        Product::create([
            'category_id' => $category->id,
            'name' => 'Produk Cascade Unit',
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
