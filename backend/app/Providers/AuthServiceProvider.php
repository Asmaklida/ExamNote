<?php

namespace App\Providers;

// use Illuminate\Support\Facades\Gate;
use App\Models\Deliberation;
use App\Models\Note;
use App\Models\SessionDeliberation;
use App\Policies\DeliberationPolicy;
use App\Policies\NotePolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /** Autorizations centralisées : notes et décisions du jury. */
    protected $policies = [
        Note::class => NotePolicy::class,
        Deliberation::class => DeliberationPolicy::class,
        SessionDeliberation::class => DeliberationPolicy::class,
    ];

    public function boot(): void
    {
        //
    }
}
