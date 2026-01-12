<?php

namespace App\Jobs;

use App\Models\Eleve;
use App\Models\AnneeScolaire;
use Illuminate\Bus\Batchable;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

class GenerateAllBulletinsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, Batchable;

    protected int $anneeScolaireId;
    protected ?int $classeId;
    protected bool $replaceExisting;

    /**
     * Create a new job instance.
     */
    public function __construct(int $anneeScolaireId, ?int $classeId = null, bool $replaceExisting = false)
    {
        $this->anneeScolaireId = $anneeScolaireId;
        $this->classeId = $classeId;
        $this->replaceExisting = $replaceExisting;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $startTime = microtime(true);

        Log::info("Starting batch bulletin generation", [
            'annee_scolaire_id' => $this->anneeScolaireId,
            'classe_id' => $this->classeId,
            'replace_existing' => $this->replaceExisting
        ]);

        // Build query for students
        $eleveQuery = Eleve::where('annee_scolaire_id', $this->anneeScolaireId);

        if ($this->classeId) {
            $eleveQuery->where('classe_id', $this->classeId);
        }

        if (!$this->replaceExisting) {
            $eleveQuery->whereDoesntHave('bulletins', function ($query) {
                $query->where('annee_scolaire_id', $this->anneeScolaireId);
            });
        }

        $eleves = $eleveQuery->pluck('id');

        if ($eleves->isEmpty()) {
            Log::info("No students found for bulletin generation", [
                'annee_scolaire_id' => $this->anneeScolaireId,
                'classe_id' => $this->classeId
            ]);
            return;
        }

        // Create batch of jobs
        $jobs = $eleves->map(function ($eleveId) {
            return new GenerateBulletinsJob($eleveId, $this->anneeScolaireId);
        });

        // Dispatch batch
        $batch = Bus::batch($jobs->toArray())
            ->name("GenerateBulletins-{$this->anneeScolaireId}")
            ->finally(function () use ($startTime) {
                $duration = round(microtime(true) - $startTime, 2);
                Log::info("Batch bulletin generation completed", [
                    'duration' => $duration . 's'
                ]);
            })
            ->onQueue('bulletins')
            ->dispatch();

        Log::info("Dispatched bulletin generation batch", [
            'batch_id' => $batch->id,
            'total_jobs' => $eleves->count()
        ]);
    }

    /**
     * Handle job failure.
     */
    public function failed(?Throwable $exception): void
    {
        Log::error("Batch bulletin generation failed", [
            'annee_scolaire_id' => $this->anneeScolaireId,
            'classe_id' => $this->classeId,
            'error' => $exception?->getMessage()
        ]);
    }
}
