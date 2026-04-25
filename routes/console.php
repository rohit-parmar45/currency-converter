<?php

use App\Jobs\ProcessReportRequest;
use App\Models\ReportRequest;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/*
|--------------------------------------------------------------------------
| Report Processing Schedule
|--------------------------------------------------------------------------
|
| Every 15 minutes, we check for pending report requests and dispatch
| a job for each one. This approach ensures reports are processed in
| the background without blocking the user's request cycle.
|
*/
Schedule::call(function () {
    $pendingReports = ReportRequest::pending()->get();

    foreach ($pendingReports as $report) {
        ProcessReportRequest::dispatch($report);
    }
})->everyFifteenMinutes()
  ->name('process-pending-reports')
  ->withoutOverlapping();
