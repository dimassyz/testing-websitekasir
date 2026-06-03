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

class PosTransactionFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_checkout_harus_mencatat_harga_database_ke_detail_transaksi(): void
    {
        $kasir = $this->user('kasir-pos-flow-price', 'kasir');
        $produk = $this->product('Menu Flow Harga', 10000, 5);

        $this->actingAs($kasir)->post(route('kasir.pos.bayar'), [
            'payment_type' => 'QRIS',
            'cart' => json_encode([['id' => $produk->id, 'quantity' => 2, 'price' => 1]]),
            'total' => 2,
        ]);

        $this->assertSame(10000.0, (float) TransactionDetail::first()->price_per_item);
    }

    public function test_checkout_harus_mencatat_total_server_ke_transaksi(): void
    {
        $kasir = $this->user('kasir-pos-flow-total', 'kasir');
        $produk = $this->product('Menu Flow Total', 8000, 4);

        $this->actingAs($kasir)->post(route('kasir.pos.bayar'), [
            'payment_type' => 'QRIS',
            'cart' => json_encode([['id' => $produk->id, 'quantity' => 2, 'price' => 8000]]),
            'total' => 1,
        ]);

        $this->assertSame(16000.0, (float) Transaction::first()->total_amount);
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
}
