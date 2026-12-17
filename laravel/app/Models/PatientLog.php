<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PatientLog extends Model
{
    protected $fillable = [
        'patient_id',
        'log_date',
        'morning_medicine',
        'afternoon_medicine',
        'night_medicine',
        'breakfast',
        'lunch',
        'dinner',
        'medicine_name',
        'dosage',
        'medicine_time',
        'medicine_taken',
        'meal_type',
        'meal_completed',
        'notes',
    ];

    protected $casts = [
        'morning_medicine' => 'boolean',
        'afternoon_medicine' => 'boolean',
        'night_medicine' => 'boolean',
        'breakfast' => 'boolean',
        'lunch' => 'boolean',
        'dinner' => 'boolean',
        'medicine_taken' => 'boolean',
        'meal_completed' => 'boolean',
    ];
}