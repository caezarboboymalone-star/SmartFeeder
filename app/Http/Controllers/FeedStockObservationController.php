<?php

namespace App\Http\Controllers;

use App\Models\FeedInventory;
use App\Models\FeedStockObservation;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class FeedStockObservationController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'observed_quantity' => 'required|numeric|min:0.01',
            'unit' => 'required|in:g,kg',
            'observed_at' => 'required|date',
        ]);

        DB::transaction(function () use ($validated) {

            $inventory = FeedInventory::query()
                ->lockForUpdate()
                ->firstOrFail();

            $quantity = (float) $validated['observed_quantity'];

            // Convert kilograms to grams.
            $quantityInGrams = $validated['unit'] === 'kg'
                ? $quantity * 1000
                : $quantity;

            // Save the actual stock observation.
            FeedStockObservation::create([
                'feed_inventory_id' => $inventory->id,
                'observed_quantity_grams' => $quantityInGrams,
                'observed_at' => $validated['observed_at'],
            ]);

            // Update the current inventory.
            $inventory->update([
                'quantity' => $quantityInGrams,
                'unit' => 'g',
            ]);
        });

        return redirect()
            ->route('inventory.index')
            ->with('success', 'Feed stock observation recorded successfully.');
    }
}
