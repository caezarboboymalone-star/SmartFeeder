import math
from datetime import date, timedelta
from pathlib import Path

import joblib
import pandas as pd
from fastapi import FastAPI, HTTPException
from pydantic import BaseModel, Field

BASE_DIR = Path(__file__).resolve().parent
MODEL_PATH = BASE_DIR / "smartfeeder_supply_duration_model.joblib"

model = joblib.load(MODEL_PATH)

EXPECTED_FEATURES = [
    "current_feed_stock_kg",
    "assumed_daily_consumption_kg",
]

if list(model.feature_names_in_) != EXPECTED_FEATURES:
    raise RuntimeError("Model feature order does not match API contract.")

app = FastAPI(
    title="SmartFeeder Feed Supply Prediction API",
    version="1.0.0",
)

class SupplyPredictionRequest(BaseModel):
    current_feed_stock_kg: float = Field(gt=0, le=10000)
    assumed_daily_consumption_kg: float = Field(gt=0, le=1000)

@app.get("/")
def home():
    return {
        "status": "running",
        "service": "SmartFeeder Supply Prediction API",
        "model": "RandomForestRegressor",
        "data_type": "synthetic demonstration data",
    }

@app.get("/health")
def health():
    return {"status": "healthy", "model_loaded": True}

@app.post("/predict")
def predict(data: SupplyPredictionRequest):
    try:
        input_frame = pd.DataFrame([{
            "current_feed_stock_kg": data.current_feed_stock_kg,
            "assumed_daily_consumption_kg":
                data.assumed_daily_consumption_kg,
        }], columns=EXPECTED_FEATURES)

        predicted_days = float(model.predict(input_frame)[0])

        if not math.isfinite(predicted_days) or predicted_days <= 0:
            raise ValueError("Model returned an invalid duration.")

        runout_days = math.ceil(predicted_days)
        runout_date = date.today() + timedelta(days=runout_days)

        return {
            "success": True,
            "model": "RandomForestRegressor",
            "data_type": "synthetic demonstration data",
            "estimated_remaining_supply_duration_days":
                round(predicted_days, 2),
            "estimated_feed_runout_date":
                runout_date.isoformat(),
            "assumptions": {
                "current_feed_stock_kg": data.current_feed_stock_kg,
                "assumed_daily_consumption_kg":
                    data.assumed_daily_consumption_kg,
            },
            "warning": (
                "Estimates are based on synthetic demonstration data "
                "and an owner-configured daily consumption assumption. "
                "They are not measured consumption values."
            ),
        }

    except Exception as error:
        raise HTTPException(
            status_code=500,
            detail="Unable to generate feed supply prediction.",
        ) from error
