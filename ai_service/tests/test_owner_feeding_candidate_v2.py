from __future__ import annotations

import csv
import unittest
from pathlib import Path

from ai_service.predict_owner_feeding_candidate_v2 import (
    EXPECTED_FEATURES,
    load_candidate,
    predict,
)


ROOT = Path(__file__).resolve().parents[2]
DATASET = ROOT / "ai_service" / "datasets" / "smartfeeder_owner_feeding_dataset_v2.csv"


class OwnerFeedingCandidateV2Tests(unittest.TestCase):
    def test_saved_model_loads_with_the_exact_four_feature_contract(self) -> None:
        pipeline, metadata, schema = load_candidate()
        self.assertIsNotNone(pipeline)
        self.assertEqual(EXPECTED_FEATURES, metadata["features"])
        self.assertEqual(EXPECTED_FEATURES, schema["exact_required_features"])
        self.assertEqual("DecisionTreeClassifier", pipeline.named_steps["classifier"].__class__.__name__)

    def test_prediction_returns_one_of_the_two_named_shadow_recommendations(self) -> None:
        sample = {
            "feeding_period": "Morning",
            "sensor_state_at_decision": "FEED_DETECTED",
            "recent_missed_rate_7d": 0.4,
            "hours_since_last_completed_feeding": 15.25,
        }
        result = predict(sample)

        self.assertIn(result["recommendation"], {"BACKUP_NEEDED", "NO_BACKUP_NEEDED"})
        self.assertTrue(result["shadow_mode"])
        self.assertFalse(result["feeding_command_created"])
        self.assertFalse(result["servo_activated"])
        self.assertFalse(result["automatic_backup_feeding_enabled"])

    def test_no_feed_output_does_not_claim_backup_is_unnecessary(self) -> None:
        result = predict({
            "feeding_period": "Noon",
            "sensor_state_at_decision": "NO_FEED",
            "recent_missed_rate_7d": 0.0,
            "hours_since_last_completed_feeding": 5.166667,
        })

        self.assertIn("NO_FEED is a physical availability/safety state", result["interpretation_warning"])
        self.assertIn("not evidence that backup is unnecessary", result["interpretation_warning"])

    def test_input_rejects_missing_or_additional_features(self) -> None:
        exact = {
            "feeding_period": "Afternoon",
            "sensor_state_at_decision": "FEED_DETECTED",
            "recent_missed_rate_7d": 0.1,
            "hours_since_last_completed_feeding": 4.666667,
        }
        with self.assertRaises(ValueError):
            predict({key: value for key, value in exact.items() if key != "feeding_period"})
        with self.assertRaises(ValueError):
            predict({**exact, "chicken_count": 10})

    def test_saved_candidate_predicts_eligible_rows_from_the_v2_csv(self) -> None:
        with DATASET.open(newline="", encoding="utf-8") as source:
            eligible = [row for row in csv.DictReader(source) if row["missed_feeding_eligible"] == "TRUE"]

        self.assertGreaterEqual(len(eligible), 20)
        for row in eligible[:20]:
            features = {
                "feeding_period": row["feeding_period"],
                "sensor_state_at_decision": row["sensor_state_at_decision"],
                "recent_missed_rate_7d": float(row["recent_missed_rate_7d"]),
                "hours_since_last_completed_feeding": float(row["hours_since_last_completed_feeding"]),
            }
            self.assertIn(predict(features)["recommendation"], {"BACKUP_NEEDED", "NO_BACKUP_NEEDED"})


if __name__ == "__main__":
    unittest.main()
