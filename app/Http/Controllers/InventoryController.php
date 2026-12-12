<?php

namespace App\Http\Controllers;

use App\Models\FeedInventory;
use App\Models\FeedRefill;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Http;
use Illuminate\View\View;
use Throwable;

class InventoryController extends Controller
{
    /**
     * Temporary assumed daily consumption for demonstration.
     * This is NOT measured consumption.
     */
    private const ASSUMED_DAILY_CONSUMPTION_KG = 0.8;

    /**
     * Display inventory and AI supply prediction.
     */
    public function index(): View
    {
        $inventory = FeedInventory::query()->first();

        $refills = $inventory
            ? FeedRefill::query()
                ->where('feed_inventory_id', $inventory->id)
                ->latest()
                ->take(20)
                ->get()
            : collect();

        $supplyPrediction = null;
        $supplyPredictionError = null;

        if ($inventory && (float) $inventory->quantity > 0) {
            try {
                // Inventory quantity is stored in grams.
                $currentStockKg = (float) $inventory->quantity / 1000;

                $response = Http::timeout(
                    (int) config('services.supply_ai.timeout', 10)
                )->post(
                    rtrim(
                        config(
                            'services.supply_ai.url',
                            'http://127.0.0.1:8001'
                        ),
                        '/'
                    ) . '/predict',
                    [
                        'current_feed_stock_kg' => $currentStockKg,
                        'assumed_daily_consumption_kg' =>
                            self::ASSUMED_DAILY_CONSUMPTION_KG,
                    ]
                );

                if ($response->successful()) {
                    $supplyPrediction = $response->json();
                } else {
                    $supplyPredictionError =
                        'The AI service could not generate a prediction.';
                }

            } catch (Throwable $error) {
                report($error);

                $supplyPredictionError =
                    'Unable to connect to the AI prediction service. '
                    . 'Please check if the Python AI service is running.';
            }
        } elseif ($inventory) {
            $supplyPredictionError =
                'Feed stock must be greater than zero to generate a prediction.';
        }

        return view('inventory.index', [
            'inventory' => $inventory,
            'refills' => $refills,
            'supplyPrediction' => $supplyPrediction,
            'supplyPredictionError' => $supplyPredictionError,
        ]);
    }

    /**
     * Add feed refill to inventory.
     */
    public function refill(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'quantity_added' => 'required|numeric|min:0.01',
            'unit' => 'required|in:g,kg',
        ]);

        $inventory = FeedInventory::query()->first();

        if (!$inventory) {
            return redirect()
                ->route('inventory.index')
                ->with('error', 'Feed inventory record does not exist.');
        }

        $quantityAdded = (float) $validated['quantity_added'];

        // Convert kilograms to grams.
        $quantityInGrams = $validated['unit'] === 'kg'
            ? $quantityAdded * 1000
            : $quantityAdded;

        $previousQuantity = (float) $inventory->quantity;
        $newQuantity = $previousQuantity + $quantityInGrams;

        $inventory->update([
            'quantity' => $newQuantity,
            'unit' => 'g',
            'last_restock_date' => now()->toDateString(),
        ]);

        FeedRefill::create([
            'feed_inventory_id' => $inventory->id,
            'quantity_added' => $quantityAdded,
            'unit' => $validated['unit'],
            'previous_quantity' => $previousQuantity,
            'new_quantity' => $newQuantity,
        ]);

        return redirect()
            ->route('inventory.index')
            ->with('success', 'Feed refill recorded successfully.');
    }
}
