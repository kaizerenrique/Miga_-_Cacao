<?php

namespace App\Services;

use App\Support\Currency;
use Illuminate\Support\Facades\Cache;
use Kaizerenrique\Consultabcv\Consultabcv;

class BcvExchangeRate
{
    private const CACHE_KEY = 'bcv.usd.rate';

    private const STALE_CACHE_KEY = 'bcv.usd.rate.last';

    private const FAILED_CACHE_KEY = 'bcv.usd.rate.failed';

    public function __construct(private readonly Consultabcv $bcv) {}

    public function current(): ?float
    {
        if (! config('bcv.enabled', true)) {
            return null;
        }

        $cached = Cache::get(self::CACHE_KEY);

        if ($cached !== null) {
            return (float) $cached;
        }

        if (Cache::has(self::FAILED_CACHE_KEY)) {
            return $this->staleRate();
        }

        $rate = $this->bcv->valorbcv();

        if ($rate === false || $rate <= 0) {
            Cache::put(self::FAILED_CACHE_KEY, true, (int) config('bcv.retry_after', 300));

            return $this->staleRate();
        }

        Cache::put(self::CACHE_KEY, $rate, (int) config('bcv.cache_ttl', 3600));
        Cache::put(self::STALE_CACHE_KEY, $rate, (int) config('bcv.stale_ttl', 604800));

        return $rate;
    }

    public function convertToBolivars(float $usd): ?float
    {
        $rate = $this->current();

        return $rate === null ? null : round($usd * $rate, 2);
    }

    public function formattedRate(): ?string
    {
        $rate = $this->current();

        return $rate === null ? null : Currency::bolivars($rate);
    }

    public function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
        Cache::forget(self::STALE_CACHE_KEY);
        Cache::forget(self::FAILED_CACHE_KEY);
    }

    private function staleRate(): ?float
    {
        $stale = Cache::get(self::STALE_CACHE_KEY);

        return $stale === null ? null : (float) $stale;
    }
}
