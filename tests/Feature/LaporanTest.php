<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Absensi;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Carbon\Carbon;

class LaporanTest extends TestCase
{
    use RefreshDatabase;

    public function test_karyawan_can_filter_riwayat_by_monthly_mode()
    {
        $user = User::factory()->create(['role' => 'karyawan']);
        
        Absensi::create([
            'id_karyawan' => $user->id,
            'tanggal' => '2026-05-01',
            'jam_masuk' => '08:00:00',
        ]);

        $response = $this->actingAs($user)
            ->get(route('karyawan.riwayat.index', ['mode' => 'monthly', 'bulan' => '05', 'tahun' => '2026']));

        $response->assertStatus(200);
        $response->assertSee('2026-05-01');
    }

    public function test_admin_can_search_karyawan_in_laporan()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $karyawan = User::factory()->create(['name' => 'John Doe', 'role' => 'karyawan']);
        
        Absensi::create([
            'id_karyawan' => $karyawan->id,
            'tanggal' => now()->format('Y-m-d'),
            'jam_masuk' => '08:00:00',
        ]);

        $response = $this->actingAs($admin)
            ->get(route('admin.laporan.index', ['search' => 'John']));

        $response->assertStatus(200);
        $response->assertSee('John Doe');
    }

    public function test_admin_cannot_see_data_without_filter()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $karyawan = User::factory()->create(['role' => 'karyawan']);
        
        Absensi::create([
            'id_karyawan' => $karyawan->id,
            'tanggal' => now()->format('Y-m-d'),
            'jam_masuk' => '08:00:00',
        ]);

        // Akses tanpa parameter filter
        $response = $this->actingAs($admin)
            ->get(route('admin.laporan.index'));

        $response->assertStatus(200);
        // Harusnya tidak melihat data karyawan karena filter kosong (placeholder active)
        $response->assertDontSee($karyawan->name);
    }

    public function test_karyawan_riwayat_does_not_show_percentage_card()
    {
        $user = User::factory()->create(['role' => 'karyawan']);
        
        $response = $this->actingAs($user)
            ->get(route('karyawan.riwayat.index'));

        $response->assertStatus(200);
        $response->assertSee('Total Hari Masuk');
        $response->assertDontSee('Persentase Kehadiran');
    }

    public function test_admin_can_filter_laporan_by_monthly_mode()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $karyawan = User::factory()->create(['role' => 'karyawan']);
        
        Absensi::create([
            'id_karyawan' => $karyawan->id,
            'tanggal' => '2026-05-15',
            'jam_masuk' => '08:00:00',
        ]);

        $response = $this->actingAs($admin)
            ->get(route('admin.laporan.index', [
                'mode' => 'monthly',
                'bulan' => '05',
                'tahun' => '2026'
            ]));

        $response->assertStatus(200);
        $response->assertSee('2026-05-15');
    }

    public function test_admin_can_filter_laporan_by_daily_mode()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $karyawan = User::factory()->create(['role' => 'karyawan']);
        
        Absensi::create([
            'id_karyawan' => $karyawan->id,
            'tanggal' => '2026-05-10',
            'jam_masuk' => '08:00:00',
        ]);

        $response = $this->actingAs($admin)
            ->get(route('admin.laporan.index', [
                'mode' => 'daily',
                'tanggal' => '2026-05-10'
            ]));

        $response->assertStatus(200);
        $response->assertSee('2026-05-10');
    }

    public function test_admin_can_filter_laporan_by_range_mode()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $karyawan = User::factory()->create(['role' => 'karyawan']);
        
        Absensi::create([
            'id_karyawan' => $karyawan->id,
            'tanggal' => '2026-04-20',
            'jam_masuk' => '08:00:00',
        ]);

        Absensi::create([
            'id_karyawan' => $karyawan->id,
            'tanggal' => '2026-04-22',
            'jam_masuk' => '08:00:00',
        ]);

        $response = $this->actingAs($admin)
            ->get(route('admin.laporan.index', [
                'mode' => 'range',
                'tanggal_mulai' => '2026-04-19',
                'tanggal_akhir' => '2026-04-21'
            ]));

        $response->assertStatus(200);
        $response->assertSee('2026-04-20');
        $response->assertDontSee('2026-04-22');
    }

    public function test_filters_are_exclusive_based_on_mode()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $karyawan = User::factory()->create(['role' => 'karyawan']);
        
        Absensi::create([
            'id_karyawan' => $karyawan->id,
            'tanggal' => '2026-05-15',
            'jam_masuk' => '08:00:00',
        ]);

        // Kirim semua parameter, tapi mode 'range'
        // Karena range kosong, harusnya tidak melihat data meskipun bulan/tahun cocok
        $response = $this->actingAs($admin)
            ->get(route('admin.laporan.index', [
                'mode' => 'range',
                'bulan' => '05',
                'tahun' => '2026',
                'tanggal_mulai' => '',
                'tanggal_akhir' => ''
            ]));

        $response->assertStatus(200);
        $response->assertDontSee('2026-05-15');
    }

    public function test_admin_can_export_pdf_laporan()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        
        $response = $this->actingAs($admin)
            ->get(route('admin.laporan.cetak', ['bulan' => '05', 'tahun' => '2026']));

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'application/pdf');
    }
}
