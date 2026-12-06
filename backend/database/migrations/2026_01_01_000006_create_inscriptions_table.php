<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inscriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('etudiant_id')->constrained()->restrictOnDelete();
            $table->foreignId('filiere_id')->constrained()->restrictOnDelete();
            $table->foreignId('annee_universitaire_id')->constrained('annees_universitaires')->restrictOnDelete();
            $table->foreignId('semestre_id')->constrained()->restrictOnDelete();
            $table->timestamps();

            // Un étudiant ne s'inscrit qu'une fois par filière/année/semestre.
            $table->unique(
                ['etudiant_id', 'filiere_id', 'annee_universitaire_id', 'semestre_id'],
                'inscriptions_unique'
            );
            $table->index(['filiere_id', 'semestre_id', 'annee_universitaire_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inscriptions');
    }
};
