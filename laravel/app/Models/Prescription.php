<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prescription extends Model
{
    protected $fillable = [
        'patient_id',
        'appointment_link',
        'doctor_notes',
        'medication_name',
        'dosage',
        'frequency',
        'duration_days'
    ];
}