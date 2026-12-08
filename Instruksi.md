ubah 404.blade.php jika sudah di latihan sebelum nya 

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>404 - Barang Tidak Ditemukan | TokoKu</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #eef7f1; text-align: center; padding-top: 80px; color: #333; }
        .card { max-width: 500px; margin: auto; background: white; padding: 35px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.08); border-top: 5px solid #16a085; }
        h1 { font-size: 64px; margin: 0; color: #16a085; }
        .pesan { background: #e8f8f5; color: #0e6655; padding: 10px; border-radius: 6px; font-weight: bold; margin: 15px 0; }
        .btn { display: inline-block; margin-top: 15px; padding: 10px 20px; background: #16a085; color: white; text-decoration: none; border-radius: 6px; }
    </style>
</head>
<body>
    <div class="card">
        <h1>404</h1>
        <h3>Waduh, Barang yang Kamu Cari Tidak Ada di Rak TokoKu</h3>

        @if ($exception->getMessage())
            <div class="pesan">Detail: {{ $exception->getMessage() }}</div>
        @else
            <p>Alamat yang kamu tuju tidak tersedia.</p>
        @endif

        <a href="{{ url('/toko') }}" class="btn">&laquo; Kembali ke Katalog Barang</a>
    </div>
</body>
</html>


Akses Latihan (IP Mahasiswa)

Buka http://127.0.0.1:8000/uji-nilai. Dari halaman itu:

Yang diuji	Cara
Hitung normal	Klik "Hitung IP" pada Rizky Pratama, hasilnya IP 3.80 dan kuota 24 SKS
Try-catch	Klik "Hitung IP" pada Budi Hartono, muncul kotak peringatan merah
Debugging	Klik "Debug dd()", muncul kotak dump variabel
404 kustom	Klik tautan "Uji Error 404" di bawah tabel

URL langsungnya:

http://127.0.0.1:8000/uji-nilai/hitung/2410114001
http://127.0.0.1:8000/uji-nilai/hitung/2410114001?debug=1
http://127.0.0.1:8000/uji-nilai/hitung/99999999

Akses Tugas (TokoKu)

Buka http://127.0.0.1:8000/toko. Dari halaman itu:

Yang diuji	Cara
Transaksi normal	Klik "Beli 2" pada Keyboard, total Rp630.000 setelah diskon
Stok habis	Klik "Beli 2" pada Monitor, muncul pesan dari try-catch
Input negatif	Klik "Uji Jumlah -5", muncul pesan jumlah harus lebih dari 0
Debugging	Klik "Debug dd()"
404 kustom	Klik tautan "Uji Error 404" di bawah tabel

URL langsungnya:

http://127.0.0.1:8000/toko/beli/BRG001?jumlah=2
http://127.0.0.1:8000/toko/beli/BRG003?jumlah=1
http://127.0.0.1:8000/toko/beli/XXX999
4. Menjalankan Automated Test

Buka Terminal baru, karena php artisan serve harus tetap jalan di terminal sebelumnya, lalu ketik:

php artisan test --filter NilaiAkademikTest     # latihan
php artisan test --filter ProyekMandiriTest     # tugas
php artisan test                                # semuanya