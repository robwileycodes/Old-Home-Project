<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('patient_logs')) {
            Schema::create('patient_logs', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('patient_id')->nullable();
                $table->date('log_date')->nullable();
                $table->boolean('morning_medicine')->default(false);
                $table->boolean('afternoon_medicine')->default(false);
                $table->boolean('night_medicine')->default(false);
                $table->boolean('breakfast')->default(false);
                $table->boolean('lunch')->default(false);
                $table->boolean('dinner')->default(false);
                $table->boolean('medicine_taken')->default(false);
                $table->boolean('meal_completed')->default(false);
                $table->timestamps();
            });

            return;
        }

        Schema::table('patient_logs', function (Blueprint $table) {
            if (! Schema::hasColumn('patient_logs', 'patient_id')) {
                $table->unsignedBigInteger('patient_id')->nullable()->after('id');
            }
            if (! Schema::hasColumn('patient_logs', 'log_date')) {
                $table->date('log_date')->nullable()->after('patient_id');
            }
            if (! Schema::hasColumn('patient_logs', 'morning_medicine')) {
                $table->boolean('morning_medicine')->default(false);
            }
            if (! Schema::hasColumn('patient_logs', 'afternoon_medicine')) {
                $table->boolean('afternoon_medicine')->default(false);
            }
            if (! Schema::hasColumn('patient_logs', 'night_medicine')) {
                $table->boolean('night_medicine')->default(false);
            }
            if (! Schema::hasColumn('patient_logs', 'breakfast')) {
                $table->boolean('breakfast')->default(false);
            }
            if (! Schema::hasColumn('patient_logs', 'lunch')) {
                $table->boolean('lunch')->default(false);
            }
            if (! Schema::hasColumn('patient_logs', 'dinner')) {
                $table->boolean('dinner')->default(false);
            }
            if (! Schema::hasColumn('patient_logs', 'medicine_taken')) {
                $table->boolean('medicine_taken')->default(false);
            }
            if (! Schema::hasColumn('patient_logs', 'meal_completed')) {
                $table->boolean('meal_completed')->default(false);
            }
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('patient_logs')) {
            return;
        }

        $columnsToDrop = array_filter([
            'log_date',
            'morning_medicine',
            'afternoon_medicine',
            'night_medicine',
            'breakfast',
            'lunch',
            'dinner',
            'medicine_taken',
            'meal_completed',
        ], fn (string $col) => Schema::hasColumn('patient_logs', $col));

        if (! empty($columnsToDrop)) {
            Schema::table('patient_logs', function (Blueprint $table) use ($columnsToDrop) {
                $table->dropColumn($columnsToDrop);
            });
        }
    }
};
