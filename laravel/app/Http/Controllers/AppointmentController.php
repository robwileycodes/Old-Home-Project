<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Appointment;
use App\Models\Doctor;

class AppointmentController extends Controller
{
    public function index()
    {
        $doctors = Doctor::all();

        return view('appointment_schedule', compact('doctors'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'patient_id' => 'required',
            'doctor_name' => 'required',
            'appointment_date' => 'required|date',
        ]);

        Appointment::create([
            'patient_id' => $request->patient_id,
            'doctor_name' => $request->doctor_name,
            'appointment_date' => $request->appointment_date,
            'status' => 'scheduled',
        ]);

        return redirect()->back()
            ->with('success', 'Appointment scheduled successfully.');
    }
}