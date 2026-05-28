<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'mode' => 'nullable|in:monthly,range,daily',
            'bulan' => 'nullable|numeric|min:1|max:12',
            'tahun' => 'nullable|numeric|min:2020|max:'.(date('Y')+1),
            'tanggal' => 'nullable|date',
            'tanggal_mulai' => 'nullable|date',
            'tanggal_akhir' => 'nullable|date|after_or_equal:tanggal_mulai',
            'search' => 'nullable|string|max:255',
        ]);

        $mode = $request->get('mode', 'monthly');
        $bulan = $request->get('bulan');
        $tahun = $request->get('tahun');
        $tanggal = $request->get('tanggal');
        $tanggal_mulai = $request->get('tanggal_mulai');
        $tanggal_akhir = $request->get('tanggal_akhir');
        $search = $request->get('search');

        // Query dasar
        $absensiQuery = Absensi::with('user')->orderBy('tanggal', 'asc');

        // Filter Karyawan (Nama) - Berlaku untuk semua mode
        if ($search) {
            $absensiQuery->whereHas('user', function($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%');
            });
        }

        $filterAktif = false;

        // Logika Filter Eksklusif berdasarkan Mode
        if ($mode === 'daily' && $tanggal) {
            $absensiQuery->whereDate('tanggal', $tanggal);
            $filterAktif = true;
        } elseif ($mode === 'range' && $tanggal_mulai && $tanggal_akhir) {
            $absensiQuery->whereBetween('tanggal', [$tanggal_mulai, $tanggal_akhir]);
            $filterAktif = true;
        } elseif ($mode === 'monthly' && $bulan && $tahun) {
            $absensiQuery->whereMonth('tanggal', $bulan)->whereYear('tanggal', $tahun);
            $filterAktif = true;
        }

        // Jika tidak ada filter yang aktif dan bukan pencarian nama, hasilkan koleksi kosong
        if (!$filterAktif && !$search) {
            $absensi = collect();
        } else {
            $absensi = $absensiQuery->get()->groupBy('id_karyawan');
        }

        return view('admin.laporan.index', compact(
            'absensi', 'bulan', 'tahun', 'tanggal', 
            'tanggal_mulai', 'tanggal_akhir', 'search', 'mode'
        ));
    }

    public function cetak(Request $request)
    {
        $request->validate([
            'mode' => 'nullable|in:monthly,range,daily',
            'bulan' => 'nullable|numeric|min:1|max:12',
            'tahun' => 'nullable|numeric|min:2020|max:'.(date('Y')+1),
            'tanggal' => 'nullable|date',
            'tanggal_mulai' => 'nullable|date',
            'tanggal_akhir' => 'nullable|date|after_or_equal:tanggal_mulai',
            'search' => 'nullable|string|max:255',
        ]);

        $mode = $request->get('mode', 'monthly');
        $bulan = $request->get('bulan');
        $tahun = $request->get('tahun');
        $tanggal = $request->get('tanggal');
        $tanggal_mulai = $request->get('tanggal_mulai');
        $tanggal_akhir = $request->get('tanggal_akhir');
        $search = $request->get('search');

        // Judul Laporan Dinamis
        $judulParts = ["Laporan Absensi"];
        if ($search) $judulParts[] = "Karyawan: " . $search;
        
        if ($mode === 'daily' && $tanggal) {
            $judulParts[] = "Harian: " . Carbon::parse($tanggal)->isoFormat('dddd, D MMMM YYYY');
        } elseif ($mode === 'range' && $tanggal_mulai && $tanggal_akhir) {
            $judulParts[] = "Periode: " . Carbon::parse($tanggal_mulai)->isoFormat('D MMMM YYYY') . " s/d " . Carbon::parse($tanggal_akhir)->isoFormat('D MMMM YYYY');
        } elseif ($mode === 'monthly' && $bulan && $tahun) {
            $judulParts[] = "Bulan: " . Carbon::create()->month((int)$bulan)->isoFormat('MMMM') . " " . $tahun;
        }
        $judul = implode(" - ", $judulParts);

        // Query dasar
        $absensiQuery = Absensi::with('user.divisi')->orderBy('tanggal', 'asc');

        if ($search) {
            $absensiQuery->whereHas('user', function($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%');
            });
        }

        if ($mode === 'daily' && $tanggal) {
            $absensiQuery->whereDate('tanggal', $tanggal);
        } elseif ($mode === 'range' && $tanggal_mulai && $tanggal_akhir) {
            $absensiQuery->whereBetween('tanggal', [$tanggal_mulai, $tanggal_akhir]);
        } elseif ($mode === 'monthly' && $bulan && $tahun) {
            $absensiQuery->whereMonth('tanggal', $bulan)->whereYear('tanggal', $tahun);
        }

        $absensi = $absensiQuery->get()->groupBy('id_karyawan');

        // Load view dan data untuk PDF
        $pdf = Pdf::loadView('admin.laporan.cetak', compact('absensi', 'judul'));
        
        // Konfigurasi Kertas A4 (210x297mm) - Portrait
        $pdf->setPaper('a4', 'portrait');
        
        $namaFile = 'laporan-absensi-' . now()->format('YmdHis') . '.pdf';

        // Jika request memiliki parameter stream, tampilkan di browser (Preview)
        if ($request->has('stream')) {
            return $pdf->stream($namaFile);
        }

        // Default download
        return $pdf->download($namaFile);
    }
}