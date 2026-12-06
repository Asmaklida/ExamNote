<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('affectations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('enseignant_id')->constrained()->restrictOnDelete();
            $table->foreignId('module_id')->constrained()->restrictOnDelete();
            $table->foreignId('annee_universitaire_id')->constrained('annees_universitaires')->restrictOnDelete();
            $table->timestamps();

            $table->unique(['enseignant_id', 'module_id', 'annee_universitaire_id'], 'affectations_unique');
            $table->index(['module_id', 'annee_universitaire_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('affectations');
    }
};
