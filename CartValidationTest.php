<?php

namespace Tests\Unit;

use App\Services\PosTransactionService;
use InvalidArgumentException;
use Tests\TestCase;

class CartValidationTest extends TestCase
{
    public function test_quantity_nol_ditolak(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Jumlah item minimal 1.');

        app(PosTransactionService::class)->validateCart([
            ['id' => 1, 'quantity' => 0, 'price' => 5000],
        ]);
    }

    public function test_quantity_desimal_ditolak(): void
    {
        $this->expectException(InvalidArgumentException::class);

        app(PosTransactionService::class)->validateCart([
            ['id' => 1, 'quantity' => 1.9, 'price' => 5000],
        ]);
    }

    public function test_product_id_desimal_ditolak(): void
    {
        $this->expectException(InvalidArgumentException::class);

        app(PosTransactionService::class)->validateCart([
            ['id' => 1.9, 'quantity' => 1, 'price' => 5000],
        ]);
    }
}
