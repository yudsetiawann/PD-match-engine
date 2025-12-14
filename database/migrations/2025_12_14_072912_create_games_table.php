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
        Schema::create('games', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();

            $table->integer('round_number');
            $table->integer('match_number');

            // Peserta
            $table->foreignId('participant_1_id')->nullable()->constrained('participants')->nullOnDelete();
            $table->foreignId('participant_2_id')->nullable()->constrained('participants')->nullOnDelete();
            $table->foreignId('winner_id')->nullable()->constrained('participants')->nullOnDelete();

            // Logic Lanjut Babak (Self Reference ke tabel games)
            $table->foreignId('next_game_id')->nullable()->constrained('games')->nullOnDelete();
            $table->integer('next_game_slot')->nullable();

            $table->boolean('is_bye')->default(false);
            $table->enum('status', ['scheduled', 'ongoing', 'completed'])->default('scheduled');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('games');
    }
};
