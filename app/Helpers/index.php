<?php
namespace App\Helpers;

use Illuminate\Database\Schema\Blueprint;

if (! function_exists('make_columns')) {
    function make_columns(Blueprint $table, callable $callback, array $names = []): void
    {
        $table->id();
        if ($names) {
            foreach ($names as $name) {
                $table->string($name);
            }
        }
        $callback();

        $table->timestamps();
        $table->softDeletes();
    }
}
