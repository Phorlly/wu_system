<?php

use function App\Helpers\make_columns;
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
        Schema::create('campuses', fn(Blueprint $table) => make_columns($table, function () use ($table) {
            $table->string('code')->unique();
        }, ['name_kh', 'name_en']));
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('campuses');
    }
};
