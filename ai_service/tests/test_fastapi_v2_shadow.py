from __future__ import annotations

import json
import tempfile
import unittest
import asyncio
from pathlib import Path
from unittest.mock import patch

from ai_service import main as fastapi_main


class FastApiV2ShadowTests(unittest.TestCase):
    def setUp(self) -> None:
        self.temporary_directory = tempfile.TemporaryDirectory()
        self.previous_log_path = fastapi_main.V2_SHADOW_LOG_PATH
        fastapi_main.V2_SHADOW_LOG_PATH = Path(self.temporary_directory.name) / "v2_shadow_predictions.jsonl"
        self.valid_request = {
            "feeding_period": "Morning",
            "sensor_state_at_decision": "FEED_DETECTED",
            "recent_missed_rate_7d": 0.4,
            "hours_since_last_completed_feeding": 15.25,
        }

    def post_json(self, path: str, body: dict[str, object]) -> tuple[int, dict[str, object]]:
        async def invoke() -> tuple[int, dict[str, object]]:
            request_body = json.dumps(body, allow_nan=False).encode("utf-8")
            sent: list[dict[str, object]] = []
            received = False

            async def receive() -> dict[str, object]:
                nonlocal received
                if not received:
                    received = True
                    return {"type": "http.request", "body": request_body, "more_body": False}
                return {"type": "http.disconnect"}

            async def send(message: dict[str, object]) -> None:
                sent.append(message)

            scope = {
                "type": "http",
                "asgi": {"version": "3.0", "spec_version": "2.3"},
                "http_version": "1.1",
                "method": "POST",
                "scheme": "http",
                "path": path,
                "raw_path": path.encode("ascii"),
                "query_string": b"",
                "root_path": "",
                "headers": [
                    (b"host", b"testserver"),
                    (b"content-type", b"application/json"),
                    (b"content-length", str(len(request_body)).encode("ascii")),
                ],
                "client": ("127.0.0.1", 12345),
                "server": ("testserver", 80),
            }
            await fastapi_main.app(scope, receive, send)
            status = next(message["status"] for message in sent if message["type"] == "http.response.start")
            response_body = b"".join(
                message.get("body", b"")
                for message in sent
                if message["type"] == "http.response.body"
            )
            return int(status), json.loads(response_body or b"{}")

        return asyncio.run(invoke())

    def tearDown(self) -> None:
        fastapi_main.V2_SHADOW_LOG_PATH = self.previous_log_path
        self.temporary_directory.cleanup()

    def test_valid_feed_detected_request_returns_v2_shadow_prediction(self) -> None:
        status, result = self.post_json("/v2/shadow-predictions", self.valid_request)

        self.assertEqual(status, 200)
        self.assertIn(result["recommendation"], {"BACKUP_NEEDED", "NO_BACKUP_NEEDED"})
        self.assertEqual(result["prediction_status"], "AVAILABLE")
        self.assertEqual(result["mode"], "SHADOW")
        self.assertEqual(result["candidate_status"], "EXPERIMENTAL_SYNTHETIC_RESEARCH")
        self.assertGreaterEqual(result["confidence"], 0.5)
        self.assertLessEqual(result["confidence"], 1.0)
        self.assertFalse(result["feeding_command_created"])
        self.assertFalse(result["hardware_action_triggered"])
        self.assertFalse(result["automatic_backup_feeding_enabled"])

    def test_no_feed_is_safety_blocked_without_calling_the_model(self) -> None:
        request = {**self.valid_request, "sensor_state_at_decision": "NO_FEED"}
        with patch.object(fastapi_main, "predict_v2") as prediction:
            status, result = self.post_json("/v2/shadow-predictions", request)

        self.assertEqual(status, 200)
        self.assertEqual(result["prediction_status"], "SAFETY_BLOCKED")
        self.assertTrue(result["safety_blocked"])
        self.assertIsNone(result["recommendation"])
        self.assertIsNone(result["confidence"])
        self.assertIn("feed availability must be checked", result["message"])
        self.assertIn("not evidence that backup is unnecessary", result["message"])
        self.assertFalse(result["feeding_command_created"])
        self.assertFalse(result["hardware_action_triggered"])
        prediction.assert_not_called()

    def test_missing_feature_is_rejected(self) -> None:
        request = {key: value for key, value in self.valid_request.items() if key != "feeding_period"}
        self.assertEqual(self.post_json("/v2/shadow-predictions", request)[0], 422)

    def test_invalid_feature_values_are_rejected(self) -> None:
        cases = [
            {**self.valid_request, "feeding_period": "Evening"},
            {**self.valid_request, "recent_missed_rate_7d": 1.01},
            {**self.valid_request, "recent_missed_rate_7d": -0.01},
            {**self.valid_request, "hours_since_last_completed_feeding": -1},
        ]
        for request in cases:
            with self.subTest(request=request):
                self.assertEqual(self.post_json("/v2/shadow-predictions", request)[0], 422)

    def test_unexpected_extra_feature_is_rejected(self) -> None:
        request = {**self.valid_request, "chicken_count": 4}
        self.assertEqual(self.post_json("/v2/shadow-predictions", request)[0], 422)

    def test_model_loading_failure_returns_unavailable_without_actions(self) -> None:
        with patch.object(fastapi_main, "predict_v2", side_effect=FileNotFoundError("candidate missing")):
            status, body = self.post_json("/v2/shadow-predictions", self.valid_request)

        self.assertEqual(status, 503)
        self.assertFalse(body.get("feeding_command_created", False))
        self.assertFalse(body.get("hardware_action_triggered", False))

    def test_existing_v1_prediction_endpoint_remains_functional(self) -> None:
        status, body = self.post_json("/predict", self.valid_request)

        self.assertEqual(status, 200)
        self.assertTrue(body["success"])
        self.assertTrue(body["shadow_mode"])
        self.assertFalse(body["automatic_backup_feeding_enabled"])

    def test_v2_log_is_separate_and_never_records_a_feeding_action(self) -> None:
        status, _ = self.post_json("/v2/shadow-predictions", self.valid_request)
        self.assertEqual(status, 200)

        entries = [
            json.loads(line)
            for line in fastapi_main.V2_SHADOW_LOG_PATH.read_text(encoding="utf-8").splitlines()
        ]
        self.assertEqual(len(entries), 1)
        self.assertEqual(entries[0]["model_version"], fastapi_main.V2_MODEL_VERSION)
        self.assertEqual(entries[0]["event_type"], "prediction_available")
        self.assertTrue(entries[0]["shadow_mode"])
        self.assertNotIn("feeding_command_created", entries[0])


if __name__ == "__main__":
    unittest.main()
