<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCurrencyRequest;
use App\Services\CurrencyLayerService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CurrencyController extends Controller
{
    public function __construct(
        protected CurrencyLayerService $currencyService
    ) {}

    /**
     * Save the user's selected currencies.
     *
     * This replaces all previously selected currencies with the new selection,
     * ensuring a clean sync on every save.
     */
    public function store(StoreCurrencyRequest $request): RedirectResponse
    {
        $user       = $request->user();
        $validatedData = $request->validated();
        $currencies = $validatedData['currencies'];

        // Remove existing selections and insert the new ones
        $user->selectedCurrencies()->delete();

        foreach ($currencies as $code) {
            $user->selectedCurrencies()->create([
                'currency_code' => strtoupper($code),
            ]);
        }

        return redirect()->route('dashboard')->with('success', 'Currencies updated successfully.');
    }
}
