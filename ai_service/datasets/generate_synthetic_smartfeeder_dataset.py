"""Generate a reproducible synthetic SmartFeeder missed-feeding dataset.

This script creates simulated examples only. It does not load or modify the
existing SmartFeeder model, model metadata, Laravel application, or database.
"""

from __future__ import annotations

import csv
import math
import random
from pathlib import Path


SEED = 20261202
RECORD_COUNT = 1_200
HISTORY_PERIODS = 21  # Three scheduled periods per day for seven prior days.
OUTPUT_PATH = Path(__file__).with_name("smartfeeder_missed_feeding_synthetic_v1.csv")

FEEDING_PERIODS = ("Morning", "Noon", "Afternoon")
PERIOD_GAP_HOURS = {
    "Morning": 14.5,  # 4:30 PM previous day to 7:00 AM.
    "Noon": 5.0,      # 7:00 AM to 12:00 PM.
    "Afternoon": 4.5, # 12:00 PM to 4:30 PM.
}
PERIOD_MISSED_GAP_HOURS = 4.75

FIELDS = (
    "record_id",
    "data_provenance",
    "feeding_period",
    "sensor_state_at_decision",
    "recent_missed_rate_7d",
    "hours_since_last_completed_feeding",
    "backup_recommended",
)


def sigmoid(value: float) -> float:
    """Convert a synthetic risk score to a probability."""
    if value >= 0:
        return 1.0 / (1.0 + math.exp(-value))
    exp_value = math.exp(value)
    return exp_value / (1.0 + exp_value)


def generate_record(rng: random.Random, index: int) -> dict[str, object]:
    """Create one synthetic missed-period example and its simulated label."""
    feeding_period = rng.choice(FEEDING_PERIODS)

    prior_missed_count = sum(
        rng.random() < 0.16 for _ in range(HISTORY_PERIODS)
    )
    recent_missed_rate = prior_missed_count / HISTORY_PERIODS

    consecutive_missed_periods = 0
    while consecutive_missed_periods < 4 and rng.random() < 0.32:
        consecutive_missed_periods += 1

    hours_since_last_completed = (
        PERIOD_GAP_HOURS[feeding_period]
        + consecutive_missed_periods * PERIOD_MISSED_GAP_HOURS
    )

    # The sensor indicates only presence/absence. It does not estimate weight.
    no_feed_probability = min(
        0.18 + 0.72 * (hours_since_last_completed / 32.0),
        0.90,
    )
    sensor_state = (
        "NO_FEED"
        if rng.random() < no_feed_probability
        else "FEED_DETECTED"
    )

    # These coefficients are declared simulation assumptions, not learned from
    # farm data. A Bernoulli draw represents uncertainty in the toy scenario.
    risk_score = (
        -1.40
        + 2.30 * (sensor_state == "NO_FEED")
        + 2.00 * recent_missed_rate
        + 0.045 * max(hours_since_last_completed - 8.0, 0.0)
    )
    backup_probability = sigmoid(risk_score)
    backup_recommended = int(rng.random() < backup_probability)

    return {
        "record_id": f"SIM-{index:04d}",
        "data_provenance": "SYNTHETIC SIMULATED DATA",
        "feeding_period": feeding_period,
        "sensor_state_at_decision": sensor_state,
        "recent_missed_rate_7d": f"{recent_missed_rate:.6f}",
        "hours_since_last_completed_feeding": f"{hours_since_last_completed:.2f}",
        "backup_recommended": backup_recommended,
    }


def main() -> None:
    rng = random.Random(SEED)
    records = [generate_record(rng, index) for index in range(1, RECORD_COUNT + 1)]

    with OUTPUT_PATH.open("w", newline="", encoding="utf-8") as csv_file:
        writer = csv.DictWriter(csv_file, fieldnames=FIELDS)
        writer.writeheader()
        writer.writerows(records)

    positive_count = sum(int(record["backup_recommended"]) for record in records)
    negative_count = RECORD_COUNT - positive_count
    print(f"Output: {OUTPUT_PATH}")
    print(f"Records: {len(records)}")
    print(f"Seed: {SEED}")
    print(f"Class counts: 0={negative_count}, 1={positive_count}")
    print("Sample records:")
    for record in records[:5]:
        print(record)


if __name__ == "__main__":
    main()
