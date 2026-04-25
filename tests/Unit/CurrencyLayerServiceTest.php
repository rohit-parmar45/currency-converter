<?php

namespace Tests\Unit;

use App\Services\CurrencyLayerService;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class CurrencyLayerServiceTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Clear cached data before each test
        Cache::flush();
    }

    /**
     * The service should return supported currencies from the API.
     */
    public function test_get_supported_currencies_returns_list(): void
    {
        Http::fake([
            '*/list*' => Http::response([
                'success'    => true,
                'currencies' => [
                    'EUR' => 'Euro',
                    'GBP' => 'British Pound Sterling',
                    'JPY' => 'Japanese Yen',
                ],
            ]),
        ]);

        $service    = new CurrencyLayerService();
        $currencies = $service->getSupportedCurrencies();

        $this->assertIsArray($currencies);
        $this->assertArrayHasKey('EUR', $currencies);
        $this->assertEquals('Euro', $currencies['EUR']);
        $this->assertCount(3, $currencies);
    }

    /**
     * The service should return an empty array when the API fails.
     */
    public function test_get_supported_currencies_handles_api_failure(): void
    {
        Http::fake([
            '*/list*' => Http::response([
                'success' => false,
                'error'   => ['info' => 'Invalid API key'],
            ]),
        ]);

        $service    = new CurrencyLayerService();
        $currencies = $service->getSupportedCurrencies();

        $this->assertIsArray($currencies);
        $this->assertEmpty($currencies);
    }

    /**
     * The service should return live exchange rates.
     */
    public function test_get_live_rates_returns_rates(): void
    {
        Http::fake([
            '*/live*' => Http::response([
                'success'   => true,
                'timestamp' => time(),
                'source'    => 'USD',
                'quotes'    => [
                    'USDEUR' => 0.85,
                    'USDGBP' => 0.73,
                ],
            ]),
        ]);

        $service = new CurrencyLayerService();
        $result  = $service->getLiveRates(['EUR', 'GBP']);

        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('quotes', $result);
        $this->assertEquals(0.85, $result['quotes']['USDEUR']);
    }

    /**
     * The service should handle a failed live rates request gracefully.
     */
    public function test_get_live_rates_handles_failure(): void
    {
        Http::fake([
            '*/live*' => Http::response([
                'success' => false,
                'error'   => ['info' => 'Rate limit exceeded'],
            ]),
        ]);

        $service = new CurrencyLayerService();
        $result  = $service->getLiveRates(['EUR']);

        $this->assertFalse($result['success']);
        $this->assertArrayHasKey('error', $result);
    }

    /**
     * The service should return a historical rate for a specific date.
     */
    public function test_get_historical_rate_returns_rate(): void
    {
        Http::fake([
            '*/historical*' => Http::response([
                'success'    => true,
                'historical' => true,
                'date'       => '2025-01-15',
                'quotes'     => [
                    'USDEUR' => 0.8621,
                ],
            ]),
        ]);

        $service = new CurrencyLayerService();
        $rate    = $service->getHistoricalRate('EUR', '2025-01-15');

        $this->assertNotNull($rate);
        $this->assertEquals(0.8621, $rate);
    }

    /**
     * The service should return null when a historical rate request fails.
     */
    public function test_get_historical_rate_returns_null_on_failure(): void
    {
        Http::fake([
            '*/historical*' => Http::response([
                'success' => false,
                'error'   => ['info' => 'Date out of range'],
            ]),
        ]);

        $service = new CurrencyLayerService();
        $rate    = $service->getHistoricalRate('EUR', '1900-01-01');

        $this->assertNull($rate);
    }

    /**
     * Results should be cached to avoid redundant API calls.
     */
    public function test_results_are_cached(): void
    {
        Http::fake([
            '*/list*' => Http::response([
                'success'    => true,
                'currencies' => ['EUR' => 'Euro'],
            ]),
        ]);

        $service = new CurrencyLayerService();

        // First call — hits the API
        $service->getSupportedCurrencies();

        // Second call — should come from cache, not the API
        $service->getSupportedCurrencies();

        Http::assertSentCount(1);
    }
}
