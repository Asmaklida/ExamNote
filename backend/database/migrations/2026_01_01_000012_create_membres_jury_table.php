<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('membres_jury', function (Blueprint $table) {
            $table->id();
            $table->foreignId('session_deliberation_id')->constrained('sessions_deliberation')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->timestamps();

            $table->unique(['session_deliberation_id', 'user_id'], 'membres_jury_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('membres_jury');
    }
};
