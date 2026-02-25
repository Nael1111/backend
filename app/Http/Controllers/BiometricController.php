<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Fingerprint;
use Illuminate\Http\Request;

class BiometricController extends Controller
{
    public function recordAttendance(Request $request)
    {
        $request->validate([
            'fingerprint_uid' => 'required|string',
            'timestamp' => 'required|date',
        ]);

        $fingerprint = Fingerprint::where('fingerprint_uid', $request->fingerprint_uid)->first();

        if (!$fingerprint) {
            return response()->json(['error' => 'Fingerprint not registered'], 404);
        }

        $date = date('Y-m-d', strtotime($request->timestamp));
        $time = date('H:i:s', strtotime($request->timestamp));

        $attendance = Attendance::firstOrCreate(
            ['employee_id' => $fingerprint->employee_id, 'date' => $date],
            ['check_in_time' => $time, 'attendance_source' => 'biometric']
        );

        if (!$attendance->wasRecentlyCreated && !$attendance->check_out_time) {
            $attendance->check_out_time = $time;
            $attendance->save();
        }

        $attendance->delay_minutes = $attendance->calculateDelay();
        $attendance->save();

        return response()->json(['success' => true, 'attendance' => $attendance]);
    }

    public function verifyFingerprint(Request $request)
    {
        $request->validate(['fingerprint_uid' => 'required|string']);

        $fingerprint = Fingerprint::where('fingerprint_uid', $request->fingerprint_uid)
            ->with('employee.user')
            ->first();

        if (!$fingerprint) {
            return response()->json(['verified' => false], 404);
        }

        return response()->json([
            'verified' => true,
            'employee' => $fingerprint->employee,
        ]);
    }
}
