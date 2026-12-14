<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\HealthcareUser;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function index()
    {
        $doctors = Doctor::orderBy('last_name')->orderBy('first_name')->get();
        $patients = HealthcareUser::where('role', 'patient')->get();

        return view('appointment-schedule', [
            'doctors' => $doctors,
            'patients' => $patients,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id' => ['required', 'integer', 'exists:healthcare_users,id'],
            'appointment_date' => ['required', 'date'],
            'doctor_id' => ['required', 'integer', 'exists:doctors,id'],
        ]);

        $doctor = Doctor::findOrFail($validated['doctor_id']);
        $doctorName = trim($doctor->first_name . ' ' . $doctor->last_name);

        Appointment::create([
            'patient_id' => $validated['patient_id'],
            'doctor_name' => $doctorName,
            'appointment_date' => $validated['appointment_date'],
            'status' => 'scheduled',
        ]);

        return redirect()
            ->route('appointments.index')
            ->with('status', 'Appointment scheduled successfully.');
    }
}