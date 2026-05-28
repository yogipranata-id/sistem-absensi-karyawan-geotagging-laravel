<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Divisi;
use App\Models\Absensi;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Menampilkan halaman dashboard untuk admin dengan data statistik.
     */
    public function index()
    {
        $today = Carbon::today();

        // --- Data untuk Summary Cards ---
        $totalKaryawan = User::where('role', 'karyawan')->count();
        $hadirHariIni = Absensi::whereDate('tanggal', $today)->count();
        
        // Asumsi terlambat adalah absen masuk setelah jam 08:00
        $terlambatHariIni = Absensi::whereDate('tanggal', $today)->whereTime('jam_masuk', '>', '08:00:00')->count();
        
        $tidakHadirHariIni = $totalKaryawan - $hadirHariIni;
        $totalDivisi = Divisi::count();

        // --- Data untuk "Absensi Hari Ini" per Divisi ---
        $statistikDivisi = Divisi::withCount(['users' => function ($query) {
            $query->where('role', 'karyawan');
        }])
        ->withCount(['users as hadir_hari_ini' => function ($query) use ($today) {
            $query->where('role', 'karyawan')->whereHas('absensi', function ($subQuery) use ($today) {
                $subQuery->whereDate('tanggal', $today);
            });
        }])
        ->get();

        // --- Data untuk "Aktivitas Terbaru" ---
        $aktivitasTerbaru = Absensi::with('user')
                                ->whereDate('tanggal', $today)
                                ->orderBy('updated_at', 'desc')
                                ->take(5)
                                ->get();


        return view('admin.dashboard', compact(
            'totalKaryawan',
            'hadirHariIni',
            'terlambatHariIni',
            'tidakHadirHariIni',
            'totalDivisi',
            'statistikDivisi',
            'aktivitasTerbaru'
        ));
    }
}