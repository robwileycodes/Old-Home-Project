<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CaregiverHomeController extends Controller
{
    public function index()
    {
        $patients = [];

        return view('caregiver-home', compact('patients'));
    }
}