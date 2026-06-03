<?php

namespace Tests\Unit;

use App\Services\PosTransactionService;
use InvalidArgumentException;
use Tests\TestCase;

class PosCartPaymentValidationTest extends TestCase
{
    protected PosTransactionService $service;

    protected function setUp(): void
    {
        parent::setUp();

        $this->service = app(PosTransactionService::class);
    }

    public function test_pos_01_validasi_keranjang_menerima_data_valid(): void
    {
        $keranjang = [
            ['id' => 1, 'quantity' => 2, 'price' => 5000],
        ];

        $this->assertTrue($this->service->validateCart($keranjang));
    }

    public function test_pos_02_validasi_keranjang_menolak_keranjang_kosong(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Keranjang kosong.');

        $this->service->validateCart([]);
    }

    public function test_pos_03_validasi_keranjang_menolak_field_item_tidak_lengkap(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Data keranjang tidak valid.');

        $this->service->validateCart([
            ['id' => 1, 'quantity' => 2],
        ]);
    }

    public function test_pos_04_validasi_keranjang_menolak_boundary_jumlah_nol(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Jumlah item minimal 1.');

        $this->service->validateCart([
            ['id' => 1, 'quantity' => 0, 'price' => 5000],
        ]);
    }

    public function test_pay_01_validasi_pembayaran_cash_menghitung_kembalian(): void
    {
        $kembalian = $this->service->calculateChangeAmount('Cash', 15000, 20000);

        $this->assertEquals(5000, $kembalian);
    }

    public function test_pay_02_validasi_pembayaran_cash_menolak_nominal_kosong(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Masukkan jumlah uang cash yang diberikan customer.');

        $this->service->calculateChangeAmount('Cash', 15000, null);
    }

    public function test_pay_03_validasi_pembayaran_cash_menolak_nominal_kurang(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Jumlah uang cash tidak mencukupi untuk pembayaran.');

        $this->service->calculateChangeAmount('Cash', 15000, 10000);
    }

    public function test_pay_04_validasi_pembayaran_qris_mengembalikan_kembalian_nol(): void
    {
        $kembalian = $this->service->calculateChangeAmount('QRIS', 15000, null);

        $this->assertEquals(0, $kembalian);
    }
}
