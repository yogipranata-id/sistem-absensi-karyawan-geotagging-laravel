<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Divisi;
use App\Models\LeaveType;
use App\Models\LeaveRequest;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminLeaveTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_leave_index()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        
        $response = $this->actingAs($admin)->get(route('admin.leave.index'));

        $response->assertStatus(200);
        $response->assertViewIs('admin.leave.index');
        $response->assertViewHas(['requests', 'departments', 'leaveTypes']);
    }

    public function test_admin_can_filter_leave_requests_by_name()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user1 = User::factory()->create(['role' => 'karyawan', 'name' => 'Budi Santoso']);
        $user2 = User::factory()->create(['role' => 'karyawan', 'name' => 'Siti Aminah']);
        $type = LeaveType::create(['name' => 'Annual', 'days' => 12]);
        
        LeaveRequest::create([
            'user_id' => $user1->id,
            'leave_type_id' => $type->id,
            'start_date' => now(),
            'end_date' => now()->addDays(2),
            'reason' => 'Cuti Budi',
            'status' => 'pending',
            'duration' => 3
        ]);

        LeaveRequest::create([
            'user_id' => $user2->id,
            'leave_type_id' => $type->id,
            'start_date' => now(),
            'end_date' => now()->addDays(2),
            'reason' => 'Cuti Siti',
            'status' => 'pending',
            'duration' => 3
        ]);

        $response = $this->actingAs($admin)->get(route('admin.leave.index', ['name' => 'Budi']));
        $response->assertSee('Budi Santoso');
        $response->assertDontSee('Siti Aminah');
    }

    public function test_admin_can_export_report_pdf()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'karyawan']);
        $type = LeaveType::create(['name' => 'Annual', 'days' => 12]);
        
        LeaveRequest::create([
            'user_id' => $user->id,
            'leave_type_id' => $type->id,
            'start_date' => now(),
            'end_date' => now()->addDays(2),
            'reason' => 'Test Report',
            'status' => 'approved',
            'duration' => 3
        ]);

        // Mock PDF facade or just check response headers if real PDF generation is attempted
        // Since we can't easily mock the Facade in Feature test without more setup, 
        // we will check if the route is accessible and returns a download response.
        // Note: DomPDF might fail if binary not found or config missing, but we'll try.
        
        $response = $this->actingAs($admin)->get(route('admin.leave.report', ['export_pdf' => 1, 'year' => now()->year]));
        
        // If PDF generation works, it should be a 200 OK with specific headers
        // If it fails (e.g. dompdf not configured), it might be 500.
        // We accept 200 and check content-type if possible, or just status.
        
        $response->assertStatus(200);
        $response->assertHeader('content-type', 'application/pdf');
        // Check for filename presence, looser check to avoid quote issues
        $filename = 'LaporanCuti_' . now()->year . '_' . now()->format('YmdHis') . '.pdf';
        $this->assertStringContainsString($filename, $response->headers->get('content-disposition'));
    }

    public function test_admin_can_filter_leave_requests()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $divisi = Divisi::create(['nama_divisi' => 'IT']);
        $user = User::factory()->create(['role' => 'karyawan', 'id_divisi' => $divisi->id_divisi]);
        $type = LeaveType::create(['name' => 'Annual', 'days' => 12]);
        
        LeaveRequest::create([
            'user_id' => $user->id,
            'leave_type_id' => $type->id,
            'start_date' => now(),
            'end_date' => now()->addDays(2),
            'reason' => 'Test',
            'status' => 'pending',
            'duration' => 3
        ]);

        $response = $this->actingAs($admin)->get(route('admin.leave.index', ['status' => 'pending']));
        $response->assertSee('Test');
        
        $response = $this->actingAs($admin)->get(route('admin.leave.index', ['status' => 'rejected']));
        $response->assertDontSee('Test');
    }

    public function test_admin_can_approve_leave_request()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'karyawan']);
        $type = LeaveType::create(['name' => 'Annual', 'days' => 12, 'max_days_per_year' => 12]);
        
        $request = LeaveRequest::create([
            'user_id' => $user->id,
            'leave_type_id' => $type->id,
            'start_date' => now(),
            'end_date' => now()->addDays(2),
            'reason' => 'Test',
            'status' => 'pending',
            'duration' => 3
        ]);

        $response = $this->actingAs($admin)->post(route('admin.leave.update', $request->id), [
            'status' => 'approved'
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('leave_requests', [
            'id' => $request->id,
            'status' => 'approved',
            'approved_by' => $admin->id
        ]);
        
        // Check balance creation
        $this->assertDatabaseHas('leave_balances', [
            'user_id' => $user->id,
            'used_days' => 3
        ]);
    }

    public function test_admin_can_reject_leave_request()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'karyawan']);
        $type = LeaveType::create(['name' => 'Annual', 'days' => 12]);
        
        $request = LeaveRequest::create([
            'user_id' => $user->id,
            'leave_type_id' => $type->id,
            'start_date' => now(),
            'end_date' => now()->addDays(2),
            'reason' => 'Test',
            'status' => 'pending',
            'duration' => 3
        ]);

        $response = $this->actingAs($admin)->post(route('admin.leave.update', $request->id), [
            'status' => 'rejected',
            'rejection_reason' => 'Not valid'
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('leave_requests', [
            'id' => $request->id,
            'status' => 'rejected',
            'rejection_reason' => 'Not valid'
        ]);
    }
}
