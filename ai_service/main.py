"""FastAPI contract for the isolated SmartFeeder synthetic shadow candidate."""

from __future__ import annotations

import json
import logging
from datetime import datetime, timezone
from pathlib import Path
from threading import Lock
from typing import Literal

import joblib
import pandas as pd
from fastapi import FastAPI, HTTPException
from pydantic import BaseModel, ConfigDict, Field


logger = logging.getLogger(__name__)
v2_shadow_logger = logging.getLogger("smartfeeder.ai.v2.shadow")

app = FastAPI(
    title="SmartFeeder AI Shadow Prediction API",
    version="2.0.0",
)

BASE_DIR = Path(__file__).resolve().parent
MODEL_PATH = BASE_DIR / "smartfeeder_backup_model_candidate_synthetic_v1.joblib"
INFO_PATH = BASE_DIR / "smartfeeder_candidate_synthetic_v1_metadata.json"

EXPECTED_FEATURES = [
    "feeding_period",
    "sensor_state_at_decision",
    "recent_missed_rate_7d",
    "hours_since_last_completed_feeding",
]

model = joblib.load(MODEL_PATH)
with INFO_PATH.open(encoding="utf-8") as metadata_file:
    model_info = json.load(metadata_file)

FEATURES = model_info.get("features")
if FEATURES != EXPECTED_FEATURES:
    raise RuntimeError("Candidate metadata feature order does not match the API contract")
if model_info.get("automatic_backup_feeding_enabled") is not False:
    raise RuntimeError("The synthetic candidate must remain shadow-only")

THRESHOLD = float(model_info["threshold"])
MODEL_VERSION = model_info["candidate_name"]
DATA_PROVENANCE = model_info["data_provenance"]
V2_MODEL_VERSION = "SmartFeeder Owner-Feeding Backup Recommendation Candidate v2"
V2_DATA_PROVENANCE = "SYNTHETIC SIMULATED DATA - NOT REAL FARM DATA"
V2_SHADOW_LOG_PATH = BASE_DIR / "logs" / "v2_shadow_predictions.jsonl"
_v2_log_lock = Lock()

try:
    from .predict_owner_feeding_candidate_v2 import predict as predict_v2
except ImportError:  # Support `uvicorn main:app` from the ai_service directory.
    from predict_owner_feeding_candidate_v2 import predict as predict_v2


class FeedingPrediction(BaseModel):
    """The exact four-feature candidate request; extra fields are rejected."""

    model_config = ConfigDict(extra="forbid")

    feeding_period: Literal["Morning", "Noon", "Afternoon"]
    sensor_state_at_decision: Literal["FEED_DETECTED", "NO_FEED"]
    recent_missed_rate_7d: float = Field(ge=0, le=1)
    hours_since_last_completed_feeding: float = Field(gt=0)


class V2ShadowPredictionRequest(BaseModel):
    """Exact four-feature v2 request. Missing and extra keys are rejected."""

    model_config = ConfigDict(extra="forbid")

    feeding_period: Literal["Morning", "Noon", "Afternoon"]
    sensor_state_at_decision: Literal["FEED_DETECTED", "NO_FEED"]
    recent_missed_rate_7d: float = Field(ge=0, le=1, allow_inf_nan=False)
    hours_since_last_completed_feeding: float = Field(ge=0, allow_inf_nan=False)


def _record_v2_shadow_event(event: dict[str, object]) -> None:
    """Append v2-only JSONL audit data; never writes to feeding history."""
    record = {
        "recorded_at_utc": datetime.now(timezone.utc).isoformat(),
        "model_version": V2_MODEL_VERSION,
        "shadow_mode": True,
        **event,
    }
    try:
        V2_SHADOW_LOG_PATH.parent.mkdir(parents=True, exist_ok=True)
        serialized = json.dumps(record, allow_nan=False, separators=(",", ":"))
        with _v2_log_lock:
            with V2_SHADOW_LOG_PATH.open("a", encoding="utf-8") as log_file:
                log_file.write(serialized + "\n")
    except OSError:
        # Prediction remains shadow-only even when local audit logging fails.
        v2_shadow_logger.exception("Unable to append the v2 shadow prediction log")


@app.get("/")
def home() -> dict[str, str | bool]:
    return {
        "message": "SmartFeeder AI shadow prediction API is running",
        "model": MODEL_VERSION,
        "data_provenance": DATA_PROVENANCE,
        "shadow_mode": True,
        "automatic_backup_feeding_enabled": False,
    }


