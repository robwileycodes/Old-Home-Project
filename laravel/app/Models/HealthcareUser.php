<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HealthcareUser extends Model
{
    protected $table = 'healthcare_users';

    protected $fillable = [
        'name',
        'first_name',
        'last_name',
        'email',
        'phone',
        'date_of_birth',
        'role',
        'family_code',
        'relation_to_emergency_contact',
        'emergency_contact',
        'approval_status',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];
}