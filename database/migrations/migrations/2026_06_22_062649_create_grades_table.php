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
        Schema::create('grades', function (Blueprint $table) {

            $table->id();

            $table->foreignId('enrollment_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->decimal('midterm_score', 5, 2)
                ->default(0);

            $table->decimal('final_score', 5, 2)
                ->default(0);

            $table->decimal('total_score', 5, 2)
                ->default(0);

            $table->string('letter_grade')
                ->nullable();

            $table->decimal('gpa_point', 3, 2)
                ->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('grades');
    }
};
