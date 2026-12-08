<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class TokoController extends Controller
{
    private $barang = [
        'BRG001' => ['nama' => 'Keyboard Mechanical',          'harga' => 350000,  'stok' => 10],
        'BRG002' => ['nama' => 'Mouse Wireless',               'harga' => 150000,  'stok' => 5],
        'BRG003' => ['nama' => 'Monitor 24 Inci (Stok Habis)', 'harga' => 1800000, 'stok' => 0],
    ];

    public function index()
    {
        return view('toko_index', ['barang' => $this->barang]);
    }

    public function beli(Request $request, $kode)
    {
        // 1) abort(404) untuk kode barang yang tidak terdaftar
        if (!isset($this->barang[$kode])) {
            Log::warning("Akses kode barang tidak terdaftar: {$kode}");
            abort(404, "Barang dengan kode {$kode} tidak ditemukan di katalog.");
        }

        $item   = $this->barang[$kode];
        $jumlah = $request->query('jumlah', 1);

        // 2) Debugging: buka dengan ?debug=1
        if ($request->query('debug') == '1') {
            dd([
                'INFO_DEBUG' => 'Data sebelum transaksi dihitung',
                'kode'       => $kode,
                'jumlah'     => $jumlah,
                'item'       => $item,
            ]);
        }

        // 3) Error handling: try-catch + Log::error()
        try {
            if (!is_numeric($jumlah) || $jumlah <= 0) {
                throw new \Exception("Jumlah pembelian harus berupa angka lebih dari 0.");
            }
            $jumlah = (int) $jumlah;

            if ($item['stok'] <= 0) {
                throw new \Exception("Stok barang habis. Silakan pilih barang lain.");
            }
            if ($jumlah > $item['stok']) {
                throw new \Exception("Stok tidak mencukupi. Sisa stok hanya {$item['stok']} unit.");
            }

            $subtotal = $item['harga'] * $jumlah;
            // Diskon 10% untuk belanja >= Rp500.000
            // Logical error yang diperbaiki: dulu $subtotal + $diskon, seharusnya dikurangi
            $diskon = ($subtotal >= 500000) ? $subtotal * 0.10 : 0;
            $total  = $subtotal - $diskon;

            Log::info("Transaksi sukses {$kode}", ['jumlah' => $jumlah, 'total' => $total]);

            return view('toko_hasil', [
                'kode'        => $kode,
                'item'        => $item,
                'jumlah'      => $jumlah,
                'subtotal'    => number_format($subtotal, 0, ',', '.'),
                'diskon'      => number_format($diskon, 0, ',', '.'),
                'total'       => number_format($total, 0, ',', '.'),
                'pesan_error' => null,
            ]);
        } catch (\Throwable $e) {
            Log::error("Gagal transaksi {$kode}: " . $e->getMessage(), [
                'file'  => $e->getFile(),
                'baris' => $e->getLine(),
            ]);

            return view('toko_hasil', [
                'kode'        => $kode,
                'item'        => $item,
                'jumlah'      => 0,
                'subtotal'    => '0',
                'diskon'      => '0',
                'total'       => '0',
                'pesan_error' => $e->getMessage(),
            ]);
        }
    }
}