<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Deliberation extends Model
{
    use HasFactory;

    protected $fillable = [
        'session_deliberation_id', 'etudiant_id', 'moyenne_generale',
        'decision_proposee', 'decision_finale', 'observation', 'justification',
        'validated_by', 'validated_at', 'resultat_snapshot',
    ];

    protected $casts = [
        'moyenne_generale' => 'float',
        'validated_at' => 'datetime',
        'resultat_snapshot' => 'array',
    ];

    public function session(): BelongsTo
    {
        return $this->belongsTo(SessionDeliberation::class, 'session_deliberation_id');
    }

    public function etudiant(): BelongsTo
    {
        return $this->belongsTo(Etudiant::class);
    }

    public function validateur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'validated_by');
    }

    public function getEstValideeAttribute(): bool
    {
        return $this->validated_at !== null;
    }
}
