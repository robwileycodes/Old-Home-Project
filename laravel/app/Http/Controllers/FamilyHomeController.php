<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FamilyHomeController extends Controller
{
    public function index(Request $request)
    {
        $defaultSummary = [
            'doctor_name' => 'Not Assigned',
            'appointment' => 'None',
            'caregiver_name' => 'Not Assigned',
            'morning_medicine' => 'None',
            'afternoon_medicine' => 'None',
            'night_medicine' => 'None',
            'breakfast' => 'Not Recorded',
            'lunch' => 'Not Recorded',
            'dinner' => 'Not Recorded',
        ];

        $filters = [
            'date' => $request->input('date', date('Y-m-d')),
            'family_code' => trim((string) $request->input('family_code', '')),
            'patient_id' => trim((string) $request->input('patient_id', '')),
        ];

        $hasSearch = $request->hasAny(['family_code', 'patient_id'])
            && ($filters['family_code'] !== '' || $filters['patient_id'] !== '');

        if (! $hasSearch) {
            return view('family_home', [
                'summary' => $defaultSummary,
                'filters' => $filters,
                'statusMessage' => 'Family members must enter a valid Family Code and Patient ID to view patient information.',
            ]);
        }

        $validated = $request->validate([
            'date' => ['required', 'date'],
            'family_code' => ['required', 'string', 'max:255'],
            'patient_id' => ['required', 'integer'],
        ]);

        $patient = DB::table('healthcare_users')
            ->where('id', $validated['patient_id'])
            ->where('role', 'patient')
            ->where('family_code', $validated['family_code'])
            ->first();

        if (! $patient) {
            return view('family_home', [
                'summary' => $defaultSummary,
                'filters' => $filters,
                'statusMessage' => 'No matching patient found for that Patient ID and Family Code.',
            ]);
        }

        $appointment = DB::table('appointments')
            ->where('patient_id', $patient->id)
            ->whereDate('appointment_date', $validated['date'])
            ->where('status', '!=', 'cancelled')
            ->orderBy('appointment_date')
            ->first();

        $summary = array_merge($defaultSummary, [
            'doctor_name' => $appointment->doctor_name ?? 'Not Assigned',
            'appointment' => $appointment
                ? ($appointment->appointment_date . ' (' . ucfirst($appointment->status) . ')')
                : 'None',
        ]);

        $patientName = trim(($patient->first_name ?? '') . ' ' . ($patient->last_name ?? ''))
            ?: ($patient->name ?? "Patient #{$patient->id}");

        return view('family_home', [
            'summary' => $summary,
            'filters' => $filters,
            'statusMessage' => "Showing records for {$patientName} on {$validated['date']}.",
        ]);
    }
}