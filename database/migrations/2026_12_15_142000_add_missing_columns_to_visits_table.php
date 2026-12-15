<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('visits', function (Blueprint $table) {
            if (! Schema::hasColumn('visits', 'patient_id')) {
                $table->foreignId('patient_id')->nullable()
                    ->constrained('patients')->restrictOnDelete();
            }

            if (! Schema::hasColumn('visits', 'doctor_id')) {
                $table->foreignId('doctor_id')->nullable()
                    ->constrained('users')->restrictOnDelete();
            }

            if (! Schema::hasColumn('visits', 'visit_date')) {
                $table->date('visit_date')->nullable();
            }

            foreach (['subjective', 'objective', 'assessment', 'plan'] as $field) {
                if (! Schema::hasColumn('visits', $field)) {
                    $table->text($field)->nullable();
                }
            }

            if (! Schema::hasColumn('visits', 'completed_at')) {
                $table->timestamp('completed_at')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('visits', function (Blueprint $table) {
            $table->dropForeign(['patient_id']);
            $table->dropForeign(['doctor_id']);
            $table->dropColumn([
                'patient_id',
                'doctor_id',
                'visit_date',
                'subjective',
                'objective',
                'assessment',
                'plan',
                'completed_at',
            ]);
        });
    }
};