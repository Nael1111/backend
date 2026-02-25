<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class EmployeeController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'matricule' => 'required|unique:employees',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'employee',
        ]);

        $employee = Employee::create([
            'user_id' => $user->id,
            'matricule' => $request->matricule,
            'status' => 'active',
        ]);

        return response()->json(['employee' => $employee->load('user')], 201);
    }

    public function index()
    {
        return response()->json(Employee::with('user')->get());
    }

    public function show($id)
    {
        return response()->json(Employee::with('user', 'attendances')->findOrFail($id));
    }

    public function update(Request $request, $id)
    {
        $employee = Employee::findOrFail($id);
        $employee->update($request->only(['status']));
        return response()->json($employee);
    }
}
