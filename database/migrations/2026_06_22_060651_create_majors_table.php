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
        Schema::create('majors', fn(Blueprint $table) => make_columns($table, function () use ($table) {
            $table->foreignId('faculty_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('code')->unique();
        }, ['name_kh', 'name_en']));
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('majors');
    }
};
