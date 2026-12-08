<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class AuditKeamanan extends Command
{
    protected $signature = 'audit:keamanan';
    protected $description = 'Audit XSS, SQL Injection, CSRF, Mass Assignment, dan konfigurasi sesi';

    private array $temuan = [];

    public function handle(): int
    {
        $this->auditBlade();
        $this->auditKueri();
        $this->auditModel();
        $this->auditKonfigurasi();

        $this->newLine();
        if (empty($this->temuan)) {
            $this->info('Tidak ada temuan. Tetap lakukan uji payload manual.');
            return self::SUCCESS;
        }

        $this->error(count($this->temuan) . ' temuan perlu diperiksa/diperbaiki:');
        $this->table(['Kategori', 'Lokasi', 'Keterangan'], $this->temuan);
        return self::FAILURE;
    }

    private function tambah(string $kat, string $lokasi, string $ket): void
    {
        $this->temuan[] = [$kat, str_replace(base_path() . DIRECTORY_SEPARATOR, '', $lokasi), $ket];
    }

    private function files(string $dir, string $ext): array
    {
        return File::isDirectory($dir)
            ? array_filter(File::allFiles($dir), fn ($f) => str_ends_with($f->getFilename(), $ext))
            : [];
    }

    private function auditBlade(): void
    {
        foreach ($this->files(resource_path('views'), '.blade.php') as $f) {
            $isi = File::get($f->getPathname());

            foreach (explode("\n", $isi) as $i => $baris) {
                $lok = $f->getPathname() . ':' . ($i + 1);

                if (preg_match('/\{!!.*?!!\}/', $baris)) {
                    $this->tambah('XSS', $lok, 'Memakai {!! !!}. Ganti {{ }} atau bersihkan via HTML Purifier.');
                }
                if (preg_match('/href\s*=\s*"\s*\{\{/', $baris)) {
                    $this->tambah('XSS (href)', $lok, 'href dinamis: validasi input dengan "url:http,https".');
                }
            }

            preg_match_all('/<form\b[^>]*>/i', $isi, $forms, PREG_OFFSET_CAPTURE);
            foreach ($forms[0] as [$tag, $pos]) {
                if (preg_match('/method\s*=\s*["\']?(post|put|patch|delete)/i', $tag)) {
                    $akhir = strpos($isi, '</form>', $pos);
                    $blok = substr($isi, $pos, ($akhir === false ? strlen($isi) : $akhir) - $pos);
                    if (!preg_match('/@csrf|csrf_field\(\)|name="_token"/', $blok)) {
                        $baris = substr_count(substr($isi, 0, $pos), "\n") + 1;
                        $this->tambah('CSRF', $f->getPathname() . ':' . $baris, 'Form non-GET tanpa @csrf.');
                    }
                }
            }
        }
    }

    private function auditKueri(): void
    {
        $raw = '/(DB::(select|statement|insert|update|delete|raw)|whereRaw|orderByRaw|selectRaw|havingRaw|groupByRaw)\s*\(/';

        foreach ($this->files(app_path(), '.php') as $f) {
            if ($f->getFilename() === 'AuditKeamanan.php') {
                continue;
            }

            foreach (explode("\n", File::get($f->getPathname())) as $i => $baris) {
                $lok = $f->getPathname() . ':' . ($i + 1);

                if (str_contains($baris, 'DB::unprepared')) {
                    $this->tambah('SQLi', $lok, 'DB::unprepared() memungkinkan stacked queries.');
                    continue;
                }

                if (preg_match($raw, $baris) && preg_match('/\$\w+/', $baris)) {
                    $adaBinding = preg_match('/\?|:\w+/', $baris) && str_contains($baris, '[');
                    if (!$adaBinding) {
                        $this->tambah('SQLi', $lok, 'Query raw memuat variabel tanpa binding (? atau :nama).');
                    }
                }

                if (preg_match('/orderBy\(\s*\$request->/', $baris)) {
                    $this->tambah('SQLi', $lok, 'orderBy() langsung dari input: wajib whitelist in_array().');
                }
            }
        }
    }

    private function auditModel(): void
    {
        foreach ($this->files(app_path('Models'), '.php') as $f) {
            $isi = File::get($f->getPathname());
            if (!preg_match('/extends\s+(Model|Authenticatable)/', $isi)) {
                continue;
            }

            if (preg_match('/\$guarded\s*=\s*\[\s*\]/', $isi)) {
                $this->tambah('Mass Assignment', $f->getPathname(), '$guarded = [] membuka semua kolom.');
            } elseif (!preg_match('/\$fillable|\$guarded/', $isi)) {
                $this->tambah('Mass Assignment', $f->getPathname(), 'Tidak ada $fillable.');
            }
        }
    }

    private function auditKonfigurasi(): void
    {
        if (config('session.http_only') !== true) {
            $this->tambah('Sesi', 'config/session.php', "'http_only' harus true.");
        }
        if (!in_array(config('session.same_site'), ['lax', 'strict'], true)) {
            $this->tambah('Sesi', 'config/session.php', "'same_site' sebaiknya 'lax' atau 'strict'.");
        }
        if (app()->environment('production') && config('app.debug')) {
            $this->tambah('Debug', '.env', 'APP_DEBUG=true di production.');
        }
    }
}