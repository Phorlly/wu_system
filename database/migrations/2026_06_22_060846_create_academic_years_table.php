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
        Schema::create('academic_years', fn(Blueprint $table) => make_columns($table, function () use ($table) {
            $table->date('start_date');
            $table->date('end_date');

            $table->boolean('is_active')
                ->default(false);
        }, ['name']));
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('academic_years');
    }
};
