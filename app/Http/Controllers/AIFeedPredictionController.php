<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;

class AIFeedPredictionController extends Controller
{
    public function index(): RedirectResponse
    {
        return redirect()->route('inventory.index');
    }
}
