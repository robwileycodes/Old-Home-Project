<?php

namespace App\Http\Controllers;

use App\Models\Roster;
use Illuminate\Http\Request;

class RosterController extends Controller
{
    public function index()
    {
        return view('roster');
    }

    public function create()
    {
        return view('new_roster');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'roster_date' => ['required', 'date'],
            'doctor' => ['required', 'integer', 'exists:doctors,id'],
        ]);

        Roster::create([
            'roster_date' => $validated['roster_date'],
            'doctor_id' => $validated['doctor'],
        ]);

        return redirect()->route('roster.index')
            ->with('success', 'Roster created.');
    }
}