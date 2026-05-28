<?php

namespace App\Http\Controllers\Karyawan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Absensi;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class RiwayatController extends Controller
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
        ]);

        $mode = $request->get('mode', 'monthly');
        $bulan = $request->get('bulan', date('m'));
        $tahun = $request->get('tahun', date('Y'));
        $tanggal = $request->get('tanggal');
        $tanggal_mulai = $request->get('tanggal_mulai');
        $tanggal_akhir = $request->get('tanggal_akhir');

        $query = Absensi::where('id_karyawan', Auth::id());

        // Logika Filter Eksklusif berdasarkan Mode (Hanya Tanggal)
        if ($mode === 'daily' && $tanggal) {
            $query->whereDate('tanggal', $tanggal);
        } elseif ($mode === 'range' && $tanggal_mulai && $tanggal_akhir) {
            $query->whereBetween('tanggal', [$tanggal_mulai, $tanggal_akhir]);
        } elseif ($mode === 'monthly' && $bulan && $tahun) {
            $query->whereMonth('tanggal', $bulan)->whereYear('tanggal', $tahun);
        } else {
            // Default ke bulan ini jika tidak ada filter mode aktif yang valid
            $query->whereMonth('tanggal', date('m'))->whereYear('tanggal', date('Y'));
        }

        $query->orderBy('tanggal', 'desc');
        
        $riwayat = $query->paginate(15)->withQueryString();

        // Statistik berdasarkan query yang sama (tanpa pagination)
        $statsQuery = Absensi::where('id_karyawan', Auth::id());
        if ($mode === 'daily' && $tanggal) {
            $statsQuery->whereDate('tanggal', $tanggal);
        } elseif ($mode === 'range' && $tanggal_mulai && $tanggal_akhir) {
            $statsQuery->whereBetween('tanggal', [$tanggal_mulai, $tanggal_akhir]);
        } else {
            $statsQuery->whereMonth('tanggal', $bulan)->whereYear('tanggal', $tahun);
        }
        
        $totalMasuk = $statsQuery->count();

        return view('karyawan.riwayat.index', compact(
            'riwayat', 'bulan', 'tahun', 'totalMasuk', 
            'mode', 'tanggal', 'tanggal_mulai', 'tanggal_akhir'
        ));
    }
}