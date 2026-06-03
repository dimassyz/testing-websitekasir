<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class InventoryTransactionFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_checkout_stok_tidak_cukup_tidak_membuat_transaksi(): void
    {
        $kasir = $this->user('kasir-inventory-under', 'kasir');
        $produk = $this->product('Menu Inventory Under', 7000, 1);

        $this->actingAs($kasir)->post(route('kasir.pos.bayar'), [
            'payment_type' => 'QRIS',
            'cart' => json_encode([['id' => $produk->id, 'quantity' => 2, 'price' => 7000]]),
            'total' => 14000,
        ]);

        $this->assertSame(0, Transaction::count());
        $this->assertSame(1, $produk->fresh()->stock);
    }

    public function test_checkout_stok_cukup_membuat_transaksi_dan_mengurangi_stok(): void
    {
        $kasir = $this->user('kasir-inventory-valid', 'kasir');
        $produk = $this->product('Menu Inventory Valid', 5000, 10);

        $this->actingAs($kasir)->post(route('kasir.pos.bayar'), [
            'payment_type' => 'QRIS',
            'cart' => json_encode([['id' => $produk->id, 'quantity' => 3, 'price' => 5000]]),
            'total' => 15000,
        ]);

        $this->assertSame(1, Transaction::count());
        $this->assertSame(7, $produk->fresh()->stock);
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
