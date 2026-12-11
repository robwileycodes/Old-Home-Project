<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Roster;

class RosterController extends Controller
{
    public function index()
    {
        return view('roster');
    }

    public function store(Request $request)
    {
        Roster::create([
            'roster_date' => $request->roster_date,
            'doctor_id' => $request->doctor,
        ]);

        return redirect()->back()
            ->with('success', 'Roster created.');
    }
}