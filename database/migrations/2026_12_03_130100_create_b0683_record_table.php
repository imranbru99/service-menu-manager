<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0683_record', function (Blueprint $table) {
            $table->id();
            $table->string('dish_name');
            $table->string('course_name');
            $table->string('allergen_note');
            $table->text('recipe_note')->nullable();
            $table->dateTime('window_start')->nullable();
            $table->string('external_ref');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0683_record');
    }
};
