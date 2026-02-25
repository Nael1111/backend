<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StatisticsController extends Controller
{
    public function global(Request $request)
    {
        $month = $request->get('month', now()->month);
        $year = $request->get('year', now()->year);

        $totalEmployees = Employee::where('status', 'active')->count();
        
        $totalDelays = Attendance::whereMonth('date', $month)
            ->whereYear('date', $year)
            ->where('delay_minutes', '>', 0)
            ->count();

        $totalLostHours = Attendance::whereMonth('date', $month)
            ->whereYear('date', $year)
            ->sum('delay_minutes') / 60;

        $delaysByEmployee = Attendance::select('employee_id', DB::raw('SUM(delay_minutes) as total_delay'))
            ->whereMonth('date', $month)
            ->whereYear('date', $year)
            ->where('delay_minutes', '>', 0)
            ->groupBy('employee_id')
            ->with('employee.user')
            ->get();

        return response()->json([
            'total_employees' => $totalEmployees,
            'total_delays' => $totalDelays,
            'total_lost_hours' => round($totalLostHours, 2),
            'delays_by_employee' => $delaysByEmployee,
        ]);
    }

    public function employee(Request $request, $employeeId)
    {
        $month = $request->get('month', now()->month);
        $year = $request->get('year', now()->year);

        $attendances = Attendance::where('employee_id', $employeeId)
            ->whereMonth('date', $month)
            ->whereYear('date', $year)
            ->get();

        $totalDays = $attendances->count();
        $totalDelays = $attendances->where('delay_minutes', '>', 0)->count();
        $totalDelayMinutes = $attendances->sum('delay_minutes');

        return response()->json([
            'total_days' => $totalDays,
            'total_delays' => $totalDelays,
            'total_delay_hours' => round($totalDelayMinutes / 60, 2),
            'attendances' => $attendances,
        ]);
    }
}
