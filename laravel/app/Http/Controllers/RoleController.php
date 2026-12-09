<?php

namespace App\Http\Controllers;

use App\Models\Role;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    public function index(Request $request)
    {
        if ($request->user()?->role !== 'admin') {
            abort(403, 'Unauthorized');
        }

        $roles = Role::orderBy('access_level')->get();

        return view('roles', compact('roles'));
    }

    public function store(Request $request)
    {
        if ($request->user()?->role !== 'admin') {
            abort(403, 'Unauthorized');
        }

        $validated = $request->validate([
            'role' => ['required', 'string', 'max:50'],
            'access_level' => ['required', 'integer', 'min:1', 'max:10'],
        ]);

        Role::updateOrCreate(
            ['role' => strtolower(trim($validated['role']))],
            ['access_level' => $validated['access_level']]
        );

        return redirect()->route('roles.index')
            ->with('status', 'Role saved.');
    }
}