<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PatientHomeController extends Controller
{
    public function index()
    {
        $patient = [
            'patient_id' => '',
            'patient_name' => '',
            'date' => date('Y-m-d'),
            'doctor_name' => '',
            'appointment' => '',
            'caregiver_name' => '',
            'morning_medicine' => '',
            'afternoon_medicine' => '',
            'night_medicine' => '',
            'breakfast' => '',
            'lunch' => '',
            'dinner' => ''
        ];

        return view('patient_home', compact('patient'));
    }
}