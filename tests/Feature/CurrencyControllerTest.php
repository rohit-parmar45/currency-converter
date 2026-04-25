<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\UserCurrency;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CurrencyControllerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Unauthenticated users should be redirected to the login page.
     */
    public function test_unauthenticated_user_is_redirected(): void
    {
        $response = $this->post('/currencies', [
            'currencies' => ['EUR', 'GBP'],
        ]);

        $response->assertRedirect('/login');
    }

    /**
     * Authenticated users can save their currency selections.
     */
    public function test_user_can_save_currency_selections(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/currencies', [
            'currencies' => ['EUR', 'GBP', 'JPY'],
        ]);

        $response->assertRedirect(route('dashboard'));

        $this->assertDatabaseCount('user_currencies', 3);
        $this->assertDatabaseHas('user_currencies', [
            'user_id'       => $user->id,
            'currency_code' => 'EUR',
        ]);
        $this->assertDatabaseHas('user_currencies', [
            'user_id'       => $user->id,
            'currency_code' => 'GBP',
        ]);
    }

    /**
     * Selecting more than 5 currencies should fail validation.
     */
    public function test_cannot_select_more_than_five_currencies(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/currencies', [
            'currencies' => ['EUR', 'GBP', 'JPY', 'CAD', 'AUD', 'CHF'],
        ]);

        $response->assertSessionHasErrors('currencies');
    }

    /**
     * Saving new currencies should replace the old selections entirely.
     */
    public function test_saving_currencies_replaces_previous_selections(): void
    {
        $user = User::factory()->create();

        // First save
        $this->actingAs($user)->post('/currencies', [
            'currencies' => ['EUR', 'GBP'],
        ]);

        $this->assertDatabaseCount('user_currencies', 2);

        // Second save — should replace, not append
        $this->actingAs($user)->post('/currencies', [
            'currencies' => ['JPY', 'CAD', 'AUD'],
        ]);

        $this->assertDatabaseCount('user_currencies', 3);
        $this->assertDatabaseMissing('user_currencies', [
            'user_id'       => $user->id,
            'currency_code' => 'EUR',
        ]);
    }

    /**
     * Currency codes must be exactly 3 characters.
     */
    public function test_invalid_currency_code_fails_validation(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/currencies', [
            'currencies' => ['EU'],  // Too short
        ]);

        $response->assertSessionHasErrors('currencies.0');
    }

    /**
     * At least one currency must be provided.
     */
    public function test_empty_selection_fails_validation(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/currencies', [
            'currencies' => [],
        ]);

        $response->assertSessionHasErrors('currencies');
    }
}
