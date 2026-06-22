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
        Schema::create('semesters', fn(Blueprint $table) => make_columns($table, function () use ($table) {
            $table->foreignId('academic_year_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->tinyInteger('semester_no');

            $table->date('start_date');
            $table->date('end_date');
        }));
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('semesters');
    }
};
