<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use App\Models\Note;
use App\Models\Evaluation;
use App\Models\Bulletin;
use App\Policies\NotePolicy;
use App\Policies\EvaluationPolicy;
use App\Policies\BulletinPolicy;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        Note::class => NotePolicy::class,
        Evaluation::class => EvaluationPolicy::class,
        Bulletin::class => BulletinPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();
    }
}