@app.get("/health")
def health() -> dict[str, str | bool]:
    return {
        "status": "healthy",
        "model": MODEL_VERSION,
        "data_provenance": DATA_PROVENANCE,
        "shadow_mode": True,
        "automatic_backup_feeding_enabled": False,
    }


@app.post("/predict")
def predict(data: FeedingPrediction) -> dict[str, str | bool | int | float]:
    try:
        input_data = data.model_dump()
        input_frame = pd.DataFrame(
            [[input_data[feature] for feature in FEATURES]],
            columns=FEATURES,
        )

        probability = float(model.predict_proba(input_frame)[0][1])
        recommendation = int(probability >= THRESHOLD)

        return {
            "success": True,
            "model_version": MODEL_VERSION,
            "data_provenance": DATA_PROVENANCE,
            "shadow_mode": True,
            "automatic_backup_feeding_enabled": False,
            "feeding_command_created": False,
            "backup_recommended": recommendation,
            "backup_probability": round(probability, 4),
            "threshold": round(THRESHOLD, 4),
            "recommendation": (
                "Backup recommended (shadow only)"
                if recommendation
                else "No backup recommended (shadow only)"
            ),
        }
    except Exception as error:
        logger.exception("Synthetic shadow prediction failed")
        raise HTTPException(
            status_code=500,
            detail="Unable to generate a shadow prediction.",
        ) from error


@app.post("/v2/shadow-predictions")
def predict_v2_shadow(data: V2ShadowPredictionRequest) -> dict[str, object]:
    """Predict only for a missed owner period; this route never triggers actions."""
    input_data = data.model_dump()

    # NO_FEED is a physical availability/safety condition. The v2 training
    # labels assign it class 0, but that synthetic assumption is not a valid
    # real-world conclusion. Do not consult the model in this state.
    if data.sensor_state_at_decision == "NO_FEED":
        response: dict[str, object] = {
            "success": True,
            "model_version": V2_MODEL_VERSION,
            "candidate_status": "EXPERIMENTAL_SYNTHETIC_RESEARCH",
            "data_provenance": V2_DATA_PROVENANCE,
            "mode": "SHADOW",
            "prediction_status": "SAFETY_BLOCKED",
            "recommendation": None,
            "backup_needed_probability": None,
            "confidence": None,
            "sensor_state_at_decision": "NO_FEED",
            "safety_blocked": True,
            "message": "AI decision unavailable: feed availability must be checked. The synthetic NO_BACKUP_NEEDED label is not evidence that backup is unnecessary. No feeding command is authorized.",
            "feeding_command_created": False,
            "hardware_action_triggered": False,
            "automatic_backup_feeding_enabled": False,
        }
        _record_v2_shadow_event({
            "event_type": "safety_blocked",
            "request": input_data,
            "recommendation": None,
        })
        return response

    try:
        result = predict_v2(input_data)
    except (FileNotFoundError, OSError, ValueError) as error:
        v2_shadow_logger.exception("V2 candidate could not be loaded or queried")
        _record_v2_shadow_event({
            "event_type": "candidate_unavailable",
            "request": input_data,
            "error_type": type(error).__name__,
        })
        raise HTTPException(
            status_code=503,
            detail="The v2 research candidate is unavailable; no prediction was produced.",
        ) from error
    except Exception as error:
        v2_shadow_logger.exception("V2 shadow prediction failed")
        _record_v2_shadow_event({
            "event_type": "prediction_error",
            "request": input_data,
            "error_type": type(error).__name__,
        })
        raise HTTPException(
            status_code=500,
            detail="Unable to generate a v2 shadow prediction.",
        ) from error

    probability = float(result["backup_needed_probability"])
    recommendation = str(result["recommendation"])
    response = {
        "success": True,
        "model_version": V2_MODEL_VERSION,
        "candidate_status": "EXPERIMENTAL_SYNTHETIC_RESEARCH",
        "data_provenance": V2_DATA_PROVENANCE,
        "mode": "SHADOW",
        "prediction_status": "AVAILABLE",
        "recommendation": recommendation,
        "backup_needed_probability": round(probability, 6),
        "confidence": round(max(probability, 1.0 - probability), 6),
        "threshold": round(float(result["threshold"]), 6),
        "sensor_state_at_decision": "FEED_DETECTED",
        "safety_blocked": False,
        "interpretation_warning": result["interpretation_warning"],
        "feeding_command_created": False,
        "hardware_action_triggered": False,
        "automatic_backup_feeding_enabled": False,
    }
    _record_v2_shadow_event({
        "event_type": "prediction_available",
        "request": input_data,
        "recommendation": recommendation,
        "backup_needed_probability": round(probability, 6),
        "confidence": round(max(probability, 1.0 - probability), 6),
    })
    return response
