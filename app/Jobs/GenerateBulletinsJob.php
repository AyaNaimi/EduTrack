<?php

namespace App\Jobs;

use App\Models\Bulletin;
use App\Models\Eleve;
use App\Models\AnneeScolaire;
use App\Models\Evaluation;
use App\Services\CacheService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class GenerateBulletinsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 3;
    public $timeout = 300;
    public $backoff = 60;

    protected int $eleveId;
    protected int $anneeScolaireId;
    protected ?int $bulletinId;
    protected string $jobId;

    /**
     * Create a new job instance.
     */
    public function __construct(int $eleveId, int $anneeScolaireId, ?int $bulletinId = null)
    {
        $this->eleveId = $eleveId;
        $this->anneeScolaireId = $anneeScolaireId;
        $this->bulletinId = $bulletinId;
        $this->jobId = uniqid('bulletin_', true);
    }

    /**
     * Get a unique identifier for this job.
     */
    public function uniqueId(): string
    {
        return $this->jobId;
    }

    /**
     * Get the tags that should be assigned to the job.
     */
    public function tags(): array
    {
        return ['bulletin', 'generate', "eleve:{$this->eleveId}"];
    }

    /**
     * Execute the job.
     */
    public function handle(CacheService $cacheService): void
    {
        $startTime = microtime(true);

        try {
            Log::info("Starting bulletin generation job", [
                'eleve_id' => $this->eleveId,
                'annee_scolaire_id' => $this->anneeScolaireId,
                'job_id' => $this->jobId
            ]);

            // Check if job is already processed
            if ($this->bulletinId && CacheService::has("bulletin_processed_{$this->bulletinId}")) {
                Log::info("Bulletin already processed, skipping", ['bulletin_id' => $this->bulletinId]);
                return;
            }

            // Lock the job to prevent duplicate processing
            $lockKey = "bulletin_lock_{$this->eleveId}_{$this->anneeScolaireId}";
            if (!CacheService::acquireLock($lockKey, 300)) {
                Log::warning("Could not acquire lock for bulletin generation", [
                    'eleve_id' => $this->eleveId,
                    'annee_scolaire_id' => $this->anneeScolaireId
                ]);
                return;
            }

            DB::beginTransaction();

            try {
                // Calculate statistics for the student
                $stats = $this->calculateStudentStatistics();

                // Create or update the bulletin
                $bulletin = $this->createOrUpdateBulletin($stats);

                // Store result in cache
                CacheService::set("bulletin_result_{$bulletin->id}", $stats, 3600);
                CacheService::set("bulletin_processed_{$bulletin->id}", true, 3600);

                DB::commit();

                $duration = round(microtime(true) - $startTime, 2);
                Log::info("Bulletin generation completed", [
                    'bulletin_id' => $bulletin->id,
                    'duration' => $duration . 's'
                ]);

            } catch (\Exception $e) {
                DB::rollBack();
                CacheService::releaseLock($lockKey);
                throw $e;
            }

        } catch (\Exception $e) {
            Log::error("Bulletin generation job failed", [
                'eleve_id' => $this->eleveId,
                'annee_scolaire_id' => $this->anneeScolaireId,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }

    /**
     * Calculate student statistics for the bulletin.
     */
    protected function calculateStudentStatistics(): array
    {
        $eleve = Eleve::with(['classe'])->findOrFail($this->eleveId);
        $anneeScolaire = AnneeScolaire::findOrFail($this->anneeScolaireId);

        // Get evaluations for this student's class and academic year
        $evaluations = Evaluation::where('classe_id', $eleve->classe_id)
            ->where('annee_scolaire_id', $this->anneeScolaireId)
            ->with('matiere')
            ->get();

        // Get student's notes for these evaluations
        $notes = DB::table('notes')
            ->where('eleve_id', $this->eleveId)
            ->whereIn('evaluation_id', $evaluations->pluck('id'))
            ->get();

        // Group by subject
        $matiereStats = [];
        foreach ($evaluations as $evaluation) {
            $matiereId = $evaluation->matiere_id;
            $matiereName = $evaluation->matiere->nom;

            if (!isset($matiereStats[$matiereId])) {
                $matiereStats[$matiereId] = [
                    'matiere_id' => $matiereId,
                    'matiere_nom' => $matiereName,
                    'notes' => [],
                    'coefficients' => [],
                    'total_coefficient' => 0,
                    'total_note_ponderee' => 0,
                ];
            }

            $eleveNote = $notes->where('evaluation_id', $evaluation->id)->first();
            if ($eleveNote && $eleveNote->note !== null) {
                $matiereStats[$matiereId]['notes'][] = $eleveNote->note;
                $matiereStats[$matiereId]['coefficients'][] = $evaluation->coefficient;
                $matiereStats[$matiereId]['total_coefficient'] += $evaluation->coefficient;
                $matiereStats[$matiereId]['total_note_ponderee'] += $eleveNote->note * $evaluation->coefficient;
            }
        }

        // Calculate averages
        $result = [];
        foreach ($matiereStats as $stat) {
            $stat['moyenne'] = $stat['total_coefficient'] > 0
                ? round($stat['total_note_ponderee'] / $stat['total_coefficient'], 2)
                : 0;
            unset($stat['notes'], $stat['coefficients'], $stat['total_note_ponderee']);
            $result[] = $stat;
        }

        // Calculate overall average
        $totalCoefficient = array_sum(array_column($result, 'total_coefficient'));
        $overallAverage = $totalCoefficient > 0
            ? round(array_sum(array_map(fn($s) => $s['moyenne'] * $s['total_coefficient'], $result)) / $totalCoefficient, 2)
            : 0;

        return [
            'eleve_id' => $this->eleveId,
            'annee_scolaire_id' => $this->anneeScolaireId,
            'periode' => $anneeScolaire->periode ?? 'annuel',
            'matieres' => $result,
            'total_coefficient' => $totalCoefficient,
            'moyenne_generale' => $overallAverage,
            'ranking' => $this->calculateRanking($overallAverage),
        ];
    }

    /**
     * Calculate student ranking.
     */
    protected function calculateRanking(float $average): int
    {
        $higherScores = DB::table('bulletins')
            ->where('annee_scolaire_id', $this->anneeScolaireId)
            ->where('moyenne_generale', '>', $average)
            ->distinct('eleve_id')
            ->count('eleve_id');

        return $higherScores + 1;
    }

    /**
     * Create or update the bulletin.
     */
    protected function createOrUpdateBulletin(array $stats): Bulletin
    {
        $data = [
            'eleve_id' => $stats['eleve_id'],
            'annee_scolaire_id' => $stats['annee_scolaire_id'],
            'periode' => $stats['periode'],
            'moyenne_generale' => $stats['moyenne_generale'],
            'total_coefficient' => $stats['total_coefficient'],
            'ranking' => $stats['ranking'],
            'matieres_data' => json_encode($stats['matieres']),
        ];

        if ($this->bulletinId) {
            return Bulletin::where('id', $this->bulletinId)->updateOrCreate(
                ['id' => $this->bulletinId],
                $data
            );
        }

        return Bulletin::create($data);
    }

    /**
     * Handle a job failure.
     */
    public function failed(\Throwable $exception): void
    {
        Log::error("Bulletin generation job permanently failed", [
            'eleve_id' => $this->eleveId,
            'annee_scolaire_id' => $this->anneeScolaireId,
            'error' => $exception->getMessage(),
        ]);

        // Notify admin or take corrective action
        // event(new BulletinGenerationFailed($this->eleveId, $exception));
    }
}
