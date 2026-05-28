<?php

namespace App\Http\Controllers\Karyawan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Absensi;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

use App\Models\GeotaggingSetting;

class AbsensiController extends Controller
{
    /**
     * Menyimpan data absensi masuk karyawan.
     */

    public function absenMasuk(Request $request)
    {
        $request->validate(['latitude' => 'required', 'longitude' => 'required']);
        
        $setting = GeotaggingSetting::first();
        if ($setting && $setting->is_enabled) {
            $jarak = $this->hitungJarak($setting->latitude, $setting->longitude, $request->latitude, $request->longitude);
            if ($jarak > $setting->radius) {
                return redirect()->back()->with('error', 'Jarak Anda terlalu jauh dari lokasi absensi yang diizinkan (' . $setting->radius . 'm). Absensi ditolak.');
            }
        }
        
        $karyawanId = Auth::id();
        $today = Carbon::today();
        $sudahAbsen = Absensi::where('id_karyawan', $karyawanId)->whereDate('tanggal', $today)->first();
        if ($sudahAbsen) {
            return redirect()->back()->with('error', 'Anda sudah melakukan absensi masuk hari ini.');
        }

        // Cek Keterlambatan
        $waktuMasukKantor = Carbon::parse(config('app.waktu_masuk_kantor'));
        $waktuAbsen = Carbon::now();
        $redirect = redirect()->back()->with('success', 'Absensi masuk berhasil dicatat. Selamat bekerja!');
        
        if ($waktuAbsen->isAfter($waktuMasukKantor)) {
            $keterlambatanMenit = $waktuMasukKantor->diffInMinutes($waktuAbsen);
            
            // --- LOGIKA BARU UNTUK FORMAT DURASI ---
            if ($keterlambatanMenit > 0) {
                $jam = floor($keterlambatanMenit / 60);
                $menit = $keterlambatanMenit % 60;
                $pesanKeterlambatan = '';
                if ($jam > 0) {
                    $pesanKeterlambatan .= $jam . ' jam ';
                }
                if ($menit > 0) {
                    $pesanKeterlambatan .= $menit . ' menit';
                }
                // Kirim pesan yang sudah diformat ke view
                $redirect->with('keterlambatan', trim($pesanKeterlambatan));
            }
            // --- AKHIR LOGIKA BARU ---
        }
        
        // Simpan data absensi
        Absensi::create([
            'id_karyawan' => $karyawanId,
            'tanggal' => $today,
            'jam_masuk' => $waktuAbsen->toTimeString(),
            'lokasi_masuk' => $request->latitude . ',' . $request->longitude,
        ]);
        
        return $redirect;
    }
    /**
     * Memperbarui data absensi keluar karyawan.
     */

    public function absenKeluar(Request $request)
    {
        $request->validate(['latitude' => 'required', 'longitude' => 'required']);
        
        $setting = GeotaggingSetting::first();
        if ($setting && $setting->is_enabled) {
            $jarak = $this->hitungJarak($setting->latitude, $setting->longitude, $request->latitude, $request->longitude);
            if ($jarak > $setting->radius) {
                return redirect()->back()->with('error', 'Jarak Anda terlalu jauh dari lokasi absensi yang diizinkan (' . $setting->radius . 'm). Absensi ditolak.');
            }
        }
        
        $karyawanId = Auth::id();
        $today = Carbon::today();
        $absensi = Absensi::where('id_karyawan', $karyawanId)->whereDate('tanggal', $today)->first();
        if (!$absensi || $absensi->jam_keluar) {
            return redirect()->back()->with('error', 'Aksi tidak valid.');
        }
        
        // Cek Pulang Awal
        $waktuPulangKantor = Carbon::parse(config('app.waktu_pulang_kantor'));
        $waktuAbsen = Carbon::now();
        $redirect = redirect()->back()->with('success', 'Absensi keluar berhasil dicatat. Hati-hati di jalan!');

        if ($waktuAbsen->isBefore($waktuPulangKantor)) {
            $pulangLebihAwalMenit = $waktuAbsen->diffInMinutes($waktuPulangKantor);
            
            // --- LOGIKA BARU UNTUK FORMAT DURASI ---
            if ($pulangLebihAwalMenit > 0) {
                $jam = floor($pulangLebihAwalMenit / 60);
                $menit = $pulangLebihAwalMenit % 60;
                $pesanPulangAwal = '';
                if ($jam > 0) {
                    $pesanPulangAwal .= $jam . ' jam ';
                }
                if ($menit > 0) {
                    $pesanPulangAwal .= $menit . ' menit';
                }
                // Kirim pesan yang sudah diformat ke view
                $redirect->with('pulang_awal', trim($pesanPulangAwal));
            }
            // --- AKHIR LOGIKA BARU ---
        }

        // Update data absensi keluar
        $absensi->update([
            'jam_keluar' => $waktuAbsen->toTimeString(),
            'lokasi_keluar' => $request->latitude . ',' . $request->longitude,
        ]);

        return $redirect;
    }


    /**
     * Menghitung jarak antara dua titik koordinat menggunakan formula Haversine.
     * Mengembalikan jarak dalam satuan meter.
     *
     * @param float $lat1 Latitude titik pertama.
     * @param float $lon1 Longitude titik pertama.
     * @param float $lat2 Latitude titik kedua.
     * @param float $lon2 Longitude titik kedua.
     * @return float Jarak dalam meter.
     */
    private function hitungJarak($lat1, $lon1, $lat2, $lon2) {
        $earthRadius = 6371000; // Radius bumi dalam meter

        $latFrom = deg2rad($lat1);
        $lonFrom = deg2rad($lon1);
        $latTo = deg2rad($lat2);
        $lonTo = deg2rad($lon2);

        $latDelta = $latTo - $latFrom;
        $lonDelta = $lonTo - $lonFrom;

        $angle = 2 * asin(sqrt(pow(sin($latDelta / 2), 2) +
            cos($latFrom) * cos($latTo) * pow(sin($lonDelta / 2), 2)));
            
        return $angle * $earthRadius;
    }
}