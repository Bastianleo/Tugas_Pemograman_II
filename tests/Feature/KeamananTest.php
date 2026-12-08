<?php

namespace Tests\Feature;

use App\Models\Anggota;
use App\Models\Komentar;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class KeamananTest extends TestCase
{
    use RefreshDatabase;

    public function test_payload_sqli_or_tidak_membocorkan_data(): void
    {
        $res = $this->get('/lab-keamanan?q=' . urlencode("' OR '1'='1"));

        $res->assertOk();
        $res->assertSee('Data tidak ditemukan');
        $res->assertDontSee('AGT-001');
    }

    public function test_payload_sqli_union_tidak_membocorkan_data(): void
    {
        $res = $this->get('/lab-keamanan?q=' . urlencode("' UNION SELECT 1,2,3 -- "));

        $res->assertOk();
        $res->assertSee('Data tidak ditemukan');
    }

    public function test_sort_tidak_valid_kembali_ke_whitelist(): void
    {
        $res = $this->get('/lab-keamanan?sort=' . urlencode('id;DROP TABLE anggotas'));

        $res->assertOk();
        $this->assertTrue(Schema::hasTable('anggotas'));
        $res->assertSee('AGT-001');
    }

    public function test_payload_xss_script_di_escape(): void
    {
        $payload = "<script>alert('XSS-UJI-1')</script>";

        $this->post('/lab-keamanan/komentar', [
            'pengirim' => 'Penguji',
            'isi_komentar' => $payload,
        ])->assertRedirect('/lab-keamanan');

        $html = $this->get('/lab-keamanan');
        $html->assertSee('&lt;script&gt;alert(&#039;XSS-UJI-1&#039;)&lt;/script&gt;', false);
        $html->assertDontSee($payload, false);
    }

    public function test_payload_xss_img_onerror_di_escape(): void
    {
        $payload = '<img src=x onerror=alert(1)>';

        $this->post('/lab-keamanan/komentar', [
            'pengirim' => 'Penguji',
            'isi_komentar' => $payload,
        ]);

        $html = $this->get('/lab-keamanan');
        $html->assertSee('&lt;img src=x onerror=alert(1)&gt;', false);
        $html->assertDontSee($payload, false);
    }

    public function test_validasi_server_menolak_input_kosong_dan_terlalu_panjang(): void
    {
        $this->post('/lab-keamanan/komentar', ['pengirim' => '', 'isi_komentar' => ''])
             ->assertSessionHasErrors(['pengirim', 'isi_komentar']);

        $this->post('/lab-keamanan/komentar', [
            'pengirim' => 'A',
            'isi_komentar' => str_repeat('x', 301),
        ])->assertSessionHasErrors('isi_komentar');
    }

    public function test_fillable_terdefinisi_dan_kolom_asing_tidak_tersimpan(): void
    {
        $this->assertSame(['pengirim', 'isi_komentar'], (new Komentar)->getFillable());
        $this->assertSame(['kode_anggota', 'nama', 'email', 'status'], (new Anggota)->getFillable());

        $k = new Komentar();
        $k->fill(['pengirim' => 'a', 'isi_komentar' => 'b', 'role' => 'admin']);
        $this->assertArrayNotHasKey('role', $k->getAttributes());
    }

    public function test_cookie_sesi_http_only_aktif(): void
    {
        $this->assertTrue(config('session.http_only'));
        $this->assertSame('lax', config('session.same_site'));
    }
}