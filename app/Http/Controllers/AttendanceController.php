<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $query = Attendance::with('employee.user', 'delayJustification');

        if ($request->has('employee_id')) {
            $query->where('employee_id', $request->employee_id);
        }

        if ($request->has('date_from')) {
            $query->where('date', '>=', $request->date_from);
        }

        if ($request->has('date_to')) {
            $query->where('date', '<=', $request->date_to);
        }

        return response()->json($query->orderBy('date', 'desc')->get());
    }

    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'date' => 'required|date',
            'check_in_time' => 'required',
            'check_out_time' => 'nullable',
            'attendance_source' => 'in:manual,biometric',
        ]);

        $attendance = Attendance::create($request->all());
        $attendance->delay_minutes = $attendance->calculateDelay();
        $attendance->save();

        return response()->json($attendance->load('employee.user'), 201);
    }

    public function myAttendance(Request $request)
    {
        $employee = $request->user()->employee;
        return response()->json(
            Attendance::where('employee_id', $employee->id)
                ->with('delayJustification')
                ->orderBy('date', 'desc')
                ->get()
        );
    }

    public function myDelays(Request $request)
    {
        $employee = $request->user()->employee;
        return response()->json(
            Attendance::where('employee_id', $employee->id)
                ->where('delay_minutes', '>', 0)
                ->with('delayJustification')
                ->orderBy('date', 'desc')
                ->get()
        );
    }
}
