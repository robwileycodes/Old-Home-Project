<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        if (! in_array($request->user()?->role, ['admin', 'supervisor'], true)) {
            abort(403, 'Unauthorized');
        }

        $search = $request->search;

        $employees = Employee::query()
            ->when($search, function ($query) use ($search) {
                $query->where('employee_id', 'like', "%{$search}%")
                      ->orWhere('name', 'like', "%{$search}%")
                      ->orWhere('role', 'like', "%{$search}%")
                      ->orWhere('salary', 'like', "%{$search}%");
            })
            ->get();

        return view('employee_list', compact('employees'));
    }

    public function updateSalary(Request $request, $id)
    {
        if ($request->user()?->role !== 'admin') {
            abort(403, 'Unauthorized');
        }

        $request->validate([
            'salary' => 'required|numeric|min:0'
        ]);

        $employee = Employee::findOrFail($id);

        $employee->salary = $request->salary;

        $employee->save();

        return redirect()->back()
            ->with('success', 'Salary updated successfully.');
    }
}