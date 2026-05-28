<?php

namespace Tests\Feature;

use App\Models\LeaveBalance;
use App\Models\LeaveRequest;
use App\Models\LeaveType;
use App\Models\User;
use App\Models\Divisi;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LeaveManagementTest extends TestCase
{
    use RefreshDatabase;

    protected $user;
    protected $admin;
    protected $leaveType;

    protected function setUp(): void
    {
        parent::setUp();

        $divisi = Divisi::create(['nama_divisi' => 'IT']);

        $this->user = User::factory()->create([
            'role' => 'karyawan',
            'id_divisi' => $divisi->id_divisi
        ]);

        $this->admin = User::factory()->create([
            'role' => 'admin',
            'id_divisi' => $divisi->id_divisi
        ]);

        $this->leaveType = LeaveType::create([
            'name' => 'Cuti Tahunan',
            'max_days_per_year' => 12,
            'requires_document' => false,
        ]);
    }

    public function test_employee_can_access_leave_page()
    {
        $response = $this->actingAs($this->user)->get(route('leave.index'));
        $response->assertStatus(200);
    }

    public function test_employee_can_create_leave_request()
    {
        $response = $this->actingAs($this->user)->post(route('leave.store'), [
            'leave_type_id' => $this->leaveType->id,
            'start_date' => now()->addDays(1)->toDateString(),
            'end_date' => now()->addDays(2)->toDateString(),
            'reason' => 'Liburan',
        ]);

        $response->assertRedirect(route('leave.index'));
        $this->assertDatabaseHas('leave_requests', [
            'user_id' => $this->user->id,
            'status' => 'pending',
        ]);
    }

    public function test_employee_cannot_create_overlapping_request()
    {
        LeaveRequest::create([
            'user_id' => $this->user->id,
            'leave_type_id' => $this->leaveType->id,
            'start_date' => now()->addDays(1),
            'end_date' => now()->addDays(5),
            'reason' => 'Liburan Awal',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->user)->post(route('leave.store'), [
            'leave_type_id' => $this->leaveType->id,
            'start_date' => now()->addDays(3)->toDateString(), // Overlaps
            'end_date' => now()->addDays(6)->toDateString(),
            'reason' => 'Liburan Tabrakan',
        ]);

        $response->assertSessionHasErrors('start_date');
    }

    public function test_admin_can_approve_request()
    {
        $request = LeaveRequest::create([
            'user_id' => $this->user->id,
            'leave_type_id' => $this->leaveType->id,
            'start_date' => now()->addDays(1),
            'end_date' => now()->addDays(2),
            'reason' => 'Liburan',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->admin)->post(route('admin.leave.update', $request->id), [
            'status' => 'approved',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('leave_requests', [
            'id' => $request->id,
            'status' => 'approved',
        ]);

        // Check balance deduction
        $this->assertDatabaseHas('leave_balances', [
            'user_id' => $this->user->id,
            'used_days' => 2,
        ]);
    }

    public function test_admin_can_reject_request()
    {
        $request = LeaveRequest::create([
            'user_id' => $this->user->id,
            'leave_type_id' => $this->leaveType->id,
            'start_date' => now()->addDays(1),
            'end_date' => now()->addDays(2),
            'reason' => 'Liburan',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->admin)->post(route('admin.leave.update', $request->id), [
            'status' => 'rejected',
            'rejection_reason' => 'Tidak boleh',
        ]);

        $this->assertDatabaseHas('leave_requests', [
            'id' => $request->id,
            'status' => 'rejected',
            'rejection_reason' => 'Tidak boleh',
        ]);
    }
}
