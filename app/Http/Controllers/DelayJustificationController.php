<?php

namespace App\Http\Controllers;

use App\Models\DelayJustification;
use App\Models\JustificationSession;
use Illuminate\Http\Request;

class DelayJustificationController extends Controller
{
    public function store(Request $request)
    {
        $activeSession = JustificationSession::active()->first();
        
        if (!$activeSession) {
            return response()->json(['error' => 'No active justification session'], 403);
        }

        $request->validate([
            'attendance_id' => 'required|exists:attendances,id',
            'description' => 'required|string',
            'letter_file' => 'nullable|file|mimes:pdf,jpg,png|max:5120',
            'supporting_document' => 'nullable|file|mimes:pdf,jpg,png|max:5120',
        ]);

        $employee = $request->user()->employee;

        $existing = DelayJustification::where('attendance_id', $request->attendance_id)
            ->where('employee_id', $employee->id)
            ->first();

        if ($existing) {
            return response()->json(['error' => 'Justification already submitted'], 409);
        }

        $data = $request->only(['attendance_id', 'description']);
        $data['employee_id'] = $employee->id;

        if ($request->hasFile('letter_file')) {
            $data['letter_file'] = $request->file('letter_file')->store('justifications', 'public');
        }

        if ($request->hasFile('supporting_document')) {
            $data['supporting_document'] = $request->file('supporting_document')->store('justifications', 'public');
        }

        $justification = DelayJustification::create($data);
        return response()->json($justification->load('attendance'), 201);
    }

    public function validate(Request $request, $id)
    {
        $request->validate(['status' => 'required|in:approved,rejected']);

        $justification = DelayJustification::findOrFail($id);
        $justification->update(['status' => $request->status]);

        return response()->json($justification);
    }

    public function index(Request $request)
    {
        $query = DelayJustification::with('employee.user', 'attendance');

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        return response()->json($query->orderBy('created_at', 'desc')->get());
    }

    public function myJustifications(Request $request)
    {
        $employee = $request->user()->employee;
        return response()->json(
            DelayJustification::where('employee_id', $employee->id)
                ->with('attendance')
                ->orderBy('created_at', 'desc')
                ->get()
        );
    }
}
