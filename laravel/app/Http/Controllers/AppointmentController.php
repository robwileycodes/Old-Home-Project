<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\HealthcareUser;
use App\Models\Roster;

class AppointmentController extends Controller
{
    public function index(Request $request)
    {
        if (! in_array($request->user()?->role, ['admin', 'supervisor'], true)) {
            abort(403, 'Unauthorized');
        }

        $selectedDate = $request->appointment_date;

        if ($selectedDate) {

            $roster = Roster::where(
                'roster_date',
                $selectedDate
            )->first();

            if ($roster) {

                $doctors = Doctor::where(
                    'id',
                    $roster->doctor_id
                )->get();

            } else {

                $doctors = collect();
            }

        } else {

            $doctors = Doctor::all();
        }

        $patients = HealthcareUser::where('role', 'patient')->get();

        return view(
            'appointment-schedule',
            compact('doctors', 'patients')
        );
    }

    public function store(Request $request)
    {
        if (! in_array($request->user()?->role, ['admin', 'supervisor'], true)) {
            abort(403, 'Unauthorized');
        }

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