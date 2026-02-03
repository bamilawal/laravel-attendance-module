<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendance_records', function (Blueprint $table) {
            $table->id();

            // Polymorphic: Student / Staff
            $table->unsignedBigInteger('attendable_id');
            $table->string('attendable_type');

            // Academic structure
            $table->unsignedBigInteger('class_id')->nullable();
            $table->unsignedBigInteger('subject_id')->nullable();
            $table->unsignedBigInteger('session_id');
            $table->unsignedBigInteger('term_id')->nullable();

            // Attendance data
            $table->date('date');
            $table->string('status', 20);
            $table->string('period', 20)->default('morning');
            $table->unsignedBigInteger('marked_by');
            $table->text('remarks')->nullable();

            $table->timestamps();

            /* ---------------------------------------------------------
             | Indexes (performance)
             | ---------------------------------------------------------
             */
            $table->index(['attendable_id', 'attendable_type']);
            $table->index(['class_id']);
            $table->index(['subject_id']);
            $table->index(['session_id', 'term_id']);
            $table->index(['date']);
            $table->index(['status']);

            /* ---------------------------------------------------------
             | Composite Unique Constraint (anti-duplicate)
             | ---------------------------------------------------------
             */
            $table->unique([
                'attendable_id',
                'attendable_type',
                'class_id',
                'subject_id',
                'session_id',
                'term_id',
                'date',
                'period',
            ], 'attendance_unique_per_day_period');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendance_records');
    }
};
