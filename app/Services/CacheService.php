<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Redis;

/**
 * CacheService - Centralized caching layer for the application
 * 
 * Provides consistent caching operations with Redis support,
 * automatic key prefixing, and graceful fallback to array cache.
 */
class CacheService
{
    private static ?string $prefix = null;
    private static ?bool $redisAvailable = null;

    /**
     * Get the cache prefix for this application.
     */
    public static function getPrefix(): string
    {
        if (self::$prefix === null) {
            self::$prefix = config('app.name', 'edutrack') . ':cache:';
        }
        return self::$prefix;
    }

    /**
     * Build a full cache key with prefix.
     */
    public static function key(string $key): string
    {
        return self::getPrefix() . $key;
    }

    /**
     * Check if Redis is available.
     */
    public static function isRedisAvailable(): bool
    {
        if (self::$redisAvailable === null) {
            try {
                self::$redisAvailable = config('cache.default') === 'redis' 
                    && Redis::connection()->ping() !== false;
            } catch (\Exception $e) {
                self::$redisAvailable = false;
            }
        }
        return self::$redisAvailable;
    }

    /**
     * Get an item from the cache.
     */
    public static function get(string $key, mixed $default = null): mixed
    {
        return Cache::get(self::key($key), $default);
    }

    /**
     * Store an item in the cache.
     */
    public static function set(string $key, mixed $value, int $ttl = 3600): bool
    {
        if (self::isRedisAvailable()) {
            return Cache::store('redis')->put(self::key($key), $value, $ttl);
        }
        return Cache::put(self::key($key), $value, $ttl);
    }

    /**
     * Check if an item exists in the cache.
     */
    public static function has(string $key): bool
    {
        return Cache::has(self::key($key));
    }

    /**
     * Remove an item from the cache.
     */
    public static function forget(string $key): bool
    {
        return Cache::forget(self::key($key));
    }

    /**
     * Get or set an item (alias for remember).
     */
    public static function remember(string $key, int $ttl, callable $callback): mixed
    {
        return Cache::remember(self::key($key), $ttl, $callback);
    }

    /**
     * Get or set an item permanently (no expiration).
     */
    public static function rememberForever(string $key, callable $callback): mixed
    {
        return Cache::rememberForever(self::key($key), $callback);
    }

    /**
     * Increment a cached value.
     */
    public static function increment(string $key, int $amount = 1): int|false
    {
        if (self::isRedisAvailable()) {
            return Redis::incrby(self::key($key), $amount);
        }
        return false;
    }

    /**
     * Decrement a cached value.
     */
    public static function decrement(string $key, int $amount = 1): int|false
    {
        if (self::isRedisAvailable()) {
            return Redis::decrby(self::key($key), $amount);
        }
        return false;
    }

    /**
     * Acquire a distributed lock.
     * 
     * @param string $key Lock identifier
     * @param int $ttl Lock TTL in seconds
     * @return bool True if lock acquired
     */
    public static function acquireLock(string $key, int $ttl = 30): bool
    {
        $lockKey = self::key("lock:{$key}");
        
        if (self::isRedisAvailable()) {
            return (bool) Redis::set($lockKey, 1, 'EX', $ttl, 'NX');
        }
        
        // Fallback: Use cache driver
        return Cache::add($lockKey, 1, $ttl);
    }

    /**
     * Release a distributed lock.
     */
    public static function releaseLock(string $key): bool
    {
        return self::forget("lock:{$key}");
    }

    /**
     * Execute a callback with automatic caching.
     * 
     * @param string $key Cache key
     * @param int $ttl Cache TTL in seconds
     * @param callable $callback Function to cache
     * @param bool $force Refresh cache
     * @return mixed Cached result or callback return value
     */
    public static function cached(string $key, int $ttl, callable $callback, bool $force = false): mixed
    {
        if (!$force && self::has($key)) {
            return self::get($key);
        }
        
        $result = $callback();
        self::set($key, $result, $ttl);
        return $result;
    }

    /**
     * Invalidate cache by pattern.
     */
    public static function invalidatePattern(string $pattern): int
    {
        $deleted = 0;
        $fullPattern = self::key($pattern . '*');
        
        if (self::isRedisAvailable()) {
            $keys = Redis::keys($fullPattern);
            foreach ($keys as $key) {
                if (Redis::del($key)) {
                    $deleted++;
                }
            }
        }
        
        return $deleted;
    }

    /**
     * Get multiple items at once.
     */
    public static function getMultiple(array $keys, mixed $default = null): array
    {
        $result = [];
        foreach ($keys as $key) {
            $result[$key] = self::get($key, $default);
        }
        return $result;
    }

    /**
     * Set multiple items at once.
     */
    public static function setMultiple(array $values, int $ttl = 3600): bool
    {
        foreach ($values as $key => $value) {
            self::set($key, $value, $ttl);
        }
        return true;
    }

    /**
     * Flush all cache entries with the application prefix.
     */
    public static function flush(): bool
    {
        if (self::isRedisAvailable()) {
            $keys = Redis::keys(self::getPrefix() . '*');
            if (!empty($keys)) {
                Redis::del($keys);
            }
        }
        
        // Also clear the default cache store
        return Cache::flush();
    }

    /**
     * Get cache statistics.
     */
    public static function stats(): array
    {
        $stats = [
            'driver' => config('cache.default'),
            'prefix' => self::getPrefix(),
            'redis_available' => self::isRedisAvailable(),
        ];

        if (self::isRedisAvailable()) {
            try {
                $info = Redis::info();
                $stats['memory_usage'] = $info['used_memory_human'] ?? 'N/A';
                $stats['connected_clients'] = $info['connected_clients'] ?? 0;
            } catch (\Exception $e) {
                $stats['error'] = $e->getMessage();
            }
        }

        return $stats;
    }

    /**
     * Warm up commonly accessed cache entries.
     */
    public static function warmUp(array $keys = []): void
    {
        $defaultKeys = [
            'annee_scolaire:active',
            'settings:general',
            'stats:dashboard',
        ];

        $keys = array_merge($defaultKeys, $keys);

        foreach ($keys as $key) {
            if (!self::has($key)) {
                // Trigger lazy loading via cached callbacks
                self::get($key);
            }
        }
    }
}
