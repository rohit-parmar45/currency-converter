<?php

namespace Tests\Feature;

use App\Models\ReportData;
use App\Models\ReportRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportControllerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Unauthenticated users cannot access reports.
     */
    public function test_unauthenticated_user_cannot_access_reports(): void
    {
        $response = $this->get('/reports');

        $response->assertRedirect('/login');
    }

    /**
     * Authenticated users can view the reports index page.
     */
    public function test_user_can_view_reports_index(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/reports');

        $response->assertStatus(200);
    }

    /**
     * Users can submit a valid report request.
     */
    public function test_user_can_submit_report_request(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/reports', [
            'currency_code' => 'EUR',
            'range'         => 'one_year',
            'interval'      => 'monthly',
        ]);

        $response->assertRedirect(route('reports.index'));

        $this->assertDatabaseHas('report_requests', [
            'user_id'       => $user->id,
            'currency_code' => 'EUR',
            'range'         => 'one_year',
            'interval'      => 'monthly',
            'status'        => 'pending',
        ]);
    }

    /**
     * An invalid range-interval pair should be rejected.
     */
    public function test_invalid_range_interval_pair_is_rejected(): void
    {
        $user = User::factory()->create();

        // one_year should pair with monthly, not daily
        $response = $this->actingAs($user)->post('/reports', [
            'currency_code' => 'EUR',
            'range'         => 'one_year',
            'interval'      => 'daily',
        ]);

        $response->assertSessionHasErrors('interval');
    }

    /**
     * A user can view their own completed report.
     */
    public function test_user_can_view_own_completed_report(): void
    {
        $user   = User::factory()->create();
        $report = ReportRequest::create([
            'user_id'       => $user->id,
            'currency_code' => 'GBP',
            'range'         => 'one_month',
            'interval'      => 'daily',
            'status'        => 'completed',
        ]);

        // Add some test data points
        ReportData::create([
            'report_request_id' => $report->id,
            'rate_date'         => '2025-03-01',
            'rate'              => 0.792150,
        ]);

        $response = $this->actingAs($user)->get("/reports/{$report->id}");

        $response->assertStatus(200);
    }

    /**
     * A user cannot view another user's report.
     */
    public function test_user_cannot_view_other_users_report(): void
    {
        $user    = User::factory()->create();
        $other   = User::factory()->create();
        $report  = ReportRequest::create([
            'user_id'       => $other->id,
            'currency_code' => 'EUR',
            'range'         => 'one_year',
            'interval'      => 'monthly',
            'status'        => 'completed',
        ]);

        $response = $this->actingAs($user)->get("/reports/{$report->id}");

        $response->assertStatus(403);
    }

    /**
     * Viewing a pending report should redirect back.
     */
    public function test_viewing_pending_report_redirects(): void
    {
        $user   = User::factory()->create();
        $report = ReportRequest::create([
            'user_id'       => $user->id,
            'currency_code' => 'JPY',
            'range'         => 'six_months',
            'interval'      => 'weekly',
            'status'        => 'pending',
        ]);

        $response = $this->actingAs($user)->get("/reports/{$report->id}");

        $response->assertRedirect(route('reports.index'));
    }

    /**
     * Missing currency code should fail validation.
     */
    public function test_missing_currency_code_fails_validation(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/reports', [
            'range'    => 'one_month',
            'interval' => 'daily',
        ]);

        $response->assertSessionHasErrors('currency_code');
    }
}
