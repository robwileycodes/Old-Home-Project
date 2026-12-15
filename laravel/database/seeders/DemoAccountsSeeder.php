<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DemoAccountsSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        $password = Hash::make('password');

        // Staff & Family Member Accounts
        $staff = [
            [
                'first_name' => 'Alice',
                'last_name' => 'Admin',
                'name' => 'Alice Admin',
                'email' => 'admin1@admin.com',
                'role' => 'admin',
                'approval_status' => 'approved',
                'phone' => '555-0101',
                'date_of_birth' => '1980-04-12',
                'family_code' => null,
                'relation_to_emergency_contact' => null,
                'emergency_contact' => null,
            ],
            [
                'first_name' => 'Sam',
                'last_name' => 'Supervisor',
                'name' => 'Sam Supervisor',
                'email' => 'supervisor1@supervisor.com',
                'role' => 'supervisor',
                'approval_status' => 'approved',
                'phone' => '555-0102',
                'date_of_birth' => '1978-09-22',
                'family_code' => null,
                'relation_to_emergency_contact' => null,
                'emergency_contact' => null,
            ],
            [
                'first_name' => 'Derek',
                'last_name' => 'Doctor',
                'name' => 'Dr. Derek House',
                'email' => 'doctor1@doctor.com',
                'role' => 'doctor',
                'approval_status' => 'approved',
                'phone' => '555-0103',
                'date_of_birth' => '1975-06-15',
                'family_code' => null,
                'relation_to_emergency_contact' => null,
                'emergency_contact' => null,
            ],
            [
                'first_name' => 'Carla',
                'last_name' => 'Caregiver',
                'name' => 'Carla Caregiver',
                'email' => 'caregiver1@caregiver.com',
                'role' => 'caregiver',
                'approval_status' => 'approved',
                'phone' => '555-0104',
                'date_of_birth' => '1992-11-03',
                'family_code' => null,
                'relation_to_emergency_contact' => null,
                'emergency_contact' => null,
            ],
            [
                'first_name' => 'Frank',
                'last_name' => 'Miller',
                'name' => 'Frank Miller',
                'email' => 'family_member1@family_member.com',
                'role' => 'family_member',
                'approval_status' => 'approved',
                'phone' => '555-0105',
                'date_of_birth' => '1968-02-19',
                'family_code' => 'FAM100',
                'relation_to_emergency_contact' => null,
                'emergency_contact' => null,
            ],
        ];

        foreach ($staff as $account) {
            DB::table('healthcare_users')->updateOrInsert(
                ['email' => $account['email']],
                array_merge($account, [
                    'password' => $password,
                    'created_at' => $now,
                    'updated_at' => $now,
                ])
            );
        }

        // Patient Accounts (with matching `patients` records)
        $patients = [
            [
                'first_name' => 'Eleanor',
                'last_name' => 'Miller',
                'name' => 'Eleanor Miller',
                'email' => 'patient1@patient.com',
                'approval_status' => 'approved',
                'phone' => '555-0201',
                'date_of_birth' => '1942-03-14',
                'family_code' => 'FAM100',
                'relation_to_emergency_contact' => 'Son - Frank Miller',
                'emergency_contact' => '555-0105',
                'group' => 'A',
                'admission_date' => '2025-09-10',
            ],
            [
                'first_name' => 'Arthur',
                'last_name' => 'Pendelton',
                'name' => 'Arthur Pendelton',
                'email' => 'patient2@patient.com',
                'approval_status' => 'approved',
                'phone' => '555-0202',
                'date_of_birth' => '1939-08-27',
                'family_code' => 'FAM200',
                'relation_to_emergency_contact' => 'Daughter - Sarah Pendelton',
                'emergency_contact' => '555-0299',
                'group' => 'B',
                'admission_date' => '2026-01-18',
            ],
            [
                'first_name' => 'Margaret',
                'last_name' => 'Chen',
                'name' => 'Margaret Chen',
                'email' => 'patient3@patient.com',
                'approval_status' => 'approved',
                'phone' => '555-0203',
                'date_of_birth' => '1946-12-05',
                'family_code' => 'FAM300',
                'relation_to_emergency_contact' => 'Nephew - David Chen',
                'emergency_contact' => '555-0388',
                'group' => 'A',
                'admission_date' => '2026-05-02',
            ],
            [
                'first_name' => 'Walter',
                'last_name' => 'Brooks',
                'name' => 'Walter Brooks',
                'email' => 'patient4@patient.com',
                'approval_status' => 'pending',
                'phone' => '555-0204',
                'date_of_birth' => '1944-07-19',
                'family_code' => 'FAM400',
                'relation_to_emergency_contact' => 'Wife - Evelyn Brooks',
                'emergency_contact' => '555-0477',
                'group' => null,
                'admission_date' => null,
            ],
        ];

        foreach ($patients as $patient) {
            $group = $patient['group'];
            $admissionDate = $patient['admission_date'];
            unset($patient['group'], $patient['admission_date']);

            DB::table('healthcare_users')->updateOrInsert(
                ['email' => $patient['email']],
                array_merge($patient, [
                    'role' => 'patient',
                    'password' => $password,
                    'created_at' => $now,
                    'updated_at' => $now,
                ])
            );

            $userId = DB::table('healthcare_users')
                ->where('email', $patient['email'])
                ->value('id');

            if ($userId && $group !== null && $admissionDate !== null) {
                DB::table('patients')->updateOrInsert(
                    ['user_id' => $userId],
                    [
                        'group' => $group,
                        'admission_date' => $admissionDate,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]
                );
            }
        }
    }
}