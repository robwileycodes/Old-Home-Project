<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class PatientInfoController extends Controller
{
    private function authorizeAdminOrSupervisor(Request $request): void
    {
        $role = $request->user()?->role;

        if (! in_array($role, ['admin', 'supervisor'], true)) {
            abort(403, 'Unauthorized');
        }
    }

    public function index(Request $request)
    {
        $this->authorizeAdminOrSupervisor($request);

        return view('patient-info');
    }

    public function lookup(Request $request, int $id)
    {
        $this->authorizeAdminOrSupervisor($request);

        $patientUser = User::where('id', $id)
            ->where('role', 'patient')
            ->where('approval_status', 'approved')
            ->first();

        if (! $patientUser) {
            return response()->json([
                'found' => false,
                'name' => '',
                'group' => '',
                'admission_date' => '',
            ]);
        }

        $displayName = $patientUser->name ?: trim(($patientUser->first_name ?? '') . ' ' . ($patientUser->last_name ?? ''));
        $patientRecord = Patient::where('user_id', $patientUser->id)->first();

        $admissionDate = $patientRecord?->admission_date
            ? Carbon::parse($patientRecord->admission_date)->format('Y-m-d')
            : '';

        return response()->json([
            'found' => true,
            'name' => $displayName,
            'group' => $patientRecord?->group ?? '',
            'admission_date' => $admissionDate,
        ]);
    }

    public function store(Request $request)
    {
        $this->authorizeAdminOrSupervisor($request);

        $validated = $request->validate([
            'patient_id' => ['required', 'integer'],
            'group' => ['required', 'string', 'max:255'],
            'admission_date' => ['required', 'date'],
        ]);

        $patientUser = User::where('id', $validated['patient_id'])
            ->where('role', 'patient')
            ->where('approval_status', 'approved')
            ->first();

        if (! $patientUser) {
            return back()
                ->withErrors(['patient_id' => 'No approved patient found with that ID.'])
                ->withInput();
        }

        Patient::updateOrCreate(
            ['user_id' => $patientUser->id],
            [
                'group' => $validated['group'],
                'admission_date' => $validated['admission_date'],
            ]
        );

        return redirect()
            ->route('patient-info.index')
            ->with('status', 'Additional patient information saved.');
    }
}