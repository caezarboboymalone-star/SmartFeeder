"""Train a separate, scenario-split SmartFeeder owner-feeding v2 candidate."""

from __future__ import annotations

import csv
import hashlib
import json
import platform
from collections import Counter, defaultdict
from datetime import datetime, timezone
from pathlib import Path
from typing import Any

import joblib
import numpy as np
import sklearn
from sklearn.compose import ColumnTransformer
from sklearn.metrics import (
    accuracy_score,
    balanced_accuracy_score,
    confusion_matrix,
    f1_score,
    precision_score,
    recall_score,
)
from sklearn.preprocessing import OneHotEncoder
from sklearn.tree import DecisionTreeClassifier
from sklearn.pipeline import Pipeline


BASE_DIR = Path(__file__).resolve().parent
DATASET_PATH = BASE_DIR / "datasets" / "smartfeeder_owner_feeding_dataset_v2.csv"
MODEL_PATH = BASE_DIR / "smartfeeder_owner_feeding_candidate_v2.joblib"
PREPROCESSOR_PATH = BASE_DIR / "smartfeeder_owner_feeding_preprocessor_v2.joblib"
METADATA_PATH = BASE_DIR / "smartfeeder_owner_feeding_metadata_v2.json"
EVALUATION_JSON_PATH = BASE_DIR / "smartfeeder_owner_feeding_evaluation_v2.json"
EVALUATION_MD_PATH = BASE_DIR / "smartfeeder_owner_feeding_evaluation_v2.md"
REPRODUCIBILITY_PATH = BASE_DIR / "smartfeeder_owner_feeding_reproducibility_v2.json"
FEATURE_SCHEMA_PATH = BASE_DIR / "smartfeeder_owner_feeding_feature_schema_v2.json"

EXPECTED_DATASET_SHA256 = "e149d23a80f61b73d520cefcc719023e1ba7fc1426b27877014ac5b737f99119"
TARGET = "backup_recommended"
FEATURES = [
    "feeding_period",
    "sensor_state_at_decision",
    "recent_missed_rate_7d",
    "hours_since_last_completed_feeding",
]
CATEGORICAL_FEATURES = ["feeding_period", "sensor_state_at_decision"]
NUMERIC_FEATURES = ["recent_missed_rate_7d", "hours_since_last_completed_feeding"]
ALLOWED_LABELS = {0: "NO_BACKUP_NEEDED", 1: "BACKUP_NEEDED"}
SELECTION_MIN_PRECISION = 0.50
MODEL_SEED = 20261206

OUTPUT_PATHS = [
    MODEL_PATH,
    PREPROCESSOR_PATH,
    METADATA_PATH,
    EVALUATION_JSON_PATH,
    EVALUATION_MD_PATH,
    REPRODUCIBILITY_PATH,
    FEATURE_SCHEMA_PATH,
]

# Fingerprints captured before training. They are written into the v2
# reproducibility report so preservation is verifiable after this run.
V1_FILES = [
    "smartfeeder_backup_model.joblib",
    "smartfeeder_model_info.json",
    "smartfeeder_backup_model_candidate_synthetic_v1.joblib",
    "smartfeeder_candidate_synthetic_v1_metadata.json",
    "smartfeeder_candidate_synthetic_v1_evaluation.json",
    "smartfeeder_candidate_synthetic_v1_evaluation.md",
    "datasets/smartfeeder_missed_feeding_synthetic_v1.csv",
    "datasets/generate_synthetic_smartfeeder_dataset.py",
]


def sha256(path: Path) -> str:
    return hashlib.sha256(path.read_bytes()).hexdigest()


