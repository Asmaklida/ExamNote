<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sessions_deliberation', function (Blueprint $table) {
            $table->id();
            $table->foreignId('filiere_id')->constrained()->restrictOnDelete();
            $table->foreignId('semestre_id')->constrained()->restrictOnDelete();
            $table->foreignId('annee_universitaire_id')->constrained('annees_universitaires')->restrictOnDelete();
            $table->date('date_deliberation');
            $table->enum('statut', ['brouillon', 'en_cours', 'valide', 'publie'])->default('brouillon');
            $table->timestamp('published_at')->nullable();
            $table->foreignId('publie_par')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['filiere_id', 'semestre_id', 'annee_universitaire_id'], 'sessions_scope_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sessions_deliberation');
    }
};
