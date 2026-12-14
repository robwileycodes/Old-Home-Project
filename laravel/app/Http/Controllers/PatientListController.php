<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class PatientListController extends Controller
{
    private function authorizeViewer(Request $request): void
    {
        $role = $request->user()?->role;

        if (! in_array($role, ['admin', 'supervisor', 'doctor', 'caregiver'], true)) {
            abort(403, 'Unauthorized');
        }
    }

    public function index(Request $request)
    {
        $this->authorizeViewer($request);

        $filters = [
            'id' => trim((string) $request->input('id', '')),
            'name' => trim((string) $request->input('name', '')),
            'age' => trim((string) $request->input('age', '')),
            'emergency_contact' => trim((string) $request->input('emergency_contact', '')),
            'emergency_contact_name' => trim((string) $request->input('emergency_contact_name', '')),
            'admission_date' => trim((string) $request->input('admission_date', '')),
        ];

        $rows = DB::table('healthcare_users as u')
            ->leftJoin('patients as p', 'p.user_id', '=', 'u.id')
            ->where('u.role', 'patient')
            ->where('u.approval_status', 'approved')
            ->when($filters['id'] !== '', function ($query) use ($filters) {
                $query->where('u.id', $filters['id']);
            })
            ->when($filters['name'] !== '', function ($query) use ($filters) {
                $term = '%' . $filters['name'] . '%';
                $query->where(function ($sub) use ($term) {
                    $sub->where('u.name', 'like', $term)
                        ->orWhere('u.first_name', 'like', $term)
                        ->orWhere('u.last_name', 'like', $term)
                        ->orWhereRaw("(COALESCE(u.first_name, '') || ' ' || COALESCE(u.last_name, '')) LIKE ?", [$term]);
                });
            })
            ->when($filters['emergency_contact'] !== '', function ($query) use ($filters) {
                $query->where('u.emergency_contact', 'like', '%' . $filters['emergency_contact'] . '%');
            })
            ->when($filters['emergency_contact_name'] !== '', function ($query) use ($filters) {
                $query->where('u.relation_to_emergency_contact', 'like', '%' . $filters['emergency_contact_name'] . '%');
            })
            ->when($filters['admission_date'] !== '', function ($query) use ($filters) {
                $query->where('p.admission_date', 'like', '%' . $filters['admission_date'] . '%');
            })
            ->orderBy('u.id')
            ->select([
                'u.id',
                'u.name',
                'u.first_name',
                'u.last_name',
                'u.date_of_birth',
                'u.emergency_contact',
                'u.relation_to_emergency_contact',
                'p.admission_date',
            ])
            ->get()
            ->map(function ($row) {
                $displayName = $row->name
                    ?: trim(($row->first_name ?? '') . ' ' . ($row->last_name ?? ''));

                $age = null;
                if (! empty($row->date_of_birth)) {
                    try {
                        $age = Carbon::parse($row->date_of_birth)->age;
                    } catch (\Throwable $e) {
                        $age = null;
                    }
                }

                return (object) [
                    'id' => $row->id,
                    'name' => $displayName !== '' ? $displayName : '—',
                    'age' => $age,
                    'emergency_contact' => $row->emergency_contact ?: '—',
                    'emergency_contact_name' => $row->relation_to_emergency_contact ?: '—',
                    'admission_date' => $row->admission_date ?: '—',
                ];
            });

        if ($filters['age'] !== '') {
            $rows = $rows->filter(function ($patient) use ($filters) {
                return $patient->age !== null && (string) $patient->age === $filters['age'];
            })->values();
        }

        return view('patients', [
            'patients' => $rows,
            'filters' => $filters,
        ]);
    }
}