<?php

namespace App\Http\Controllers\Karyawan;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\GeotaggingSetting;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Menampilkan halaman dashboard untuk karyawan dengan data statistik.
     */
    public function index()
    {
        $karyawanId = Auth::id();
        $today = Carbon::today();
        $startOfMonth = Carbon::now()->startOfMonth();

        // --- Data untuk Kartu Ringkasan ---

        // 1. Keterlambatan Bulan Ini
        $totalKeterlambatan = Absensi::where('id_karyawan', $karyawanId)
            ->whereBetween('tanggal', [$startOfMonth, $today])
            ->whereTime('jam_masuk', '>', config('app.waktu_masuk_kantor'))
            ->count();

        // --- Data untuk Status Hari Ini ---
        $absensiHariIni = Absensi::where('id_karyawan', $karyawanId)
                                 ->whereDate('tanggal', $today)
                                 ->first();
        
        $statusHariIni = 'Belum';
        if ($absensiHariIni) {
            if ($absensiHariIni->jam_keluar) {
                $statusHariIni = 'Selesai';
            } elseif (Carbon::parse($absensiHariIni->jam_masuk)->isAfter(Carbon::parse(config('app.waktu_masuk_kantor')))) {
                $statusHariIni = 'Terlambat';
            } else {
                $statusHariIni = 'Tepat Waktu';
            }
        }

        // --- Data untuk Tombol Absen Keluar ---
        $bisaAbsenKeluar = false;
        if ($absensiHariIni && !$absensiHariIni->jam_keluar) {
            $waktuPulang = Carbon::parse(config('app.waktu_pulang_kantor'));
            $bisaAbsenKeluar = Carbon::now()->isAfter($waktuPulang);
        }
        
        $setting = GeotaggingSetting::first();
        $lokasiKantor = $setting->location_name ?? config('company.address');


        return view('karyawan.dashboard', compact(
            'totalKeterlambatan',
            'statusHariIni',
            'absensiHariIni',
            'bisaAbsenKeluar',
            'lokasiKantor'
        ));
    }
}
