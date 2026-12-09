<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Prescription;

class PrescriptionController extends Controller
{
    public function index()
    {
        $prescriptions = Prescription::all();

        return view(
            'prescriptions',
            compact('prescriptions')
        );
    }

    public function store(Request $request)
    {
        Prescription::create([
            'patient_id' => $request->patient_id,
            'appointment_link' => $request->appointment_link,
            'doctor_notes' => $request->doctor_notes,
            'medication_name' => $request->medication_name,
            'dosage' => $request->dosage,
            'frequency' => $request->frequency,
            'duration_days' => $request->duration_days,
        ]);

        return redirect()->back()
            ->with('success', 'Prescription created.');
    }
}