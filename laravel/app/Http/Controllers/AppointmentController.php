<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\HealthcareUser;
use App\Models\Roster;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class AppointmentController extends Controller
{
    public function index()
    {
        $doctors = Doctor::orderBy('last_name')
            ->orderBy('first_name')
            ->get();

        $patients = HealthcareUser::where('role', 'patient')->get();

        $rosters = Roster::all(['roster_date', 'doctor_id']);

        $patientsData = $patients->map(function ($patient) {
            
        return [
            'id' => $patient->id,
            'name' => trim($patient->first_name . ' ' . $patient->last_name),
        ];
        })->values();

        $doctorsData = $doctors->map(function ($doctor) {
            return [
                'id' => $doctor->id,
                'name' => $doctor->name,
            ];
        })->values();

        $rostersData = $rosters->map(function ($roster) {
            return [
                'date' => substr((string) $roster->roster_date, 0, 10),
                'doctor_id' => $roster->doctor_id,
            ];
        })->values();

        return view('appointment-schedule', [
            'doctors' => $doctors,
            'patients' => $patients,
            'rosters' => $rosters,
            'patientsData' => $patientsData,
            'doctorsData' => $doctorsData,
            'rostersData' => $rostersData,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id' => [
                'required',
                'integer',
                'exists:healthcare_users,id'
            ],
            'appointment_date' => [
                'required',
                'date'
            ],
            'doctor_id' => [
                'required',
                'integer',
                'exists:doctors,id'
            ],
        ]);

        $patient = HealthcareUser::findOrFail(
            $validated['patient_id']
        );

        if ($patient->role !== 'patient') {
            throw ValidationException::withMessages([
                'patient_id' => 'The selected ID does not belong to a patient.',
            ]);
        }

        $doctorOnRoster = Roster::where(
            'roster_date',
            $validated['appointment_date']
        )
        ->where('doctor_id', $validated['doctor_id'])
        ->exists();

        if (!$doctorOnRoster) {
            throw ValidationException::withMessages([
                'doctor_id' => 'This doctor is not assigned to the roster on the selected date.',
            ]);
        }

        $doctor = Doctor::findOrFail(
            $validated['doctor_id']
        );

        $doctorName = trim(
            $doctor->first_name . ' ' . $doctor->last_name
        );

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