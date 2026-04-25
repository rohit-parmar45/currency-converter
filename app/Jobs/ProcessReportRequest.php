<?php

namespace App\Jobs;

use App\Models\ReportRequest;
use App\Services\CurrencyLayerService;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class ProcessReportRequest implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * The number of times the job may be attempted.
     */
    public int $tries = 3;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public ReportRequest $reportRequest
    ) {}

    /**
     * Execute the job.
     *
     * Fetches historical exchange rates from the CurrencyLayer API
     * for every date point defined by the report's range and interval,
     * then stores the results in the report_data table.
     */
    public function handle(CurrencyLayerService $currencyService): void
    {
        $report = $this->reportRequest;

        // Guard: skip if already processed or currently processing
        if ($report->status !== 'pending') {
            return;
        }

        $report->update(['status' => 'processing']);

        try {
            $dates = $this->calculateDatePoints($report->range, $report->interval);

            $dataPoints = [];

            foreach ($dates as $date) {
                $rate = $currencyService->getHistoricalRate(
                    $report->currency_code,
                    $date->format('Y-m-d')
                );

                if ($rate !== null) {
                    $dataPoints[] = [
                        'report_request_id' => $report->id,
                        'rate_date'         => $date->format('Y-m-d'),
                        'rate'              => $rate,
                        'created_at'        => now(),
                        'updated_at'        => now(),
                    ];
                }
            }

            // Bulk insert all data points for efficiency
            if (! empty($dataPoints)) {
                $report->reportData()->insert($dataPoints);
            }

            $report->update(['status' => 'completed']);

            Log::info("Report #{$report->id} completed with " . count($dataPoints) . " data points.");
        } catch (\Exception $e) {
            $report->update(['status' => 'failed']);
            Log::error("Report #{$report->id} failed: " . $e->getMessage());

            throw $e; // Re-throw so the queue can retry
        }
    }

    /**
     * Calculate the date points based on the range and interval.
     *
     * @param  string  $range     One of: one_year, six_months, one_month
     * @param  string  $interval  One of: monthly, weekly, daily
     * @return array<Carbon>
     */
    private function calculateDatePoints(string $range, string $interval): array
    {
        $endDate   = Carbon::today();
        $startDate = match ($range) {
            'one_year'   => $endDate->copy()->subYear(),
            'six_months' => $endDate->copy()->subMonths(6),
            'one_month'  => $endDate->copy()->subMonth(),
            default      => $endDate->copy()->subMonth(),
        };

        $dates   = [];
        $current = $startDate->copy();

        while ($current->lte($endDate)) {
            $dates[] = $current->copy();

            $current = match ($interval) {
                'monthly' => $current->addMonth(),
                'weekly'  => $current->addWeek(),
                'daily'   => $current->addDay(),
                default   => $current->addDay(),
            };
        }

        return $dates;
    }
}
