<?php

namespace App\Http\Controllers;

use App\Models\ReportRequest;
use App\Services\CurrencyLayerService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __construct(
        protected CurrencyLayerService $currencyService
    ) {}

    /**
     * Display the user's dashboard with currency rates and report summaries.
     */
    public function index(Request $request): Response
    {
        $user = $request->user();

        // Load the user's selected currency codes
        $selectedCodes = $user->selectedCurrencies()
            ->pluck('currency_code')
            ->toArray();

        // Fetch live rates only if the user has selected currencies
        $rates = [];
        if (! empty($selectedCodes)) {
            $ratesResponse = $this->currencyService->getLiveRates($selectedCodes);

            if ($ratesResponse['success'] ?? false) {
                // Transform "USDEUR" => 0.85 into a cleaner structure
                foreach ($ratesResponse['quotes'] ?? [] as $pair => $rate) {
                    $code         = substr($pair, 3); // Strip "USD" prefix
                    $rates[$code] = $rate;
                }
            }
        }

        // Load supported currencies for the selector dropdown
        $supportedCurrencies = $this->currencyService->getSupportedCurrencies();

        // Remove USD from the list — it's the base currency, not selectable
        unset($supportedCurrencies['USD']);

        // Load recent report requests for the summary section
        $reports = $user->reportRequests()
            ->latest()
            ->take(10)
            ->get()
            ->map(fn (ReportRequest $report) => [
                'id'             => $report->id,
                'currency_code'  => $report->currency_code,
                'range'          => $report->range,
                'range_label'    => $report->range_label,
                'interval'       => $report->interval,
                'interval_label' => $report->interval_label,
                'status'         => $report->status,
                'created_at'     => $report->created_at->format('M d, Y H:i'),
            ]);

        return Inertia::render('Dashboard', [
            'selectedCurrencies'  => $selectedCodes,
            'supportedCurrencies' => $supportedCurrencies,
            'rates'               => $rates,
            'reports'             => $reports,
            'ratesTimestamp'      => now()->format('M d, Y H:i'),
        ]);
    }
}
