<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Feed Inventory & AI | SmartFeeder</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            background: #f5f6fa;
            color: #24344b;
        }

        .main {
            margin-left: 238px;
            padding: 32px;
            min-height: 100vh;
        }

        h1 {
            margin: 0 0 7px;
            font-size: 25px;
        }

        .subtitle {
            color: #78869a;
            font-size: 13px;
            line-height: 1.6;
            margin-bottom: 25px;
        }

        .section-heading {
            margin: 28px 0 15px;
        }

        .section-heading h2 {
            font-size: 19px;
            margin: 0 0 6px;
        }

        .section-heading p {
            color: #78869a;
            font-size: 12px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 22px;
        }

        .card,
        .panel {
            background: white;
            border-radius: 12px;
            padding: 22px;
            box-shadow: 0 3px 15px #00000008;
            min-width: 0;
        }

        .card small {
            color: #78869a;
            font-size: 12px;
        }

        .card h2 {
            font-size: 27px;
            margin: 12px 0 7px;
        }

        .card p {
            color: #78869a;
            font-size: 11px;
            line-height: 1.5;
        }

        .blue {
            color: #3677cf;
        }

        .red {
            color: #df5555;
        }

        .green {
            color: #269c70;
        }

        .panel {
            margin-bottom: 22px;
        }

        .panel-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 18px;
        }

        .panel-heading h3 {
            margin: 0 0 5px;
            font-size: 17px;
        }

        .panel-heading p {
            color: #78869a;
            font-size: 11px;
            line-height: 1.5;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 7px;
        }

        input,
        select {
            width: 100%;
            padding: 12px;
            border: 1px solid #dce2ea;
            border-radius: 8px;
            font-size: 13px;
            background: white;
        }

        input:focus,
        select:focus {
            outline: none;
            border-color: #3677cf;
        }

        button {
            background: #18345b;
            color: white;
            border: 0;
            border-radius: 8px;
            padding: 12px 20px;
            cursor: pointer;
            font-weight: 700;
            width: 100%;
            margin-top: 20px;
        }

        button:hover {
            background: #294b73;
        }

        .alert {
            padding: 13px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 13px;
            line-height: 1.6;
        }

        .success {
            background: #e5f7ee;
            color: #21875e;
        }

        .error {
            background: #ffebeb;
            color: #c0392b;
        }

        .notice {
            background: #eef5fc;
            color: #31577f;
            border-left: 4px solid #3677cf;
            padding: 14px;
            border-radius: 8px;
            font-size: 12px;
            line-height: 1.7;
            margin-bottom: 22px;
        }

        .status {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 800;
            white-space: nowrap;
        }

        .status-good {
            color: #21875e;
            background: #e5f7ee;
        }

        .status-warning {
            color: #946200;
            background: #fff3d9;
        }

        .assessment-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }

        .assessment-item {
            background: #f7f9fc;
            border: 1px solid #e3e9f0;
            border-radius: 9px;
            padding: 16px;
            min-width: 0;
        }

        .assessment-item small {
            display: block;
            color: #78869a;
            font-size: 11px;
            margin-bottom: 8px;
        }

        .assessment-item strong {
            font-size: 17px;
            overflow-wrap: anywhere;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 500px;
        }

        th,
        td {
            padding: 13px;
            text-align: left;
            border-bottom: 1px solid #edf0f4;
            font-size: 11px;
            line-height: 1.5;
            vertical-align: top;
        }

        th {
            background: #f5f7fa;
            color: #66758a;
        }

        .empty {
            text-align: center;
            color: #929dad;
            padding: 25px;
        }

        .empty strong {
            display: block;
            color: #24344b;
            margin-bottom: 6px;
        }

        .empty p {
            font-size: 11px;
        }

        footer {
            text-align: center;
            color: #78869a;
            font-size: 10px;
            padding: 15px 0;
        }

        @media(max-width: 1000px) {
            .main {
                padding: 22px;
            }
        }

        @media(max-width: 760px) {
            .main {
                margin-left: 0;
                padding: 18px;
            }

            .cards,
            .assessment-grid,
            .form-grid {
                grid-template-columns: 1fr;
            }

            .panel-heading {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

<x-smartfeeder-sidebar active="inventory" />

<main class="main">

    <h1>Feed Inventory & AI Prediction</h1>

    <p class="subtitle">
        Manage feed supply, record refills, and review AI-powered feed supply predictions.
    </p>

    <!-- SESSION MESSAGES -->

    @if(session('success'))
        <div class="alert success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert error">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert error">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @php
        $quantity = (float) ($inventory?->quantity ?? 0);

        $refills = $refills ?? collect();

        $formatSupply = function ($grams) {
            $grams = (float) $grams;

            return $grams >= 1000
                ? number_format($grams / 1000, 2) . ' kg'
                : number_format($grams, 2) . ' g';
        };

        $supplyPrediction = $supplyPrediction ?? null;
        $supplyPredictionError = $supplyPredictionError ?? null;
    @endphp

    <!-- FEED SUPPLY OVERVIEW -->

    <div class="section-heading">
        <h2>Feed Inventory Overview</h2>
        <p>Feed supply amount recorded by the owner.</p>
    </div>

    <section class="cards">

        <div class="card">
            <small>Feed Supply Amount</small>

            <h2 class="blue">
                {{ $formatSupply($quantity) }}
            </h2>

            <p>
                Total feed amount recorded through initial supply and refills.
                This is not an automatically measured remaining quantity.
            </p>
        </div>

        <div class="card">
            <small>Last Refill Date</small>

            <h2>
                {{ $inventory?->last_restock_date
                    ? \Illuminate\Support\Carbon::parse($inventory->last_restock_date)->format('M d, Y')
                    : 'No refill recorded' }}
            </h2>

            <p>
                Date of the most recently recorded feed refill.
            </p>
        </div>

    </section>

    <!-- ADD FEED REFILL -->

    @if($inventory)

        <section class="panel">

            <div class="panel-heading">
                <div>
                    <h3>Add Feed Refill</h3>
                    <p>Enter the amount of feed added by the owner.</p>
                </div>
            </div>

            <form method="POST" action="{{ route('inventory.refill') }}">
                @csrf

                <div class="form-grid">

                    <div>
                        <label for="quantity_added">Refill Amount</label>

                        <input
                            type="number"
                            id="quantity_added"
                            name="quantity_added"
                            min="0.01"
                            step="0.01"
                            value="{{ old('quantity_added') }}"
                            placeholder="Enter feed amount"
                            required
                        >
                    </div>

                    <div>
                        <label for="refill_unit">Unit</label>

                        <select id="refill_unit" name="unit" required>
                            <option value="kg"
                                {{ old('unit', 'kg') === 'kg' ? 'selected' : '' }}>
                                Kilograms (kg)
                            </option>

                            <option value="g"
                                {{ old('unit') === 'g' ? 'selected' : '' }}>
                                Grams (g)
                            </option>
                        </select>
                    </div>

                </div>

                <button type="submit">
                    Add Feed Refill
                </button>

            </form>

        </section>

    @else

        <div class="alert error">
            No feed inventory record exists.
            Please initialize the inventory first.
        </div>

    @endif

    <!-- REFILL HISTORY -->

    <section class="panel">

        <div class="panel-heading">
            <div>
                <h3>Refill History</h3>
                <p>History of feed amounts added by the owner.</p>
            </div>
        </div>

        <div class="table-wrapper">

            <table>

                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Added</th>
                        <th>Updated Supply</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($refills as $refill)

                        <tr>
                            <td>
                                {{ $refill->created_at?->format('M d, Y h:i A') ?? '—' }}
                            </td>

                            <td class="green">
                                +{{ number_format((float) $refill->quantity_added, 2) }}
                                {{ $refill->unit }}
                            </td>

                            <td>
                                {{ $formatSupply($refill->new_quantity) }}
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="3" class="empty">
                                <strong>No refill history available.</strong>
                                <p>Recorded feed refills will appear here.</p>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </section>

    <!-- AI FEED SUPPLY PREDICTION -->

    <div class="section-heading">
        <h2>AI Feed Supply Prediction</h2>
        <p>
            Estimated feed supply duration and run-out date using the trained AI model.
        </p>
    </div>

    <section class="panel">

        <div class="panel-heading">

            <div>
                <h3>Feed Supply Estimator</h3>
                <p>
                    AI-assisted estimation based on current recorded stock
                    and a temporary daily consumption assumption.
                </p>
            </div>

            @if($supplyPrediction)
                <span class="status status-good">
                    PREDICTION AVAILABLE
                </span>
            @else
                <span class="status status-warning">
                    PREDICTION UNAVAILABLE
                </span>
            @endif

        </div>

        @if($inventory)

            <!-- AI PREDICTION RESULTS -->

            <div class="assessment-grid">

                <div class="assessment-item">
                    <small>
                        Estimated Remaining Supply Duration
                    </small>

                    <strong class="blue">
                        @if($supplyPrediction)
                            {{ number_format(
                                (float) $supplyPrediction['estimated_remaining_supply_duration_days'],
                                2
                            ) }} days
                        @else
                            Not available
                        @endif
                    </strong>
                </div>

                <div class="assessment-item">
                    <small>
                        Estimated Feed Run-Out Date
                    </small>

                    <strong class="red">
                        @if($supplyPrediction)
                            {{ \Illuminate\Support\Carbon::parse(
                                $supplyPrediction['estimated_feed_runout_date']
                            )->format('F d, Y') }}
                        @else
                            Not available
                        @endif
                    </strong>
                </div>

            </div>

            @if($supplyPredictionError)

                <div class="alert error" style="margin-top:18px;">
                    {{ $supplyPredictionError }}
                </div>

            @endif

            @if($supplyPrediction)

                <div class="notice" style="margin-top:18px;">
                    <strong>Model:</strong>
                    {{ $supplyPrediction['model'] }}

                    <br>

                    <strong>Data type:</strong>
                    {{ $supplyPrediction['data_type'] }}

                    <br><br>

                    This is an estimated prediction using a temporary
                    assumed consumption rate of 0.8 kg/day. The rate is
                    not measured by the IR sensor or servo. The model
                    uses synthetic demonstration data, so the result
                    is not a verified real-world measurement.
                </div>

            @endif

        @else

            <div class="alert error">
                Feed inventory must be initialized before generating an AI prediction.
            </div>

        @endif

    </section>

    <footer>
        SmartFeeder Feed Supply Prediction System
    </footer>

</main>

</body>
</html>
