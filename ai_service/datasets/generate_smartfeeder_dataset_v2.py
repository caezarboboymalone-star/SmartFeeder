"""Generate and validate SmartFeeder owner-feeding workflow dataset v2.

This creates simulated event histories only. It never loads or writes model
artifacts, Laravel files, databases, or ESP32 firmware.
"""

from __future__ import annotations

import argparse
import csv
import hashlib
import random
from collections import Counter, defaultdict, deque
from datetime import date, datetime, time, timedelta
from pathlib import Path


SEED = 20261205
SCENARIO_COUNT = 200
OBSERVED_DAYS = 35
HISTORY_DAYS = 7
PERIODS = (
    ("Morning", time(7, 0)),
    ("Noon", time(12, 0)),
    ("Afternoon", time(16, 30)),
)
COMPLETION_PROBABILITY = {"Morning": 0.84, "Noon": 0.80, "Afternoon": 0.86}
LATE_COMPLETION_PROBABILITY = 0.12
START_DATE = date(2026, 1, 1)
OUTPUT_PATH = Path(__file__).with_name("smartfeeder_owner_feeding_dataset_v2.csv")

MODEL_FEATURES = (
    "feeding_period",
    "sensor_state_at_decision",
    "recent_missed_rate_7d",
    "hours_since_last_completed_feeding",
)
FIELDS = (
    "record_id",
    "data_provenance",
    "scenario_id",
    "scenario_split",
    "scenario_day_index",
    "period_index",
    "expected_owner_feeding_at",
    "feeding_period",
    "manual_feeding_status",
    "manual_feeding_completion_at",
    "grace_deadline_at",
    "missed_feeding_eligible",
    "ai_decision_at",
    "sensor_reading_at",
    "sensor_state_at_decision",
    "recent_missed_rate_7d",
    "hours_since_last_completed_feeding",
    "backup_recommended",
    "history_window_missed_flags",
    "last_successful_manual_feeding_at",
)
PROVENANCE = "SYNTHETIC SIMULATED DATA - NOT REAL FARM DATA"


def scenario_split(scenario_number: int) -> str:
    """Keep every row from a scenario in exactly one evaluation partition."""
    if scenario_number <= 140:
        return "train"
    if scenario_number <= 170:
        return "validation"
    return "test"


def timestamp(value: datetime | None) -> str:
    return value.strftime("%Y-%m-%d %H:%M:%S") if value else ""


def recommendation(
    period: str,
    sensor_state: str,
    missed_rate: float,
    hours_since_last: float,
) -> int:
    """Apply the fully synthetic, deterministic recommendation policy.

    NO_FEED means the feeder's local safety gate cannot execute feeding, so
    this policy does not recommend a backup feed in that state.
    """
    if sensor_state != "FEED_DETECTED":
        return 0

    urgent_morning_gap = period == "Morning" and hours_since_last >= 12.0
    prolonged_gap = hours_since_last >= 18.0
    repeated_misses = missed_rate >= 0.30 and hours_since_last >= 8.0

    return int(urgent_morning_gap or prolonged_gap or repeated_misses)


def owner_completion(
    rng: random.Random,
    expected_at: datetime,
    period: str,
) -> datetime | None:
    """Simulate an owner's manual website feeding within the 10-minute grace."""
    if rng.random() >= COMPLETION_PROBABILITY[period]:
        return None

    # Both ends are inclusive: a completion at the grace deadline counts.
    return expected_at + timedelta(seconds=rng.randint(0, 600))


