<?php

namespace App\Http\Controllers;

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

        return view('caregiver-home', compact('patients'));
    }
}