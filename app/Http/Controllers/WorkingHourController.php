<?php

namespace App\Http\Controllers;

use App\Models\WorkingHour;
use Illuminate\Http\Request;

class WorkingHourController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'start_time' => 'required',
            'end_time' => 'required',
            'effective_date' => 'required|date',
        ]);

        $workingHour = WorkingHour::create($request->all());
        return response()->json($workingHour, 201);
    }

    public function index()
    {
        return response()->json(WorkingHour::orderBy('effective_date', 'desc')->get());
    }

    public function current()
    {
        $current = WorkingHour::where('effective_date', '<=', now())
            ->orderBy('effective_date', 'desc')
            ->first();
        return response()->json($current);
    }
}