def generate_scenario(scenario_number: int) -> list[dict[str, str]]:
    rng = random.Random(SEED + scenario_number * 1_000_003)
    history_outcomes: deque[str] = deque(maxlen=21)

    # A known successful manual feeding anchors elapsed-time calculations.
    last_successful = datetime.combine(START_DATE - timedelta(days=15), time(16, 30))
    last_successful += timedelta(seconds=rng.randint(0, 600))

    # Simulate seven complete pre-observation days so the first exported row
    # has a full, auditable 21-period (seven-day) history window.
    for day_offset in range(-HISTORY_DAYS, 0):
        for period, period_time in PERIODS:
            expected_at = datetime.combine(START_DATE + timedelta(days=day_offset), period_time)
            completion_at = owner_completion(rng, expected_at, period)
            if completion_at is None:
                history_outcomes.append("M")
            else:
                history_outcomes.append("C")
                last_successful = completion_at

    rows: list[dict[str, str]] = []
    split = scenario_split(scenario_number)

    for day_index in range(OBSERVED_DAYS):
        current_date = START_DATE + timedelta(days=day_index)

        for period_index, (period, period_time) in enumerate(PERIODS):
            expected_at = datetime.combine(current_date, period_time)
            grace_deadline = expected_at + timedelta(minutes=10)
            completion_at = owner_completion(rng, expected_at, period)
            eligible = completion_at is None

            # Snapshot only the history that existed before this period.
            history_flags = "".join(history_outcomes)
            if len(history_flags) != 21:
                raise AssertionError("A full seven-day history is required before dataset observation.")

            last_success_before_period = last_successful
            sensor_state = ""
            sensor_reading_at: datetime | None = None
            recent_missed_rate = ""
            elapsed_hours = ""
            ai_decision_at: datetime | None = None
            backup_label = ""

            if eligible:
                ai_decision_at = grace_deadline
                sensor_reading_at = ai_decision_at
                recent_rate_value = history_flags.count("M") / 21
                elapsed_value = (ai_decision_at - last_successful).total_seconds() / 3600

                # Synthetic sensor observation is sampled at the decision
                # timestamp. Its NO_FEED probability rises with elapsed time
                # and recent misses; it is not a feed-weight measurement.
                no_feed_probability = min(
                    0.10 + 0.018 * elapsed_value + 0.15 * recent_rate_value,
                    0.85,
                )
                sensor_state = "NO_FEED" if rng.random() < no_feed_probability else "FEED_DETECTED"
                recent_missed_rate = f"{recent_rate_value:.6f}"
                elapsed_hours = f"{elapsed_value:.6f}"
                backup_label = str(
                    recommendation(
                        period,
                        sensor_state,
                        float(recent_missed_rate),
                        float(elapsed_hours),
                    )
                )

            # A later owner action cannot erase missed-period eligibility or
            # alter the already-taken AI snapshot, but it becomes the latest
            # successful feeding for subsequent periods.
            if eligible and rng.random() < LATE_COMPLETION_PROBABILITY:
                if period_index < len(PERIODS) - 1:
                    next_expected = datetime.combine(current_date, PERIODS[period_index + 1][1])
                else:
                    next_expected = datetime.combine(current_date + timedelta(days=1), PERIODS[0][1])
                latest_safe_second = int((next_expected - grace_deadline).total_seconds()) - 1
                completion_at = grace_deadline + timedelta(seconds=rng.randint(1, latest_safe_second))

            rows.append({
                "record_id": f"V2-S{scenario_number:03d}-D{day_index:02d}-P{period_index}",
                "data_provenance": PROVENANCE,
                "scenario_id": f"V2-S{scenario_number:03d}",
                "scenario_split": split,
                "scenario_day_index": str(day_index),
                "period_index": str(period_index),
                "expected_owner_feeding_at": timestamp(expected_at),
                "feeding_period": period,
                "manual_feeding_status": "MISSED" if eligible else "COMPLETED",
                "manual_feeding_completion_at": timestamp(completion_at),
                "grace_deadline_at": timestamp(grace_deadline),
                "missed_feeding_eligible": str(eligible).upper(),
                "ai_decision_at": timestamp(ai_decision_at),
                "sensor_reading_at": timestamp(sensor_reading_at),
                "sensor_state_at_decision": sensor_state,
                "recent_missed_rate_7d": recent_missed_rate,
                "hours_since_last_completed_feeding": elapsed_hours,
                "backup_recommended": backup_label,
                "history_window_missed_flags": history_flags,
                "last_successful_manual_feeding_at": timestamp(last_success_before_period),
            })

            if eligible:
                history_outcomes.append("M")
                if completion_at is not None:
                    last_successful = completion_at
            else:
                history_outcomes.append("C")
                last_successful = completion_at

    return rows


