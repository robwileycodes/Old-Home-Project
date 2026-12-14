<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PatientLog extends Model
{
    protected $fillable = [
        'patient_id',
        'log_date',
        'medicine_name',
        'dosage',
        'medicine_time',
        'medicine_taken',
        'meal_type',
        'meal_completed',
        'notes',
    ];
}