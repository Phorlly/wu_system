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
        Schema::create('subjects', function (Blueprint $table) {

            $table->id();

            $table->foreignId('major_id')
                ->constrained()
                ->restrictOnDelete();

            $table->string('code')->unique();

            $table->string('name');

            $table->unsignedTinyInteger('credit');

            $table->unsignedTinyInteger('year_level');

            $table->unsignedTinyInteger('semester_no');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subjects');
    }
};