def validate_rows(rows: list[dict[str, str]]) -> dict[str, object]:
    expected_rows = SCENARIO_COUNT * OBSERVED_DAYS * len(PERIODS)
    if len(rows) != expected_rows:
        raise ValueError(f"Expected {expected_rows} rows; found {len(rows)}")

    if any(set(row) != set(FIELDS) for row in rows):
        raise ValueError("CSV fields do not match the v2 schema")
    if any(row["data_provenance"] != PROVENANCE for row in rows):
        raise ValueError("A row is missing the synthetic-data disclosure")
    if len({row["record_id"] for row in rows}) != len(rows):
        raise ValueError("Duplicate record_id found")

    by_scenario: dict[str, list[dict[str, str]]] = defaultdict(list)
    key_counts: Counter[tuple[str, str]] = Counter()
    scenario_partitions: dict[str, set[str]] = defaultdict(set)
    model_labels_by_features: dict[tuple[str, str, str, str], set[str]] = defaultdict(set)
    class_counts: Counter[str] = Counter()
    eligible_count = 0
    completed_count = 0
    late_completion_count = 0

    for row in rows:
        by_scenario[row["scenario_id"]].append(row)
        key_counts[(row["scenario_id"], row["expected_owner_feeding_at"])] += 1
        scenario_partitions[row["scenario_id"]].add(row["scenario_split"])

        expected = datetime.strptime(row["expected_owner_feeding_at"], "%Y-%m-%d %H:%M:%S")
        deadline = datetime.strptime(row["grace_deadline_at"], "%Y-%m-%d %H:%M:%S")
        completion = datetime.strptime(row["manual_feeding_completion_at"], "%Y-%m-%d %H:%M:%S") if row["manual_feeding_completion_at"] else None
        decision = datetime.strptime(row["ai_decision_at"], "%Y-%m-%d %H:%M:%S") if row["ai_decision_at"] else None
        sensor_reading_at = datetime.strptime(row["sensor_reading_at"], "%Y-%m-%d %H:%M:%S") if row["sensor_reading_at"] else None
        last_success = datetime.strptime(row["last_successful_manual_feeding_at"], "%Y-%m-%d %H:%M:%S")

        day_index = int(row["scenario_day_index"])
        period_index = int(row["period_index"])
        period, period_time = PERIODS[period_index]
        expected_from_scenario = datetime.combine(START_DATE + timedelta(days=day_index), period_time)
        if expected != expected_from_scenario or row["feeding_period"] != period:
            raise ValueError(f"Incorrect expected owner period timestamp: {row['record_id']}")
        if deadline != expected + timedelta(minutes=10):
            raise ValueError(f"Incorrect grace deadline: {row['record_id']}")
        if len(row["history_window_missed_flags"]) != 21 or set(row["history_window_missed_flags"]) - {"C", "M"}:
            raise ValueError(f"Malformed seven-day history window: {row['record_id']}")

        eligible = row["missed_feeding_eligible"] == "TRUE"
        if eligible:
            eligible_count += 1
            if (completion is not None and completion <= deadline) or row["manual_feeding_status"] != "MISSED":
                raise ValueError(f"A within-grace manual feed was marked eligible: {row['record_id']}")
            if completion is not None:
                next_expected = expected + timedelta(seconds=(5 * 3600 if period_index == 0 else 4 * 3600 + 30 * 60 if period_index == 1 else 14 * 3600 + 30 * 60))
                if completion >= next_expected:
                    raise ValueError(f"A late manual feed must precede the next owner period: {row['record_id']}")
                late_completion_count += 1
            if decision != deadline:
                raise ValueError(f"AI decision must occur at the grace deadline: {row['record_id']}")
            if sensor_reading_at != decision:
                raise ValueError(f"Sensor state must be sampled at the AI decision time: {row['record_id']}")
            if row["sensor_state_at_decision"] not in {"FEED_DETECTED", "NO_FEED"}:
                raise ValueError(f"Invalid decision-time sensor state: {row['record_id']}")
            if row["backup_recommended"] not in {"0", "1"}:
                raise ValueError(f"An eligible decision is missing its target label: {row['record_id']}")

            expected_rate = row["history_window_missed_flags"].count("M") / 21
            rate = float(row["recent_missed_rate_7d"])
            if abs(rate - expected_rate) > 0.000001:
                raise ValueError(f"Incorrect seven-day missed rate: {row['record_id']}")

            elapsed = (decision - last_success).total_seconds() / 3600
            elapsed_feature = float(row["hours_since_last_completed_feeding"])
            if last_success > decision or abs(elapsed_feature - elapsed) > 0.000001:
                raise ValueError(f"Incorrect elapsed-time feature: {row['record_id']}")

            recomputed_label = recommendation(period, row["sensor_state_at_decision"], rate, elapsed_feature)
            if int(row["backup_recommended"]) != recomputed_label:
                raise ValueError(f"Target does not match the declared deterministic policy: {row['record_id']}")

            feature_key = tuple(row[name] for name in MODEL_FEATURES)
            model_labels_by_features[feature_key].add(row["backup_recommended"])
            class_counts[row["backup_recommended"]] += 1
        else:
            completed_count += 1
            if completion is None or not expected <= completion <= deadline:
                raise ValueError(f"A manual completion is outside its grace period: {row['record_id']}")
            if row["manual_feeding_status"] != "COMPLETED" or decision is not None:
                raise ValueError(f"Completed manual feeding must skip AI evaluation: {row['record_id']}")
            if any(row[name] for name in ("sensor_reading_at", "sensor_state_at_decision", "recent_missed_rate_7d", "hours_since_last_completed_feeding", "backup_recommended")):
                raise ValueError(f"Completed period has AI-only fields populated: {row['record_id']}")

    if len(by_scenario) != SCENARIO_COUNT:
        raise ValueError("Unexpected number of independent scenarios")
    if any(count != 1 for count in key_counts.values()):
        raise ValueError("Duplicate scenario-period event found")
    if any(len(partitions) != 1 for partitions in scenario_partitions.values()):
        raise ValueError("A scenario crosses data partitions")

    split_scenarios = Counter(next(iter(parts)) for parts in scenario_partitions.values())
    if split_scenarios != {"train": 140, "validation": 30, "test": 30}:
        raise ValueError(f"Unexpected scenario split: {split_scenarios}")
    if any(len(scenario_rows) != OBSERVED_DAYS * len(PERIODS) for scenario_rows in by_scenario.values()):
        raise ValueError("A scenario is missing chronological period rows")

    signature_to_scenario: dict[tuple[str, ...], str] = {}
    for scenario_id, scenario_rows in by_scenario.items():
        scenario_rows.sort(key=lambda row: (int(row["scenario_day_index"]), int(row["period_index"])))
        outcomes = tuple(
            row["manual_feeding_status"] + ":" + row["sensor_state_at_decision"] + ":" + row["backup_recommended"]
            for row in scenario_rows
        )
        previous_id = signature_to_scenario.get(outcomes)
        if previous_id is not None:
            raise ValueError(f"Duplicate simulated scenario histories: {previous_id} and {scenario_id}")
        signature_to_scenario[outcomes] = scenario_id

        for index, row in enumerate(scenario_rows):
            if index > 0:
                previous = scenario_rows[index - 1]
                expected_flags = previous["history_window_missed_flags"][1:] + ("M" if previous["missed_feeding_eligible"] == "TRUE" else "C")
                if row["history_window_missed_flags"] != expected_flags:
                    raise ValueError(f"Chronological seven-day history does not roll forward: {row['record_id']}")

                expected_last_success = previous["manual_feeding_completion_at"] or previous["last_successful_manual_feeding_at"]
                if row["last_successful_manual_feeding_at"] != expected_last_success:
                    raise ValueError(f"Manual completion did not update subsequent history: {row['record_id']}")

    conflicting_vectors = [key for key, labels in model_labels_by_features.items() if len(labels) != 1]
    if conflicting_vectors:
        raise ValueError(f"Identical model inputs have conflicting labels: {len(conflicting_vectors)} vectors")
    if not class_counts.get("0") or not class_counts.get("1"):
        raise ValueError(f"Both label classes are required; observed {class_counts}")

    missing_feature_values = sum(
        1
        for row in rows
        if row["missed_feeding_eligible"] == "TRUE"
        and any(not row[name].strip() for name in (*MODEL_FEATURES, "backup_recommended"))
    )
    if missing_feature_values:
        raise ValueError(f"Eligible AI rows contain {missing_feature_values} missing feature/target values")

    conditional_fields = {
        "manual_feeding_completion_at",
        "ai_decision_at",
        "sensor_reading_at",
        "sensor_state_at_decision",
        "recent_missed_rate_7d",
        "hours_since_last_completed_feeding",
        "backup_recommended",
    }
    required_fields = set(FIELDS) - conditional_fields
    missing_required_values = sum(
        1 for row in rows if any(not row[field].strip() for field in required_fields)
    )
    if missing_required_values:
        raise ValueError(f"Found {missing_required_values} rows with missing non-conditional values")

    split_rows = Counter(row["scenario_split"] for row in rows)
    split_eligible = Counter(row["scenario_split"] for row in rows if row["missed_feeding_eligible"] == "TRUE")
    split_labels: dict[str, Counter[str]] = defaultdict(Counter)
    for row in rows:
        if row["missed_feeding_eligible"] == "TRUE":
            split_labels[row["scenario_split"]][row["backup_recommended"]] += 1

    return {
        "row_count": len(rows),
        "scenario_count": len(by_scenario),
        "completed_periods": completed_count,
        "eligible_missed_periods": eligible_count,
        "late_manual_completions_after_deadline": late_completion_count,
        "class_counts": dict(class_counts),
        "scenario_split_counts": dict(split_scenarios),
        "row_split_counts": dict(split_rows),
        "eligible_split_counts": dict(split_eligible),
        "label_split_counts": {split: dict(counts) for split, counts in split_labels.items()},
        "distinct_model_feature_vectors": len(model_labels_by_features),
        "conflicting_duplicate_feature_vectors": len(conflicting_vectors),
        "duplicate_scenario_histories": 0,
        "missing_eligible_feature_values": missing_feature_values,
        "missing_required_values": missing_required_values,
    }


def main() -> None:
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument("--force", action="store_true", help="Replace only this v2 CSV output if it already exists")
    args = parser.parse_args()

    if OUTPUT_PATH.exists() and not args.force:
        raise SystemExit(f"Refusing to overwrite existing v2 dataset: {OUTPUT_PATH}. Use --force intentionally.")

    rows = [row for scenario in range(1, SCENARIO_COUNT + 1) for row in generate_scenario(scenario)]
    validation = validate_rows(rows)

    with OUTPUT_PATH.open("w", newline="", encoding="utf-8") as csv_file:
        writer = csv.DictWriter(csv_file, fieldnames=FIELDS)
        writer.writeheader()
        writer.writerows(rows)

    digest = hashlib.sha256(OUTPUT_PATH.read_bytes()).hexdigest()
    print(f"Output: {OUTPUT_PATH}")
    print(f"SHA-256: {digest}")
    print(f"Seed: {SEED}")
    print("Validation: PASS")
    for key, value in validation.items():
        print(f"{key}: {value}")
    print(f"Model features (eligible rows only): {', '.join(MODEL_FEATURES)}")


if __name__ == "__main__":
    main()
