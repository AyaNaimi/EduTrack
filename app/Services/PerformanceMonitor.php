<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redis;

class PerformanceMonitor
{
    protected string $prefix = 'perf:';

    /**
     * Record a metric.
     */
    public function record(string $key, mixed $value, int $ttl = 3600): void
    {
        $key = $this->prefix . $key;

        if (Redis::exists($key)) {
            $existing = json_decode(Redis::get($key), true);
            $existing['count']++;
            $existing['total'] += $value;
            $existing['avg'] = $existing['total'] / $existing['count'];
            $existing['max'] = max($existing['max'], $value);
            $existing['min'] = min($existing['min'], $value);
            Redis::setex($key, $ttl, json_encode($existing));
        } else {
            Redis::setex($key, $ttl, json_encode([
                'count' => 1,
                'total' => $value,
                'avg' => $value,
                'max' => $value,
                'min' => $value,
            ]));
        }
    }

    /**
     * Record query execution time.
     */
    public function recordQueryTime(float $time): void
    {
        $this->record('query_time', $time);
    }

    /**
     * Record memory usage.
     */
    public function recordMemoryUsage(int $bytes): void
    {
        $this->record('memory_usage', $bytes);
    }

    /**
     * Get a metric.
     */
    public function get(string $key): ?array
    {
        $key = $this->prefix . $key;
        $value = Redis::get($key);

        return $value ? json_decode($value, true) : null;
    }

    /**
     * Get all metrics.
     */
    public function getAll(): array
    {
        $keys = Redis::keys($this->prefix . '*');
        $metrics = [];

        foreach ($keys as $key) {
            $shortKey = str_replace($this->prefix, '', $key);
            $metrics[$shortKey] = json_decode(Redis::get($key), true);
        }

        return $metrics;
    }

    /**
     * Log slow queries.
     */
    public function logSlowQueries(int $threshold = 1000): void
    {
        $slowQueries = DB::select("SHOW STATUS LIKE 'Slow_queries'");

        if (!empty($slowQueries) && $slowQueries[0]->Value > 0) {
            Log::warning('Slow queries detected', [
                'count' => $slowQueries[0]->Value,
                'threshold_ms' => $threshold,
            ]);
        }
    }

    /**
     * Get database connection statistics.
     */
    public function getDatabaseStats(): array
    {
        return [
            'connections' => DB::select("SHOW STATUS LIKE 'Threads_connected'"),
            'queries' => DB::select("SHOW STATUS LIKE 'Questions'"),
            'slow_queries' => DB::select("SHOW STATUS LIKE 'Slow_queries'"),
        ];
    }

    /**
     * Get cache hit rate.
     */
    public function getCacheStats(): array
    {
        $hits = Redis::info('stats')['keyspace_hits'] ?? 0;
        $misses = Redis::info('stats')['keyspace_misses'] ?? 0;
        $total = $hits + $misses;

        return [
            'hits' => $hits,
            'misses' => $misses,
            'hit_rate' => $total > 0 ? round($hits / $total * 100, 2) : 0,
        ];
    }

    /**
     * Check system health.
     */
    public function healthCheck(): array
    {
        $checks = [];

        // Check database connection
        try {
            DB::select('SELECT 1');
            $checks['database'] = 'healthy';
        } catch (\Exception $e) {
            $checks['database'] = 'unhealthy: ' . $e->getMessage();
        }

        // Check Redis connection
        try {
            Redis::ping();
            $checks['redis'] = 'healthy';
        } catch (\Exception $e) {
            $checks['redis'] = 'unhealthy: ' . $e->getMessage();
        }

        // Check memory usage
        $memoryUsage = memory_get_usage(true) / 1024 / 1024;
        $checks['memory'] = round($memoryUsage, 2) . ' MB';

        return $checks;
    }
}
