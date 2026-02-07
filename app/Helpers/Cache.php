<?php

use Illuminate\Support\Facades\Cache;

function cacheRemember($key, $callback)
{
    try {
        return Cache::remember($key, config("core.cache_ttl"), $callback);
    } catch (\Throwable $e) {
        \Illuminate\Support\Facades\Log::warning("Cache error: " . $e->getMessage());
        return $callback();
    }
}

