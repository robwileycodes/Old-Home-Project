<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class DoctorPatientController extends Controller
{
    public function index()
    {
        $patients = DB::table('healthcare_users')
            ->where('role', 'patient')
            ->get();

        $appointments = DB::table('appointments')
            ->get();

        return view(
            'doctor-patients',
            compact(
                'patients',
                'appointments'
            )
        );
    }
}