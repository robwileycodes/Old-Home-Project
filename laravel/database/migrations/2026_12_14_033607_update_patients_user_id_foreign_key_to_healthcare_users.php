<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('patients') || ! Schema::hasTable('healthcare_users')) {
            return;
        }

        DB::statement('PRAGMA foreign_keys = OFF;');

        DB::transaction(function () {
            Schema::create('patients_new', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained('healthcare_users')->cascadeOnDelete();
                $table->string('group');
                $table->date('admission_date');
                $table->timestamps();
            });

            DB::statement('
                INSERT INTO patients_new (id, user_id, "group", admission_date, created_at, updated_at)
                SELECT id, user_id, "group", admission_date, created_at, updated_at
                FROM patients
            ');

            Schema::drop('patients');
            Schema::rename('patients_new', 'patients');
        });

        DB::statement('PRAGMA foreign_keys = ON;');
    }

    public function down(): void
    {
        if (! Schema::hasTable('patients') || ! Schema::hasTable('users')) {
            return;
        }

        DB::statement('PRAGMA foreign_keys = OFF;');

        DB::transaction(function () {
            Schema::create('patients_old', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->string('group');
                $table->date('admission_date');
                $table->timestamps();
            });

            DB::statement('
                INSERT INTO patients_old (id, user_id, "group", admission_date, created_at, updated_at)
                SELECT id, user_id, "group", admission_date, created_at, updated_at
                FROM patients
            ');

            Schema::drop('patients');
            Schema::rename('patients_old', 'patients');
        });

        DB::statement('PRAGMA foreign_keys = ON;');
    }
};