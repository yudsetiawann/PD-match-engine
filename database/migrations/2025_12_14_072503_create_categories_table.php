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
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Contoh: "Usia Dini 1 - A - Putera"
            $table->string('age_group'); // Usia Dini 1, SLTP, dll
            $table->string('class'); // A, B, C...
            $table->enum('gender', ['male', 'female']);
            $table->enum('status', ['open', 'active', 'finished'])->default('open');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
