<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('etudiant_id')->constrained()->restrictOnDelete();
            $table->foreignId('examen_id')->constrained()->restrictOnDelete();
            $table->decimal('valeur', 5, 2)->nullable();
            $table->boolean('absence')->default(false);
            $table->text('commentaire')->nullable();
            $table->enum('statut', ['brouillon', 'valide'])->default('brouillon');
            $table->timestamp('validated_at')->nullable();
            $table->foreignId('validated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('saisie_par')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            // Une seule note par étudiant et par examen.
            $table->unique(['etudiant_id', 'examen_id'], 'notes_unique');
            $table->index(['examen_id', 'statut']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notes');
    }
};