def read_dataset() -> tuple[list[dict[str, str]], str, int, dict[str, int]]:
    if not DATASET_PATH.is_file():
        raise FileNotFoundError(f"Dataset not found: {DATASET_PATH}")

    digest = sha256(DATASET_PATH)
    if digest != EXPECTED_DATASET_SHA256:
        raise ValueError(f"Unexpected v2 dataset hash: {digest}")

    with DATASET_PATH.open(newline="", encoding="utf-8") as source:
        rows = list(csv.DictReader(source))

    required = set(FEATURES) | {
        TARGET,
        "scenario_id",
        "scenario_split",
        "missed_feeding_eligible",
        "data_provenance",
    }
    if not rows or not required.issubset(rows[0]):
        raise ValueError("The v2 dataset is missing required model/split columns")
    if any(row["data_provenance"] != "SYNTHETIC SIMULATED DATA - NOT REAL FARM DATA" for row in rows):
        raise ValueError("Unexpected dataset provenance")

    scenarios: dict[str, set[str]] = defaultdict(set)
    for row in rows:
        scenarios[row["scenario_id"]].add(row["scenario_split"])
    if any(len(partitions) != 1 for partitions in scenarios.values()):
        raise ValueError("A simulated scenario crosses train/validation/test partitions")

    eligible = [row for row in rows if row["missed_feeding_eligible"] == "TRUE"]
    if any(row[TARGET] not in {"0", "1"} for row in eligible):
        raise ValueError("Eligible rows must have binary labels")
    if any(not row[name].strip() for row in eligible for name in FEATURES):
        raise ValueError("Eligible rows must have all four model features")
    if any(row[TARGET] for row in rows if row["missed_feeding_eligible"] != "TRUE"):
        raise ValueError("Completed manual-feeding rows must not have AI target labels")

    feature_labels: dict[tuple[str, str, str, str], set[str]] = defaultdict(set)
    for row in eligible:
        key = tuple(row[name] for name in FEATURES)
        feature_labels[key].add(row[TARGET])
    conflicts = sum(len(labels) > 1 for labels in feature_labels.values())
    if conflicts:
        raise ValueError(f"Identical feature vectors have inconsistent labels: {conflicts}")

    split_ids: dict[str, set[str]] = defaultdict(set)
    for row in rows:
        split_ids[row["scenario_split"]].add(row["scenario_id"])
    for left, left_ids in split_ids.items():
        for right, right_ids in split_ids.items():
            if left < right and left_ids & right_ids:
                raise ValueError(f"Scenario overlap between {left} and {right}")
    if set(split_ids) != {"train", "validation", "test"}:
        raise ValueError(f"Unexpected scenario partitions: {sorted(split_ids)}")

    complete_scenario_counts = {
        split: len({row["scenario_id"] for row in rows if row["scenario_split"] == split})
        for split in ("train", "validation", "test")
    }
    return eligible, digest, len(rows), complete_scenario_counts


def feature_frame(rows: list[dict[str, str]]) -> list[list[Any]]:
    return [
        [
            row["feeding_period"],
            row["sensor_state_at_decision"],
            float(row["recent_missed_rate_7d"]),
            float(row["hours_since_last_completed_feeding"]),
        ]
        for row in rows
    ]


def metrics(y_true: np.ndarray, y_pred: np.ndarray) -> dict[str, Any]:
    matrix = confusion_matrix(y_true, y_pred, labels=[0, 1])
    class_metrics: dict[str, dict[str, float | int]] = {}
    for label, name in ALLOWED_LABELS.items():
        class_metrics[name] = {
            "precision": float(precision_score(y_true, y_pred, labels=[label], average="micro", zero_division=0)),
            "recall": float(recall_score(y_true, y_pred, labels=[label], average="micro", zero_division=0)),
            "f1_score": float(f1_score(y_true, y_pred, labels=[label], average="micro", zero_division=0)),
            "support": int(np.sum(y_true == label)),
        }

    return {
        "confusion_matrix_labels": [0, 1],
        "confusion_matrix_rows_true_columns_predicted": matrix.tolist(),
        "accuracy": float(accuracy_score(y_true, y_pred)),
        "precision_backup_needed": float(precision_score(y_true, y_pred, pos_label=1, zero_division=0)),
        "recall_backup_needed": float(recall_score(y_true, y_pred, pos_label=1, zero_division=0)),
        "f1_backup_needed": float(f1_score(y_true, y_pred, pos_label=1, zero_division=0)),
        "balanced_accuracy": float(balanced_accuracy_score(y_true, y_pred)),
        "per_class": class_metrics,
        "false_positives": int(matrix[0][1]),
        "false_negatives": int(matrix[1][0]),
        "true_negatives": int(matrix[0][0]),
        "true_positives": int(matrix[1][1]),
    }


