<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\LeaveBalance;
use App\Models\LeaveRequest;
use App\Models\LeaveType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LeaveController extends Controller
{
    public function index(Request $request)
    {
        $requests = $request->user()->leaveRequests()->with('leaveType')->latest()->paginate(10);
        return response()->json($requests);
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

        $user = $request->user();
        $type = LeaveType::findOrFail($request->leave_type_id);

        if ($type->requires_document && !$request->hasFile('document')) {
            return response()->json(['message' => 'Dokumen pendukung wajib diunggah.'], 422);
        }

        // Check Overlap
        $overlap = LeaveRequest::where('user_id', $user->id)
            ->where('status', '!=', 'rejected')
            ->where('status', '!=', 'cancelled')
            ->where(function ($query) use ($request) {
                $query->whereBetween('start_date', [$request->start_date, $request->end_date])
                    ->orWhereBetween('end_date', [$request->start_date, $request->end_date]);
            })
            ->exists();

        if ($overlap) {
            return response()->json(['message' => 'Anda sudah memiliki pengajuan pada tanggal tersebut.'], 422);
        }

        // Check Balance
        if ($type->max_days_per_year) {
            $daysRequested = \Carbon\Carbon::parse($request->start_date)
                ->diffInDays(\Carbon\Carbon::parse($request->end_date)) + 1;
                
            $balance = LeaveBalance::firstOrCreate(
                ['user_id' => $user->id, 'leave_type_id' => $type->id, 'year' => date('Y')],
                ['total_days' => $type->max_days_per_year, 'used_days' => 0]
            );

            if (($balance->used_days + $daysRequested) > $balance->total_days) {
                 return response()->json(['message' => 'Sisa cuti tidak mencukupi.'], 422);
            }
        }

        $path = null;
        if ($request->hasFile('document')) {
            $path = $request->file('document')->store('leave_documents', 'public');
        }

        $leaveRequest = LeaveRequest::create([
            'user_id' => $user->id,
            'leave_type_id' => $type->id,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'reason' => $request->reason,
            'document_path' => $path,
            'status' => 'pending',
        ]);

        AuditLog::create([
            'user_id' => $user->id,
            'action' => 'api_create_leave_request',
            'model_type' => LeaveRequest::class,
            'model_id' => $leaveRequest->id,
            'new_values' => $leaveRequest->toArray(),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return response()->json(['message' => 'Pengajuan berhasil.', 'data' => $leaveRequest], 201);
    }
}
