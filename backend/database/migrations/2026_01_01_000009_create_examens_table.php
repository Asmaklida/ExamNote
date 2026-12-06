<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('examens', function (Blueprint $table) {
            $table->id();
            $table->foreignId('affectation_id')->constrained()->restrictOnDelete();
            $table->date('date_examen');
            $table->time('heure_debut')->nullable();
            $table->unsignedSmallInteger('duree')->nullable()->comment('Durée en minutes');
            $table->string('salle', 50)->nullable();
            $table->enum('type', ['devoir', 'examen', 'rattrapage'])->default('examen');
            $table->enum('session', ['normale', 'rattrapage'])->default('normale');
            $table->decimal('coefficient', 5, 2)->default(1);
            $table->enum('statut', ['programme', 'en_cours', 'termine', 'archive'])->default('programme');
            $table->timestamps();

            $table->index(['date_examen', 'statut']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('examens');
    }
};