def f_beta(precision: float, recall: float, beta: float = 2.0) -> float:
    denominator = beta * beta * precision + recall
    if denominator == 0:
        return 0.0
    return (1 + beta * beta) * precision * recall / denominator


def choose_threshold(y_true: np.ndarray, probabilities: np.ndarray) -> tuple[float, dict[str, Any]]:
    candidates = sorted({0.0, 0.5, 1.0, *(float(p) for p in probabilities)})
    options: list[tuple[tuple[float, ...], float, dict[str, Any]]] = []

    for threshold in candidates:
        predicted = (probabilities >= threshold).astype(int)
        result = metrics(y_true, predicted)
        precision = result["precision_backup_needed"]
        recall = result["recall_backup_needed"]
        score = f_beta(precision, recall)
        # Prioritize recall/F2 while requiring a modest validation precision.
        # If no threshold meets the precision guard, use F2 as fallback.
        key = (float(precision >= SELECTION_MIN_PRECISION), score, recall, precision, threshold)
        options.append((key, threshold, result))

    eligible = [option for option in options if option[0][0] == 1.0]
    selected = max(eligible or options, key=lambda option: option[0])
    return selected[1], selected[2]


def majority_class(y_train: np.ndarray) -> int:
    counts = Counter(int(value) for value in y_train)
    return max((0, 1), key=lambda label: (counts[label], -label))


