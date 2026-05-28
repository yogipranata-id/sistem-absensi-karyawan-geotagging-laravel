<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\LeaveBalance;
use App\Models\LeaveRequest;
use App\Models\LeaveType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class LeaveRequestController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $requests = $user->leaveRequests()->with('leaveType')->latest()->get();
        $balances = LeaveBalance::where('user_id', $user->id)
            ->where('year', date('Y'))
            ->with('leaveType')
            ->get();
            
        // If balances don't exist for this year, maybe initialize them? 
        // For now, just show what we have. Ideally we'd have a job or admin tool to init balances.

        return view('leave.index', compact('requests', 'balances'));
    }

    public function create()
    {
        $types = LeaveType::all();
        return view('leave.create', compact('types'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'leave_type_id' => 'required|exists:leave_types,id',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'required|string|max:1000',
            'document' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        $user = Auth::user();
        $type = LeaveType::findOrFail($request->leave_type_id);

        // 1. Check Document Requirement
        if ($type->requires_document && !$request->hasFile('document')) {
            throw ValidationException::withMessages([
                'document' => 'Dokumen pendukung wajib diunggah untuk jenis cuti ini.',
            ]);
        }

        // 2. Check Overlapping Dates
        $overlap = LeaveRequest::where('user_id', $user->id)
            ->where('status', '!=', 'rejected')
            ->where('status', '!=', 'cancelled')
            ->where(function ($query) use ($request) {
                $query->whereBetween('start_date', [$request->start_date, $request->end_date])
                    ->orWhereBetween('end_date', [$request->start_date, $request->end_date])
                    ->orWhere(function ($q) use ($request) {
                        $q->where('start_date', '<=', $request->start_date)
                            ->where('end_date', '>=', $request->end_date);
                    });
            })
            ->exists();

        if ($overlap) {
            throw ValidationException::withMessages([
                'start_date' => 'Anda sudah memiliki pengajuan cuti pada tanggal tersebut.',
            ]);
        }

        // 3. Check Balance (if applicable)
        $daysRequested = \Carbon\Carbon::parse($request->start_date)
            ->diffInDays(\Carbon\Carbon::parse($request->end_date)) + 1;

        if ($type->max_days_per_year) {
            $balance = LeaveBalance::firstOrCreate(
                ['user_id' => $user->id, 'leave_type_id' => $type->id, 'year' => date('Y')],
                ['total_days' => $type->max_days_per_year, 'used_days' => 0]
            );

            if (($balance->used_days + $daysRequested) > $balance->total_days) {
                throw ValidationException::withMessages([
                    'leave_type_id' => "Sisa cuti tidak mencukupi. Sisa: " . ($balance->total_days - $balance->used_days) . " hari. Diajukan: $daysRequested hari.",
                ]);
            }
        }

        // 4. Handle File Upload
        $path = null;
        if ($request->hasFile('document')) {
            $path = $request->file('document')->store('leave_documents', 'public');
        }

        // 5. Create Request
        $leaveRequest = LeaveRequest::create([
            'user_id' => $user->id,
            'leave_type_id' => $type->id,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'reason' => $request->reason,
            'document_path' => $path,
            'status' => 'pending',
        ]);

        // 6. Audit Log
        AuditLog::create([
            'user_id' => $user->id,
            'action' => 'create_leave_request',
            'model_type' => LeaveRequest::class,
            'model_id' => $leaveRequest->id,
            'new_values' => $leaveRequest->toArray(),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('leave.index')->with('success', 'Pengajuan cuti berhasil dikirim.');
    }

    public function cancel(LeaveRequest $leaveRequest)
    {
        if ($leaveRequest->user_id !== Auth::id()) {
            abort(403);
        }

        if ($leaveRequest->status !== 'pending') {
            return back()->with('error', 'Hanya pengajuan pending yang dapat dibatalkan.');
        }

        $oldValues = $leaveRequest->toArray();
        $leaveRequest->update(['status' => 'cancelled']);

        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'cancel_leave_request',
            'model_type' => LeaveRequest::class,
            'model_id' => $leaveRequest->id,
            'old_values' => $oldValues,
            'new_values' => $leaveRequest->toArray(),
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);

        return back()->with('success', 'Pengajuan cuti dibatalkan.');
    }
}
