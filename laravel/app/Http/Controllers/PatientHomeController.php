<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PatientHomeController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if (! $user || $user->role !== 'patient') {
            abort(403, 'Unauthorized');
        }

        $selectedDate = $request->input('date', date('Y-m-d'));

        $patientName = trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? ''))
            ?: ($user->name ?? "Patient #{$user->id}");

        $appointment = DB::table('appointments')
            ->where('patient_id', $user->id)
            ->whereDate('appointment_date', $selectedDate)
            ->where('status', '!=', 'cancelled')
            ->orderBy('appointment_date')
            ->first();

        $patient = [
            'patient_id' => $user->id,
            'patient_name' => $patientName,
            'date' => $selectedDate,
            'doctor_name' => $appointment->doctor_name ?? 'Not Assigned',
            'appointment' => $appointment
                ? ($appointment->appointment_date . ' (' . ucfirst($appointment->status) . ')')
                : 'None',
            'caregiver_name' => 'Not Assigned',
            'morning_medicine' => 'None',
            'afternoon_medicine' => 'None',
            'night_medicine' => 'None',
            'breakfast' => 'Not Recorded',
            'lunch' => 'Not Recorded',
            'dinner' => 'Not Recorded',
        ];

        return view('patient_home', compact('patient'));
    }
}