def evaluation_markdown(result: dict[str, Any]) -> str:
    def table(model_result: dict[str, Any]) -> list[str]:
        matrix = model_result["confusion_matrix_rows_true_columns_predicted"]
        rows = [
            f"| Confusion matrix (true rows, predicted columns; 0,1) | `[[{matrix[0][0]}, {matrix[0][1]}], [{matrix[1][0]}, {matrix[1][1]}]]` |",
            f"| Accuracy | {model_result['accuracy']:.4f} |",
            f"| Precision (BACKUP_NEEDED) | {model_result['precision_backup_needed']:.4f} |",
            f"| Recall (BACKUP_NEEDED) | {model_result['recall_backup_needed']:.4f} |",
            f"| F1 (BACKUP_NEEDED) | {model_result['f1_backup_needed']:.4f} |",
            f"| Balanced accuracy | {model_result['balanced_accuracy']:.4f} |",
            f"| False positives | {model_result['false_positives']} |",
            f"| False negatives | {model_result['false_negatives']} |",
        ]
        return ["| Metric | Value |", "|---|---:|", *rows]

    lines = [
        "# SmartFeeder owner-feeding candidate v2: evaluation",
        "",
        "> **SYNTHETIC SIMULATED DATA - NOT REAL FARM DATA.** These results measure recovery of the documented synthetic policy only. They do not establish real-world poultry accuracy, safety, or deployment readiness.",
        "",
        "## Workflow and task",
        "",
        "Each eligible example is a missed owner feeding period evaluated at its 10-minute grace deadline. Successful manual feedings within grace are excluded from AI training and evaluation. The period times are owner expectations, not automatic normal feeding commands. Model output is a recommendation only and cannot activate a servo.",
        "",
        "## Dataset and split",
        "",
        f"- Dataset SHA-256: `{result['dataset_sha256']}`",
        f"- All period rows: {result['all_rows']}; AI-eligible missed rows: {result['eligible_rows']}",
        f"- Eligible target counts: `{result['class_counts']}` (0 NO_BACKUP_NEEDED, 1 BACKUP_NEEDED)",
        f"- Scenario split counts: `{result['scenario_split_counts']}`",
        f"- Eligible rows by split: `{result['eligible_rows_by_split']}`",
        f"- Eligible class counts by split (0/1): `{result['class_counts_by_split']}`",
        f"- Features: `{', '.join(FEATURES)}`",
        "- Split is inherited from independent `scenario_id` groups. No row-level random split was performed.",
        "- Preprocessing was fit separately inside each candidate pipeline using training rows only.",
        "",
        "## Algorithm and selection",
        "",
        "- Algorithm: Decision Tree Classifier. A constrained tree can represent the synthetic policy's categorical/numeric threshold interactions and is easier to inspect than a black-box model for this rule-based proof of concept.",
        f"- Selected parameters: `{result['selected_parameters']}`",
        f"- Threshold: `{result['selection']['threshold']:.6f}` selected using validation only.",
        f"- Validation objective: maximize BACKUP_NEEDED F2/recall subject to at least {SELECTION_MIN_PRECISION:.2f} precision when any threshold satisfies the guard; otherwise use the best F2 threshold.",
        "- Categorical preprocessing: one-hot encoding; numeric features pass through unchanged. The fitted preprocessor and complete inference pipeline are saved separately.",
        "",
        "## Validation metrics",
        "",
        "### Decision tree candidate",
        "",
        *table(result["validation_candidate"]),
        "",
        "### Majority-class baseline",
        "",
        *table(result["validation_baseline"]),
        "",
        "## Untouched test metrics",
        "",
        "The test scenarios were not used to fit preprocessing, select hyperparameters, or choose a threshold.",
        "",
        "### Decision tree candidate",
        "",
        *table(result["test_candidate"]),
        "",
        "### Majority-class baseline",
        "",
        *table(result["test_baseline"]),
        "",
        "## Per-class test performance",
        "",
        "| Class | Precision | Recall | F1 | Support |",
        "|---|---:|---:|---:|---:|",
    ]
    for class_name, values in result["test_candidate"]["per_class"].items():
        lines.append(
            f"| {class_name} | {values['precision']:.4f} | {values['recall']:.4f} | {values['f1_score']:.4f} | {values['support']} |"
        )

    lines.extend([
        "",
        "## Sensor-state label limitation",
        "",
        f"In the v2 labels, NO_FEED rows have target distribution `{result['target_by_sensor_state']}`. In particular, the dataset assigns class 0 to every NO_FEED example. This encodes the generator's safety-oriented synthetic policy; it does **not** establish that an unavailable feed supply means backup is unnecessary. NO_FEED is a physical availability/safety state, whereas NO_BACKUP_NEEDED is the model's synthetic recommendation class. A future domain policy must define what AI should recommend in this condition without altering these v2 labels silently.",
        "",
        "The candidate's sensor-stratified test confusion counts are included in the JSON report. Because the target rule directly uses sensor state, these results are especially susceptible to reproducing the declared policy rather than learning real feeding need.",
        "",
        "## Interpretation and safety",
        "",
        "- `BACKUP_NEEDED` and `NO_BACKUP_NEEDED` are labels for a synthetic shadow recommendation. Neither value sends a command or operates hardware.",
        "- Do not infer actual need, animal welfare, or physical feed availability from the model class alone.",
        "- The dataset and its labels are simulated. No real farm or ESP32 measurements were used.",
        "- This v2 candidate is suitable only for further offline academic review. It is not suitable for production integration or automatic feeding.",
        "- Automatic backup feeding remains disabled.",
    ])
    return "\n".join(lines) + "\n"


