<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SessionDeliberation extends Model
{
    use HasFactory;

    protected $table = 'sessions_deliberation';

    protected $fillable = [
        'filiere_id', 'semestre_id', 'annee_universitaire_id',
        'date_deliberation', 'statut', 'published_at', 'publie_par',
    ];

    protected $casts = [
        'date_deliberation' => 'date',
        'published_at' => 'datetime',
    ];

    public function filiere(): BelongsTo
    {
        return $this->belongsTo(Filiere::class);
    }

    public function semestre(): BelongsTo
    {
        return $this->belongsTo(Semestre::class);
    }

    public function anneeUniversitaire(): BelongsTo
    {
        return $this->belongsTo(AnneeUniversitaire::class);
    }

    public function membres(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'membres_jury', 'session_deliberation_id', 'user_id')
            ->withTimestamps();
    }

    public function deliberations(): HasMany
    {
        return $this->hasMany(Deliberation::class);
    }

    public function getEstPublieeAttribute(): bool
    {
        return $this->statut === 'publie' && $this->published_at !== null;
    }
}
