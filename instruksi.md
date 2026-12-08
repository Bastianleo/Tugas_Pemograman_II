cara nya latihan
http://127.0.0.1:8000/lab-keamanan

A. Uji di halaman /lab-keamanan

1. Uji SQL Injection (panel kiri, kolom pencarian)

Ketik	Hasil yang benar
AGT-001	Muncul 1 data (pencarian normal berfungsi)
' OR '1'='1	"Data tidak ditemukan"
' UNION SELECT 1,2,3 --	"Data tidak ditemukan"

Lalu ubah URL manual:

http://127.0.0.1:8000/lab-keamanan?sort=id;DROP

Hasil yang benar: tidak error, dan tabel tetap tampil urut berdasarkan kode anggota.

2. Uji XSS (panel kanan, form komentar)

Isi nama pengirim bebas, lalu kirim dua komentar ini satu per satu:

<script>alert('XSS')</script>
<img src=x onerror=alert(1)>

Hasil yang benar: tidak ada pop-up, dan kedua payload tampil sebagai teks biasa.

3. Cek Inspect Element

Klik kanan pada komentar, pilih Inspect. Kode HTML-nya harus berbentuk &lt;script&gt;..., bukan <script>.

4. Ambil screenshot untuk bukti: hasil payload SQLi, tampilan komentar, dan Inspect Element.

B. Jalankan tes otomatis (opsional, tapi bagus untuk bukti)

Buka terminal baru, server tetap jalan:

bash
php artisan test --filter=KeamananTest

Semua tes harus berstatus PASS. Pastikan file tests/Feature/KeamananTest.php sudah dibuat.

Kalau tes gagal di bagian database, cek phpunit.xml agar memakai database tes yang bisa dibuat ulang, misalnya SQLite in-memory.


cara tugas

php artisan audit:keamanan
