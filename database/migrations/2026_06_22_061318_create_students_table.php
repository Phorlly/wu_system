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
        Schema::create('students', fn(Blueprint $table) => make_columns($table, function () use ($table) {
            $table->string('code')->unique();
            $table->text('photo')->nullable();

            $table->foreignId('major_id')
                ->constrained()
                ->restrictOnDelete();

            $table->foreignId('shift_id')
                ->constrained()
                ->restrictOnDelete();

            $table->enum('gender', ['male', 'female']);

            $table->date('dob')->nullable();

            $table->string('phone')->nullable();
            $table->string('email')->nullable();

            $table->text('address')->nullable();

            $table->enum('status', [
                'active',
                'suspended',
                'graduated',
                'dropout',
            ])->default('active');
        }, ['name_en', 'name_kh']));
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
