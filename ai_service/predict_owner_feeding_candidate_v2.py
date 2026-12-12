"""Load and query the isolated v2 candidate; this module never sends commands."""

from __future__ import annotations

import json
import math
from pathlib import Path
from typing import Any

import joblib


BASE_DIR = Path(__file__).resolve().parent
MODEL_PATH = BASE_DIR / "smartfeeder_owner_feeding_candidate_v2.joblib"
METADATA_PATH = BASE_DIR / "smartfeeder_owner_feeding_metadata_v2.json"
FEATURE_SCHEMA_PATH = BASE_DIR / "smartfeeder_owner_feeding_feature_schema_v2.json"
EXPECTED_FEATURES = [
    "feeding_period",
    "sensor_state_at_decision",
    "recent_missed_rate_7d",
    "hours_since_last_completed_feeding",
]
LABELS = {0: "NO_BACKUP_NEEDED", 1: "BACKUP_NEEDED"}


def load_candidate() -> tuple[Any, dict[str, Any], dict[str, Any]]:
    """Load the separately saved v2 inference pipeline and its contracts."""
    if not MODEL_PATH.is_file() or not METADATA_PATH.is_file() or not FEATURE_SCHEMA_PATH.is_file():
        raise FileNotFoundError("The v2 candidate model or its metadata/schema is missing")

    metadata = json.loads(METADATA_PATH.read_text(encoding="utf-8"))
    schema = json.loads(FEATURE_SCHEMA_PATH.read_text(encoding="utf-8"))
    if metadata.get("features") != EXPECTED_FEATURES or schema.get("exact_required_features") != EXPECTED_FEATURES:
        raise ValueError("Saved candidate feature contract does not match the required four inputs")
    return joblib.load(MODEL_PATH), metadata, schema


def predict(features: dict[str, Any]) -> dict[str, Any]:
    """Return an experimental class label and its synthetic-policy caveats."""
    if not isinstance(features, dict) or set(features) != set(EXPECTED_FEATURES):
        raise ValueError(f"Input must contain exactly these four features: {EXPECTED_FEATURES}")

    period = features["feeding_period"]
    sensor = features["sensor_state_at_decision"]
    if period not in {"Morning", "Noon", "Afternoon"}:
        raise ValueError("feeding_period must be Morning, Noon, or Afternoon")
    if sensor not in {"FEED_DETECTED", "NO_FEED"}:
        raise ValueError("sensor_state_at_decision must be FEED_DETECTED or NO_FEED")

    try:
        missed_rate = float(features["recent_missed_rate_7d"])
        elapsed = float(features["hours_since_last_completed_feeding"])
    except (TypeError, ValueError) as error:
        raise ValueError("Numeric features must be finite numbers") from error
    if not math.isfinite(missed_rate) or not 0.0 <= missed_rate <= 1.0:
        raise ValueError("recent_missed_rate_7d must be finite and between 0 and 1")
    if not math.isfinite(elapsed) or elapsed < 0.0:
        raise ValueError("hours_since_last_completed_feeding must be a finite non-negative number")

    pipeline, metadata, _ = load_candidate()
    ordered = [[period, sensor, missed_rate, elapsed]]
    classifier = pipeline.named_steps["classifier"]
    positive_index = list(classifier.classes_).index(1)
    probability = float(pipeline.predict_proba(ordered)[0][positive_index])
    label = 1 if probability >= float(metadata["decision_threshold"]) else 0

    result = {
        "candidate": "SmartFeeder Owner-Feeding Candidate v2",
        "recommendation": LABELS[label],
        "backup_needed_probability": probability,
        "threshold": float(metadata["decision_threshold"]),
        "sensor_state_at_decision": sensor,
        "shadow_mode": True,
        "feeding_command_created": False,
        "servo_activated": False,
        "automatic_backup_feeding_enabled": False,
        "data_provenance": "SYNTHETIC SIMULATED DATA - NOT REAL FARM DATA",
    }
    if sensor == "NO_FEED":
        result["interpretation_warning"] = (
            "NO_FEED is a physical availability/safety state, not evidence that backup is unnecessary. "
            "The v2 synthetic labels assign NO_BACKUP_NEEDED to NO_FEED examples; do not treat that label "
            "as a real-world need or safety conclusion."
        )
    else:
        result["interpretation_warning"] = (
            "This is a synthetic-policy shadow recommendation only, not a feeding order or real-world need assessment."
        )
    return result
