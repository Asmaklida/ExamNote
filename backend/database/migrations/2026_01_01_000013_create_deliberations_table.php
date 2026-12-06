<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('deliberations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('session_deliberation_id')->constrained('sessions_deliberation')->restrictOnDelete();
            $table->foreignId('etudiant_id')->constrained()->restrictOnDelete();
            $table->decimal('moyenne_generale', 6, 3)->nullable();
            $table->string('decision_proposee', 30)->nullable();
            $table->string('decision_finale', 30)->nullable();
            $table->text('observation')->nullable();
            $table->text('justification')->nullable();
            $table->foreignId('validated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('validated_at')->nullable();
            // Copie figée des moyennes et décisions pour l'historique académique.
            $table->json('resultat_snapshot')->nullable();
            $table->timestamps();

            $table->unique(['session_deliberation_id', 'etudiant_id'], 'deliberations_unique');
            $table->index(['session_deliberation_id', 'decision_finale']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('deliberations');
    }
};
