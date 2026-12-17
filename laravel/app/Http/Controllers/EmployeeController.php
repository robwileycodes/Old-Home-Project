<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        if (! in_array($request->user()?->role, ['admin', 'supervisor'], true)) {
            abort(403, 'Unauthorized');
        }

        $staffRoles = ['admin', 'supervisor', 'doctor', 'caregiver'];
        $search = trim((string) $request->input('search', ''));

        $employees = User::query()
            ->whereIn('role', $staffRoles)
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('id', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%")
                        ->orWhere('first_name', 'like', "%{$search}%")
                        ->orWhere('last_name', 'like', "%{$search}%")
                        ->orWhere('role', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->get();

        return view('employee_list', compact('employees'));
    }
}