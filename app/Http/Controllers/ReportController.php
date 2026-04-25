<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReportRequest;
use App\Models\ReportRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ReportController extends Controller
{
    /**
     * Display a listing of the user's report requests.
     */
    public function index(Request $request): Response
    {
        $reports = $request->user()
            ->reportRequests()
            ->latest()
            ->paginate(15)
            ->through(fn (ReportRequest $report) => [
                'id'             => $report->id,
                'currency_code'  => $report->currency_code,
                'range'          => $report->range,
                'range_label'    => $report->range_label,
                'interval'       => $report->interval,
                'interval_label' => $report->interval_label,
                'status'         => $report->status,
                'created_at'     => $report->created_at->format('M d, Y H:i'),
            ]);

        return Inertia::render('Reports/Index', [
            'reports'    => $reports,
            'validPairs' => ReportRequest::VALID_PAIRS,
        ]);
    }

    /**
     * Store a new report request.
     *
     * The report will be processed by the scheduled background job.
     */
    public function store(StoreReportRequest $request): RedirectResponse
    {
        $request->user()->reportRequests()->create(
            $request->validated()
        );

        return redirect()->route('reports.index')
            ->with('success', 'Report request submitted. It will be processed shortly.');
    }

    /**
     * Display a completed report with its data.
     *
     * Only the report owner can view their own reports.
     */
    public function show(Request $request, ReportRequest $report): Response|RedirectResponse
    {
        // Ensure the authenticated user owns this report
        if ($report->user_id !== $request->user()->id) {
            abort(403, 'Unauthorized access.');
        }

        // If the report isn't completed yet, redirect back with a message
        if (! $report->isCompleted()) {
            return redirect()->route('reports.index')
                ->with('info', 'This report is still being processed.');
        }

        // Load report data sorted by date
        $reportData = $report->reportData()
            ->orderBy('rate_date')
            ->get()
            ->map(fn ($row) => [
                'date' => $row->rate_date->format('Y-m-d'),
                'rate' => (float) $row->rate,
            ]);

        return Inertia::render('Reports/Show', [
            'report' => [
                'id'             => $report->id,
                'currency_code'  => $report->currency_code,
                'range_label'    => $report->range_label,
                'interval_label' => $report->interval_label,
                'status'         => $report->status,
                'created_at'     => $report->created_at->format('M d, Y H:i'),
            ],
            'reportData' => $reportData,
        ]);
    }
}
