<?php

namespace App\Http\Controllers;

use App\Models\JustificationSession;
use Illuminate\Http\Request;

class JustificationSessionController extends Controller
{
    public function open(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        JustificationSession::where('status', 'open')->update(['status' => 'closed']);

        $session = JustificationSession::create([
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'status' => 'open',
        ]);

        return response()->json($session, 201);
    }

    public function close($id)
    {
        $session = JustificationSession::findOrFail($id);
        $session->update(['status' => 'closed']);
        return response()->json($session);
    }

    public function index()
    {
        return response()->json(JustificationSession::orderBy('created_at', 'desc')->get());
    }

    public function active()
    {
        return response()->json(JustificationSession::active()->first());
    }
}
