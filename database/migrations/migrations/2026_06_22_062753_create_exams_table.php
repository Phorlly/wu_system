<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('exams', function (Blueprint $table) {

            $table->id();

            $table->foreignId('course_offering_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->enum('exam_type', [
                'quiz',
                'midterm',
                'final',
                'retake',
            ]);

            $table->dateTime('exam_date');

            $table->string('room')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('exams');
    }
};
