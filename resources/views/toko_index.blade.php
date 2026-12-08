<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Katalog TokoKu</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #eef7f1; padding: 30px; }
        .container { max-width: 850px; margin: auto; background: white; padding: 25px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
        h2 { color: #0e6655; margin-top: 0; border-bottom: 2px solid #16a085; padding-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { padding: 12px; border-bottom: 1px solid #ddd; text-align: left; }
        th { background: #16a085; color: white; }
        .btn { padding: 6px 12px; background: #27ae60; color: white; text-decoration: none; border-radius: 4px; font-size: 13px; margin-right: 5px; }
        .btn-debug { background: #8e44ad; }
        .btn-uji { background: #e67e22; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Katalog TokoKu - Simulasi Transaksi</h2>

        <table>
            <thead>
                <tr><th>Kode</th><th>Nama Barang</th><th>Harga</th><th>Stok</th><th>Aksi Uji Coba</th></tr>
            </thead>
            <tbody>
                @foreach ($barang as $kode => $item)
                <tr>
                    <td><b>{{ $kode }}</b></td>
                    <td>{{ $item['nama'] }}</td>
                    <td>Rp{{ number_format($item['harga'], 0, ',', '.') }}</td>
                    <td>{{ $item['stok'] }}</td>
                    <td>
                        <a href="{{ url('/toko/beli/' . $kode . '?jumlah=2') }}" class="btn">Beli 2</a>
                        <a href="{{ url('/toko/beli/' . $kode . '?jumlah=-5') }}" class="btn btn-uji">Uji Jumlah -5</a>
                        <a href="{{ url('/toko/beli/' . $kode . '?jumlah=2&debug=1') }}" class="btn btn-debug">Debug dd()</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <p style="margin-top: 20px; font-size: 14px;">
            <b>Uji Error 404:</b>
            <a href="{{ url('/toko/beli/XXX999') }}">Klik untuk menguji kode barang palsu (XXX999)</a>
        </p>
    </div>
</body>
</html>