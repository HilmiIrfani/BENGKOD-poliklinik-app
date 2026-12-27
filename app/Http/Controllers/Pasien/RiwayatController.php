<?php

namespace App\Http\Controllers\Pasien;

use App\Http\Controllers\Controller;
use App\Models\DaftarPoli;
use Illuminate\Support\Facades\Auth;

class RiwayatController extends Controller
{
    public function index()
    {
        $riwayats = DaftarPoli::with(['jadwalPeriksa.dokter.poli', 'periksas'])
            ->where('id_pasien', Auth::id())
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();

        return view('pasien.riwayat.index', compact('riwayats'));
    }

    public function show($id)
    {
        $daftar = DaftarPoli::with([
            'jadwalPeriksa.dokter.poli',
            'periksas.detailPeriksas.obat',
        ])
            ->where('id_pasien', Auth::id())
            ->findOrFail($id);

        $periksa = $daftar->periksas->sortByDesc('tgl_periksa')->first();

        if (! $periksa) {
            return redirect()
                ->route('pasien.riwayat.index')
                ->with('error', 'Pendaftaran ini belum diperiksa oleh dokter.');
        }

        return view('pasien.riwayat.show', compact('daftar', 'periksa'));
    }
}
