<?php

namespace App\Http\Controllers;

use App\Models\Prescription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PrescriptionController extends Controller
{
    public function index()
    {
        $prescriptions = Prescription::all();

        $appointment = DB::table('appointments')->first();

        $canCreate =
            $appointment &&
            now()->toDateString() ==
            date(
                'Y-m-d',
                strtotime($appointment->appointment_date)
            );

        return view(
            'prescriptions',
            compact(
                'prescriptions',
                'canCreate'
            )
        );
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id' => ['required', 'integer', 'exists:healthcare_users,id'],
            'appointment_link' => ['nullable', 'string', 'max:255'],
            'doctor_notes' => ['nullable', 'string'],
            'medication_name' => ['required', 'string', 'max:255'],
            'dosage' => ['required', 'string', 'max:255'],
            'frequency' => ['required', 'string', 'max:255'],
            'duration_days' => ['nullable', 'integer', 'min:1'],
        ]);

        Prescription::create($validated);

        return redirect()->back()
            ->with('success', 'Prescription created.');
    }
}