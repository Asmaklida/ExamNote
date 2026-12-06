<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('modules', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->string('code', 30)->unique();
            $table->text('description')->nullable();
            $table->decimal('coefficient', 5, 2)->default(1);
            $table->foreignId('filiere_id')->constrained()->restrictOnDelete();
            $table->foreignId('semestre_id')->constrained()->restrictOnDelete();
            $table->timestamps();

            $table->index(['filiere_id', 'semestre_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('modules');
    }
};
