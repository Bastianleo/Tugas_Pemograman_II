<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Anggota;
use App\Models\Komentar;

class KeamananController extends Controller
{
    public function index(Request $request)
    {
        // Isi 3 data awal jika tabel masih kosong
        if (Anggota::count() === 0) {
            $dataAwal = [
                ['kode_anggota' => 'AGT-001', 'nama' => 'Bastian', 'email' => 'Bastian@kampus.ac.id', 'status' => 'Aktif'],
                ['kode_anggota' => 'AGT-002', 'nama' => 'Nopal',   'email' => 'nopal@kampus.ac.id',  'status' => 'Aktif'],
                ['kode_anggota' => 'AGT-003', 'nama' => 'fatur',  'email' => 'fatur@kampus.ac.id',  'status' => 'Aktif'],
            ];
            foreach ($dataAwal as $row) {
                Anggota::firstOrCreate(['kode_anggota' => $row['kode_anggota']], $row);
            }
        }

        // 1. Whitelist kolom pengurutan
        $kolomDiizinkan = ['kode_anggota', 'nama'];
        $sortInput = $request->query('sort', 'kode_anggota');
        $sort = in_array($sortInput, $kolomDiizinkan, true) ? $sortInput : 'kode_anggota';

        // 2. Pencarian aman (Eloquent = PDO Parameter Binding)
        $keyword = $request->query('q');
        $query = Anggota::query();

        if (!empty($keyword)) {
            $query->where(function ($subQuery) use ($keyword) {
                $subQuery->where('kode_anggota', 'like', '%' . $keyword . '%')
                         ->orWhere('nama', 'like', '%' . $keyword . '%');
            });
        }

        $anggota  = $query->orderBy($sort, 'asc')->get();
        $komentar = Komentar::latest()->get();

        return view('keamanan_lab', [
            'anggota'  => $anggota,
            'komentar' => $komentar,
            'keyword'  => $keyword,
            'sort'     => $sort,
        ]);
    }

    public function simpanKomentar(Request $request)
    {
        $validated = $request->validate([
            'pengirim'     => 'required|string|max:60',
            'isi_komentar' => 'required|string|max:300',
        ]);

        Komentar::create($validated);

        return redirect('/lab-keamanan')
            ->with('sukses', 'Komentar berhasil disimpan dan ditampilkan aman dengan Blade Escaping!');
    }
}