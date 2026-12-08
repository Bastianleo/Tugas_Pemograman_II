<?php

namespace Tests\Feature;

use Tests\TestCase;

class ProyekMandiriTest extends TestCase
{
    // 1. Positive Test
    public function test_halaman_utama_toko_dapat_diakses(): void
    {
        $response = $this->get('/toko');

        $response->assertStatus(200);
        $response->assertSee('Katalog TokoKu');
        $response->assertSee('Keyboard Mechanical');
    }

    public function test_transaksi_normal_diskon_dihitung_benar(): void
    {
        // 350.000 x 2 = 700.000 | diskon 10% = 70.000 | total = 630.000
        $response = $this->get('/toko/beli/BRG001?jumlah=2');

        $response->assertStatus(200);
        $response->assertSee('630.000');
        $response->assertDontSee('Peringatan Sistem');
    }

    // 2. Exception Test
    public function test_stok_habis_ditangani_try_catch(): void
    {
        $response = $this->get('/toko/beli/BRG003?jumlah=1');

        $response->assertStatus(200);
        $response->assertSee('Stok barang habis');
    }

    public function test_jumlah_negatif_ditangani_try_catch(): void
    {
        $response = $this->get('/toko/beli/BRG001?jumlah=-5');

        $response->assertStatus(200);
        $response->assertSee('harus berupa angka lebih dari 0');
    }

    // 3. Negative Test (404)
    public function test_kode_barang_tidak_terdaftar_menampilkan_404(): void
    {
        $response = $this->get('/toko/beli/XXX999');

        $response->assertStatus(404);
    }
}