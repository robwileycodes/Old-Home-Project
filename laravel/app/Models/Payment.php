<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'patient_id',
        'total_due',
        'last_updated_date',
    ];

    protected $casts = [
        'total_due' => 'decimal:2',
        'last_updated_date' => 'date',
    ];

    public function patient()
    {
        return $this->belongsTo(HealthcareUser::class, 'patient_id');
    }
}