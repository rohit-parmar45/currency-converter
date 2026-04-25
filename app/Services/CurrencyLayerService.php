<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class CurrencyLayerService
{
    protected string $baseUrl;
    protected string $apiKey;

    public function __construct()
    {
        $this->baseUrl = config('services.currencylayer.base_url', 'http://api.currencylayer.com');
        $this->apiKey  = config('services.currencylayer.api_key', '');
    }

    /**
     * Fetch the list of all supported currencies from the API.
     *
     * Cached for 24 hours since the currency list rarely changes.
     *
     * @return array<string, string> Currency code => name mapping
     */
    public function getSupportedCurrencies(): array
    {
        return Cache::remember('currencylayer.supported_currencies', now()->addHours(24), function () {
            try {
                $response = Http::get("{$this->baseUrl}/list", [
                    'access_key' => $this->apiKey,
                ]);

                $data = $response->json();

                if (! ($data['success'] ?? false)) {
                    Log::error('CurrencyLayer API Error (list): ' . json_encode($data['error'] ?? 'Unknown error'));
                    return [];
                }

                return $data['currencies'] ?? [];
            } catch (\Exception $e) {
                Log::error('CurrencyLayer API Exception (list): ' . $e->getMessage());
                return [];
            }
        });
    }

    /**
     * Fetch live conversion rates for the given currencies against USD.
     *
     * Cached for 30 minutes to reduce API usage while keeping data reasonably fresh.
     *
     * @param  array  $currencies  List of currency codes, e.g. ['EUR', 'GBP']
     * @return array
     */
    public function getLiveRates(array $currencies = []): array
    {
        $cacheKey = 'currencylayer.live_rates.' . implode('_', $currencies);

        return Cache::remember($cacheKey, now()->addMinutes(30), function () use ($currencies) {
            try {
                $params = [
                    'access_key' => $this->apiKey,
                    'format'     => 1,
                ];

                // Optionally filter by specific currencies
                if (! empty($currencies)) {
                    $params['currencies'] = implode(',', $currencies);
                }

                $response = Http::get("{$this->baseUrl}/live", $params);
                $data     = $response->json();

                if (! ($data['success'] ?? false)) {
                    Log::error('CurrencyLayer API Error (live): ' . json_encode($data['error'] ?? 'Unknown error'));
                    return ['success' => false, 'error' => $data['error']['info'] ?? 'Failed to fetch rates'];
                }

                return $data;
            } catch (\Exception $e) {
                Log::error('CurrencyLayer API Exception (live): ' . $e->getMessage());
                return ['success' => false, 'error' => $e->getMessage()];
            }
        });
    }

    /**
     * Fetch the historical exchange rate for a single currency on a given date.
     *
     * Cached indefinitely since historical rates never change.
     *
     * @param  string  $currency  Three-letter currency code, e.g. 'EUR'
     * @param  string  $date      Date in YYYY-MM-DD format
     * @return float|null  The exchange rate, or null on failure
     */
    public function getHistoricalRate(string $currency, string $date): ?float
    {
        $cacheKey = "currencylayer.historical.{$currency}.{$date}";

        return Cache::remember($cacheKey, now()->addDays(30), function () use ($currency, $date) {
            try {
                $response = Http::get("{$this->baseUrl}/historical", [
                    'access_key' => $this->apiKey,
                    'date'       => $date,
                    'currencies' => $currency,
                    'format'     => 1,
                ]);

                $data = $response->json();

                if (! ($data['success'] ?? false)) {
                    Log::error("CurrencyLayer API Error (historical {$currency} {$date}): " . json_encode($data['error'] ?? 'Unknown error'));
                    return null;
                }

                $quoteKey = 'USD' . strtoupper($currency);

                return $data['quotes'][$quoteKey] ?? null;
            } catch (\Exception $e) {
                Log::error("CurrencyLayer API Exception (historical {$currency} {$date}): " . $e->getMessage());
                return null;
            }
        });
    }
}
