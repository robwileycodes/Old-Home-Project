<?php

namespace App\Http\Controllers;

use App\Models\PatientLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CaregiverHomeController extends Controller
{
    public function index()
    {
        $patients = DB::table('healthcare_users as u')
            ->leftJoin('patients as p', 'p.user_id', '=', 'u.id')
            ->where('u.role', 'patient')
            ->where('u.approval_status', 'approved')
            ->orderBy('u.last_name')
            ->orderBy('u.first_name')
            ->select([
                'u.id',
                'u.name',
                'u.first_name',
                'u.last_name',
            ])
            ->get()
            ->map(function ($row) {
                $fullName = trim(($row->first_name ?? '') . ' ' . ($row->last_name ?? ''));

                return (object) [
                    'id' => $row->id,
                    'first_name' => $row->first_name,
                    'last_name' => $row->last_name,
                    'full_name' => $fullName !== '' ? $fullName : ($row->name ?? ''),
                ];
            });

        $today = now()->toDateString();

        return view('caregiver-home', compact('patients', 'today'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id' => ['required', 'integer', 'exists:healthcare_users,id'],
            'log_date' => ['required', 'date'],
        ]);

        $morningMed = $request->boolean('morning_medicine');
        $afternoonMed = $request->boolean('afternoon_medicine');
        $nightMed = $request->boolean('night_medicine');

        $breakfast = $request->boolean('breakfast');
        $lunch = $request->boolean('lunch');
        $dinner = $request->boolean('dinner');

        $anyMedicine = $morningMed || $afternoonMed || $nightMed;
        $anyMeal = $breakfast || $lunch || $dinner;

        PatientLog::updateOrCreate(
            [
                'patient_id' => $validated['patient_id'],
                'log_date' => $validated['log_date'],
            ],
            [
                'morning_medicine' => $morningMed,
                'afternoon_medicine' => $afternoonMed,
                'night_medicine' => $nightMed,
                'breakfast' => $breakfast,
                'lunch' => $lunch,
                'dinner' => $dinner,
                'medicine_taken' => $anyMedicine,
                'meal_completed' => $anyMeal,
                'medicine_name' => $request->input('medicine_name') ?: 'Daily Medication',
                'meal_type' => $dinner ? 'dinner' : ($lunch ? 'lunch' : 'breakfast'),
            ]
        );

        return redirect()
            ->route('caregiver.home')
            ->with('success', 'Care log saved for patient.');
    }
}