def main() -> None:
    existing = [path for path in OUTPUT_PATHS if path.exists()]
    recoverable_partial_outputs = {MODEL_PATH, PREPROCESSOR_PATH, METADATA_PATH, EVALUATION_JSON_PATH}
    if existing and set(existing) != recoverable_partial_outputs:
        raise SystemExit("Refusing to overwrite existing v2 candidate files: " + ", ".join(str(path) for path in existing))

    all_rows, dataset_hash, total_dataset_rows, scenario_counts = read_dataset()
    split_rows = {
        split: [row for row in all_rows if row["scenario_split"] == split]
        for split in ("train", "validation", "test")
    }
    if any(not rows for rows in split_rows.values()):
        raise ValueError("Every scenario split must contain eligible missed periods")

    x = {split: feature_frame(rows) for split, rows in split_rows.items()}
    y = {split: np.array([int(row[TARGET]) for row in rows], dtype=int) for split, rows in split_rows.items()}

    training_counts = Counter(int(value) for value in y["train"])
    if len(training_counts) != 2:
        raise ValueError("Training partition must contain both recommendation classes")

    class_majority = majority_class(y["train"])
    baseline_predictions = {
        split: np.full(len(y[split]), class_majority, dtype=int)
        for split in ("validation", "test")
    }

    candidate_configs = [
        {"max_depth": depth, "min_samples_leaf": leaf, "class_weight": "balanced"}
        for depth in (3, 4, 5, 6, 8, None)
        for leaf in (5, 10, 20)
    ]
    best: tuple[tuple[float, ...], Pipeline, dict[str, Any], float, dict[str, Any]] | None = None

    for config in candidate_configs:
        preprocessor = ColumnTransformer(
            transformers=[
                ("categorical", OneHotEncoder(handle_unknown="ignore"), [0, 1]),
                ("numeric", "passthrough", [2, 3]),
            ],
            remainder="drop",
            verbose_feature_names_out=False,
        )
        pipeline = Pipeline([
            ("preprocessor", preprocessor),
            ("classifier", DecisionTreeClassifier(random_state=MODEL_SEED, **config)),
        ])
        pipeline.fit(x["train"], y["train"])
        probabilities = pipeline.predict_proba(x["validation"])[:, 1]
        threshold, validation_metrics = choose_threshold(y["validation"], probabilities)
        score = f_beta(
            validation_metrics["precision_backup_needed"],
            validation_metrics["recall_backup_needed"],
        )
        selection_key = (
            float(validation_metrics["precision_backup_needed"] >= SELECTION_MIN_PRECISION),
            score,
            validation_metrics["recall_backup_needed"],
            validation_metrics["precision_backup_needed"],
            -float(config["max_depth"] or 999),
            -config["min_samples_leaf"],
        )
        if best is None or selection_key > best[0]:
            best = (selection_key, pipeline, config, threshold, validation_metrics)

    assert best is not None
    _, pipeline, selected_config, selected_threshold, validation_candidate = best

    # Only after validation-based selection is the held-out scenario split read.
    test_probabilities = pipeline.predict_proba(x["test"])[:, 1]
    test_predictions = (test_probabilities >= selected_threshold).astype(int)
    test_candidate = metrics(y["test"], test_predictions)
    validation_baseline = metrics(y["validation"], baseline_predictions["validation"])
    test_baseline = metrics(y["test"], baseline_predictions["test"])

    def counts(rows: list[dict[str, str]]) -> dict[str, int]:
        labels = Counter(row[TARGET] for row in rows)
        return {"0": labels["0"], "1": labels["1"]}

    eligible_rows_by_split = {split: len(rows) for split, rows in split_rows.items()}
    class_counts_by_split = {split: counts(rows) for split, rows in split_rows.items()}
    class_counts = counts(all_rows)
    target_by_sensor_state: dict[str, dict[str, int]] = {}
    for state in ("FEED_DETECTED", "NO_FEED"):
        target_by_sensor_state[state] = counts([row for row in all_rows if row["sensor_state_at_decision"] == state])

    test_sensor_metrics: dict[str, dict[str, Any]] = {}
    for state in ("FEED_DETECTED", "NO_FEED"):
        indices = [i for i, row in enumerate(split_rows["test"]) if row["sensor_state_at_decision"] == state]
        if indices:
            test_sensor_metrics[state] = metrics(y["test"][indices], test_predictions[indices])

    result: dict[str, Any] = {
        "candidate_name": "SmartFeeder Owner-Feeding Backup Recommendation Candidate v2",
        "data_provenance": "SYNTHETIC SIMULATED DATA - NOT REAL FARM DATA",
        "dataset_path": str(DATASET_PATH.relative_to(BASE_DIR)),
        "dataset_sha256": dataset_hash,
        "all_rows": total_dataset_rows,
        "eligible_rows": len(all_rows),
        "class_counts": class_counts,
        "scenario_split_counts": scenario_counts,
        "eligible_rows_by_split": eligible_rows_by_split,
        "class_counts_by_split": class_counts_by_split,
        "features": FEATURES,
        "excluded_model_fields": [
            "record_id", "data_provenance", "scenario_id", "scenario_split",
            "scenario_day_index", "period_index", "expected_owner_feeding_at",
            "manual_feeding_status", "manual_feeding_completion_at", "grace_deadline_at",
            "missed_feeding_eligible", "ai_decision_at", "sensor_reading_at",
            "backup_recommended", "history_window_missed_flags",
            "last_successful_manual_feeding_at",
        ],
        "preprocessing": {
            "categorical": "OneHotEncoder(handle_unknown='ignore')",
            "numeric": "Passthrough; decision tree does not require scaling",
            "fit_partition": "Training scenarios only",
            "order": FEATURES,
        },
        "algorithm": "DecisionTreeClassifier",
        "selected_parameters": selected_config,
        "selection": {
            "partition": "validation scenarios only",
            "objective": "Maximize BACKUP_NEEDED F2 (beta=2), subject to precision >= 0.50 when feasible",
            "minimum_precision_guard": SELECTION_MIN_PRECISION,
            "threshold": selected_threshold,
            "candidate_grid": candidate_configs,
        },
        "baseline": {
            "method": "Always predict the majority label in training eligible rows",
            "training_majority_label": class_majority,
        },
        "validation_candidate": validation_candidate,
        "validation_baseline": validation_baseline,
        "test_candidate": test_candidate,
        "test_baseline": test_baseline,
        "test_sensor_stratified_candidate": test_sensor_metrics,
        "target_by_sensor_state": target_by_sensor_state,
        "sensor_label_limitation": (
            "The synthetic v2 policy assigns label 0 to every NO_FEED row. This does not establish that feed unavailability means backup is unnecessary; it reflects a declared safety-oriented labeling assumption and may cause sensor-state shortcut learning."
        ),
        "label_names": {str(key): value for key, value in ALLOWED_LABELS.items()},
        "automatic_backup_feeding_enabled": False,
        "servo_activation_enabled": False,
        "production_integrated": False,
        "limitations": [
            "All periods, manual completions, sensor states, and labels are simulated assumptions, not real farm or ESP32 data.",
            "Metrics measure recovery of the deterministic synthetic label policy only.",
            "Every NO_FEED example is labeled NO_BACKUP_NEEDED by the dataset policy; this does not establish real-world need or safety.",
            "This candidate is research-only and must not issue feeding commands or activate a servo.",
        ],
    }

    v1_hashes = {
        relative: sha256(BASE_DIR / relative)
        for relative in V1_FILES
        if (BASE_DIR / relative).is_file()
    }
    script_hash = sha256(Path(__file__).resolve())
    metadata = {
        "candidate_name": result["candidate_name"],
        "artifact_status": "offline research candidate; not production-ready",
        "model_file": MODEL_PATH.name,
        "preprocessor_file": PREPROCESSOR_PATH.name,
        "features": FEATURES,
        "target": TARGET,
        "label_names": result["label_names"],
        "decision_threshold": selected_threshold,
        "selected_parameters": selected_config,
        "dataset_path": result["dataset_path"],
        "dataset_sha256": dataset_hash,
        "data_provenance": result["data_provenance"],
        "validation_metrics": validation_candidate,
        "test_metrics": test_candidate,
        "sensor_label_limitation": result["sensor_label_limitation"],
        "automatic_backup_feeding_enabled": False,
        "servo_activation_enabled": False,
        "production_integrated": False,
    }
    feature_schema = {
        "schema_version": "2.0",
        "exact_required_features": FEATURES,
        "target_classes": result["label_names"],
        "fields": {
            "feeding_period": {"type": "string", "allowed": ["Morning", "Noon", "Afternoon"]},
            "sensor_state_at_decision": {"type": "string", "allowed": ["FEED_DETECTED", "NO_FEED"]},
            "recent_missed_rate_7d": {"type": "number", "minimum": 0.0, "maximum": 1.0},
            "hours_since_last_completed_feeding": {"type": "number", "minimum": 0.0},
        },
        "prediction_output": ["BACKUP_NEEDED", "NO_BACKUP_NEEDED"],
        "physical_sensor_warning": (
            "NO_FEED is an availability/safety state, not evidence that backup feeding is unnecessary. The dataset currently labels all NO_FEED rows as class 0."
        ),
    }
    reproducibility = {
        "trained_at_utc": datetime.now(timezone.utc).isoformat(),
        "dataset_sha256": dataset_hash,
        "training_script_sha256": script_hash,
        "dataset_generator_seed": 20261205,
        "scenario_split_method": "Preassigned scenario_id groups; 140 train, 30 validation, 30 test; no row-level split",
        "scenario_counts": scenario_counts,
        "eligible_row_counts": eligible_rows_by_split,
        "model_seed": MODEL_SEED,
        "candidate_grid": candidate_configs,
        "selected_parameters": selected_config,
        "selected_threshold": selected_threshold,
        "threshold_selection_objective": result["selection"]["objective"],
        "majority_baseline_training_label": class_majority,
        "software": {
            "python": platform.python_version(),
            "scikit_learn": sklearn.__version__,
            "numpy": np.__version__,
            "joblib": joblib.__version__,
        },
        "v1_artifact_sha256_before_training": v1_hashes,
    }

    # The prior attempt created four valid outputs before stopping on report
    # formatting. Verify those partial outputs and preserve them; only create
    # the three missing report/schema files. On a fresh run, create all files.
    if existing:
        saved_metadata = json.loads(METADATA_PATH.read_text(encoding="utf-8"))
        saved_result = json.loads(EVALUATION_JSON_PATH.read_text(encoding="utf-8"))
        saved_pipeline = joblib.load(MODEL_PATH)
        saved_preprocessor = joblib.load(PREPROCESSOR_PATH)
        if saved_metadata.get("dataset_sha256") != dataset_hash or saved_metadata.get("selected_parameters") != selected_config:
            raise ValueError("Existing partial v2 metadata does not match the reproducible training result")
        if saved_result != result:
            raise ValueError("Existing partial v2 evaluation JSON does not match this training run")
        for saved in (saved_pipeline,):
            if saved.named_steps["classifier"].get_params() != pipeline.named_steps["classifier"].get_params():
                raise ValueError("Existing partial v2 classifier does not match the selected candidate")
        if list(saved_preprocessor.get_feature_names_out()) != list(pipeline.named_steps["preprocessor"].get_feature_names_out()):
            raise ValueError("Existing partial v2 preprocessor does not match the selected candidate")
    else:
        joblib.dump(pipeline, MODEL_PATH)
        joblib.dump(pipeline.named_steps["preprocessor"], PREPROCESSOR_PATH)
        METADATA_PATH.write_text(json.dumps(metadata, indent=2) + "\n", encoding="utf-8")
        EVALUATION_JSON_PATH.write_text(json.dumps(result, indent=2) + "\n", encoding="utf-8")

    if not EVALUATION_MD_PATH.exists():
        EVALUATION_MD_PATH.write_text(evaluation_markdown(result), encoding="utf-8")
    if not REPRODUCIBILITY_PATH.exists():
        REPRODUCIBILITY_PATH.write_text(json.dumps(reproducibility, indent=2) + "\n", encoding="utf-8")
    if not FEATURE_SCHEMA_PATH.exists():
        FEATURE_SCHEMA_PATH.write_text(json.dumps(feature_schema, indent=2) + "\n", encoding="utf-8")

    print(f"Candidate model pipeline: {MODEL_PATH}")
    print(f"Fitted preprocessor: {PREPROCESSOR_PATH}")
    print(f"Evaluation report: {EVALUATION_MD_PATH}")
    print(json.dumps(result, indent=2))


if __name__ == "__main__":
    main()
