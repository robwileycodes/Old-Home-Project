<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('healthcare_users', function (Blueprint $table) {
            if (!Schema::hasColumn('healthcare_users', 'name')) {
                $table->string('name')->nullable()->after('id');
            }
            if (!Schema::hasColumn('healthcare_users', 'phone')) {
                $table->string('phone', 25)->nullable()->after('email');
            }
            if (!Schema::hasColumn('healthcare_users', 'date_of_birth')) {
                $table->date('date_of_birth')->nullable()->after('phone');
            }
            if (!Schema::hasColumn('healthcare_users', 'family_code')) {
                $table->string('family_code')->nullable()->after('role');
            }
            if (!Schema::hasColumn('healthcare_users', 'relation_to_emergency_contact')) {
                $table->string('relation_to_emergency_contact')->nullable()->after('family_code');
            }
            if (!Schema::hasColumn('healthcare_users', 'emergency_contact')) {
                $table->string('emergency_contact')->nullable()->after('relation_to_emergency_contact');
            }
        });

        // If using MySQL/MariaDB and role is an ENUM without 'family', update the enum values:
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE healthcare_users MODIFY COLUMN role ENUM('admin','supervisor','doctor','caregiver','patient','family','family_member') NOT NULL");
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE healthcare_users MODIFY COLUMN role ENUM('admin','supervisor','doctor','caregiver','patient','family_member') NOT NULL");
        }

        Schema::table('healthcare_users', function (Blueprint $table) {
            $cols = [
                'name',
                'phone',
                'date_of_birth',
                'family_code',
                'relation_to_emergency_contact',
                'emergency_contact',
            ];

            $existing = array_values(array_filter($cols, fn ($c) => Schema::hasColumn('healthcare_users', $c)));
            if (!empty($existing)) {
                $table->dropColumn($existing);
            }
        });
    }
};