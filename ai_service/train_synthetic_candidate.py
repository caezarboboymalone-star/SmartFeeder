"""Train and evaluate a separate SmartFeeder synthetic proof-of-concept model."""

from __future__ import annotations

import csv
import hashlib
import json
from collections import Counter
from datetime import datetime, timezone
from pathlib import Path
from typing import Any

import joblib
import numpy as np
import sklearn
from sklearn.compose import ColumnTransformer
from sklearn.linear_model import LogisticRegression
from sklearn.metrics import (
    accuracy_score,
    balanced_accuracy_score,
    confusion_matrix,
    f1_score,
    precision_score,
    recall_score,
)
from sklearn.model_selection import train_test_split
from sklearn.pipeline import Pipeline
from sklearn.preprocessing import OneHotEncoder, StandardScaler


BASE_DIR = Path(__file__).resolve().parent
DATASET_PATH = BASE_DIR / "datasets" / "smartfeeder_missed_feeding_synthetic_v1.csv"
MODEL_PATH = BASE_DIR / "smartfeeder_backup_model_candidate_synthetic_v1.joblib"
METADATA_PATH = BASE_DIR / "smartfeeder_candidate_synthetic_v1_metadata.json"
EVALUATION_JSON_PATH = BASE_DIR / "smartfeeder_candidate_synthetic_v1_evaluation.json"
EVALUATION_MD_PATH = BASE_DIR / "smartfeeder_candidate_synthetic_v1_evaluation.md"

DATA_SEED = 20261202
TRAIN_SPLIT_SEED = 20261203
VALIDATION_TEST_SPLIT_SEED = 20261204
MODEL_SEED = 42
EXPECTED_RECORDS = 1_200

TARGET = "backup_recommended"
CATEGORICAL_FEATURES = ["feeding_period", "sensor_state_at_decision"]
NUMERIC_FEATURES = [
    "recent_missed_rate_7d",
    "hours_since_last_completed_feeding",
]
FEATURES = CATEGORICAL_FEATURES + NUMERIC_FEATURES
REQUIRED_COLUMNS = {
    "record_id",
    "data_provenance",
    *FEATURES,
    TARGET,
}
OUTPUT_PATHS = [MODEL_PATH, METADATA_PATH, EVALUATION_JSON_PATH, EVALUATION_MD_PATH]


def load_and_validate_dataset() -> tuple[list[dict[str, str]], str]:
    """Load the approved synthetic CSV and enforce its expected schema."""
    if not DATASET_PATH.is_file():
        raise FileNotFoundError(f"Synthetic dataset not found: {DATASET_PATH}")

    raw_bytes = DATASET_PATH.read_bytes()
    with DATASET_PATH.open(newline="", encoding="utf-8") as csv_file:
        reader = csv.DictReader(csv_file)
        columns = reader.fieldnames
        rows = list(reader)

    if columns is None or set(columns) != REQUIRED_COLUMNS:
        raise ValueError(f"Unexpected dataset columns: {columns}")
    if len(rows) != EXPECTED_RECORDS:
        raise ValueError(f"Expected {EXPECTED_RECORDS} records; found {len(rows)}")
    if any(row["data_provenance"] != "SYNTHETIC SIMULATED DATA" for row in rows):
        raise ValueError("Every row must disclose SYNTHETIC SIMULATED DATA")
    if len({row["record_id"] for row in rows}) != EXPECTED_RECORDS:
        raise ValueError("record_id values must be unique")
    if any(not all(value.strip() for value in row.values()) for row in rows):
        raise ValueError("Dataset contains empty fields")
    if any(row[TARGET] not in {"0", "1"} for row in rows):
        raise ValueError("Target must contain only binary values 0 and 1")
    if any(row["feeding_period"] not in {"Morning", "Noon", "Afternoon"} for row in rows):
        raise ValueError("Unexpected feeding period")
    if any(row["sensor_state_at_decision"] not in {"FEED_DETECTED", "NO_FEED"} for row in rows):
        raise ValueError("Unexpected sensor state")

    for row in rows:
        missed_rate = float(row["recent_missed_rate_7d"])
        elapsed_hours = float(row["hours_since_last_completed_feeding"])
        if not 0.0 <= missed_rate <= 1.0 or elapsed_hours <= 0.0:
            raise ValueError("Numeric feature value outside expected range")

    class_counts = Counter(row[TARGET] for row in rows)
    if set(class_counts) != {"0", "1"}:
        raise ValueError("Both target classes must be represented")

    return rows, hashlib.sha256(raw_bytes).hexdigest()


def calculate_metrics(y_true: np.ndarray, y_pred: np.ndarray) -> dict[str, Any]:
    """Return binary metrics with confusion matrix ordered as labels 0, 1."""
    matrix = confusion_matrix(y_true, y_pred, labels=[0, 1])
    return {
        "confusion_matrix_labels": [0, 1],
        "confusion_matrix_rows_true_columns_predicted": matrix.tolist(),
        "accuracy": float(accuracy_score(y_true, y_pred)),
        "precision": float(precision_score(y_true, y_pred, zero_division=0)),
        "recall": float(recall_score(y_true, y_pred, zero_division=0)),
        "f1_score": float(f1_score(y_true, y_pred, zero_division=0)),
        "balanced_accuracy": float(balanced_accuracy_score(y_true, y_pred)),
    }


def select_f1_threshold(y_true: np.ndarray, probabilities: np.ndarray) -> tuple[float, float]:
    """Choose the validation threshold with maximal F1; deterministic tie breaks."""
    candidates = sorted({0.0, 0.5, 1.0, *(float(value) for value in probabilities)})
    scored: list[tuple[float, float, float]] = []
    for threshold in candidates:
        predictions = (probabilities >= threshold).astype(int)
        score = float(f1_score(y_true, predictions, zero_division=0))
        scored.append((score, -abs(threshold - 0.5), threshold))

    best_f1, _, best_threshold = max(scored)
    return best_threshold, best_f1


def majority_prediction(training_labels: np.ndarray, size: int) -> np.ndarray:
    """Predict the majority training class, resolving a tie in favor of class 0."""
    counts = Counter(int(label) for label in training_labels)
    majority_class = max((0, 1), key=lambda label: (counts[label], -label))
    return np.full(size, majority_class, dtype=int)


def markdown_report(results: dict[str, Any]) -> str:
    """Render the recorded experiment details and metrics for review."""
    split_rows = results["split_class_counts"]
    validation = results["validation_metrics"]
    test = results["test_metrics"]
    baseline_validation = results["majority_baseline_validation_metrics"]
    baseline_test = results["majority_baseline_test_metrics"]

    def metric_rows(metrics: dict[str, Any]) -> str:
        matrix = metrics["confusion_matrix_rows_true_columns_predicted"]
        return (
            f"| Confusion matrix (true rows, predicted columns; labels 0,1) | "
            f"`[[{matrix[0][0]}, {matrix[0][1]}], [{matrix[1][0]}, {matrix[1][1]}]]` |\n"
            f"| Accuracy | {metrics['accuracy']:.4f} |\n"
            f"| Precision (positive class 1) | {metrics['precision']:.4f} |\n"
            f"| Recall (positive class 1) | {metrics['recall']:.4f} |\n"
            f"| F1-score (positive class 1) | {metrics['f1_score']:.4f} |\n"
            f"| Balanced accuracy | {metrics['balanced_accuracy']:.4f} |"
        )

    lines = [
        "# Synthetic SmartFeeder candidate — training and evaluation",
        "",
        "> **SYNTHETIC SIMULATED DATA — NOT REAL FARM DATA.** Metrics below measure agreement with the declared synthetic label-generation process only. They do not establish real-world predictive performance or deployment readiness.",
        "",
        "## Dataset and split",
        "",
        f"- Dataset: `{results['dataset_path']}`",
        f"- SHA-256: `{results['dataset_sha256']}`",
        f"- Total examples: {results['record_count']}",
        f"- Overall class counts: {results['overall_class_counts']}",
        f"- Split: stratified 70/15/15; seeds {TRAIN_SPLIT_SEED} and {VALIDATION_TEST_SPLIT_SEED}.",
        "- Model inputs: `feeding_period`, `sensor_state_at_decision`, `recent_missed_rate_7d`, `hours_since_last_completed_feeding`.",
        "- Excluded from model inputs: `record_id`, `data_provenance`, target, chicken population, and feed quantity.",
        "- Preprocessing is inside the sklearn pipeline and is fitted only on the training partition.",
        "",
        "| Partition | Rows | Class 0 | Class 1 |",
        "|---|---:|---:|---:|",
    ]
    for split in ("train", "validation", "test"):
        counts = split_rows[split]
        lines.append(f"| {split.title()} | {counts['total']} | {counts['0']} | {counts['1']} |")

    lines.extend([
        "",
        "## Training configuration",
        "",
        "- Candidate: Logistic Regression (`solver=liblinear`, `C=1.0`, `class_weight=None`, `max_iter=1000`, `random_state=42`).",
        "- Categorical preprocessing: OneHotEncoder with unknown categories ignored.",
        "- Numeric preprocessing: StandardScaler.",
        "- Majority baseline: always predicts the most frequent training class.",
        f"- Threshold selected on validation by maximizing positive-class F1: `{results['threshold_selection']['threshold']:.6f}`.",
        f"- Validation selection: {results['validation_selection_decision']}.",
        "",
        "## Validation results",
        "",
        "### Logistic Regression at validation-selected threshold",
        "",
        "| Metric | Value |",
        "|---|---:|",
        metric_rows(validation),
        "",
        "### Majority-class baseline",
        "",
        "| Metric | Value |",
        "|---|---:|",
        metric_rows(baseline_validation),
        "",
        "## Final held-out test results",
        "",
        "The test partition was not used for fitting, preprocessing, threshold selection, or model selection.",
        "",
        "### Logistic Regression at validation-selected threshold",
        "",
        "| Metric | Value |",
        "|---|---:|",
        metric_rows(test),
        "",
        "### Majority-class baseline",
        "",
        "| Metric | Value |",
        "|---|---:|",
        metric_rows(baseline_test),
        "",
        "## Limitations",
        "",
        "- All feature values and labels were simulated from assumptions in `datasets/README.md`; none are measured farm or device data.",
        "- The seven-day missed-rate feature and consecutive-miss sequence are sampled independently, so rows are not coherent chronological histories.",
        "- The target is generated stochastically from a declared score. Metrics therefore assess recovery of that simulation rule, not ground-truth backup need.",
        "- This candidate is not integrated with Laravel or the AI API and must not be used to issue feeding commands.",
        "- Do not enable automatic backup feeding based on these results. Real labeled data and separate validation are required.",
        "",
    ])
    return "\n".join(lines)


def main() -> None:
    existing_outputs = [str(path) for path in OUTPUT_PATHS if path.exists()]
    if existing_outputs:
        raise FileExistsError(
            "Refusing to overwrite candidate outputs: " + ", ".join(existing_outputs)
        )

    rows, dataset_sha256 = load_and_validate_dataset()
    feature_rows = [
        {
            "feeding_period": row["feeding_period"],
            "sensor_state_at_decision": row["sensor_state_at_decision"],
            "recent_missed_rate_7d": float(row["recent_missed_rate_7d"]),
            "hours_since_last_completed_feeding": float(
                row["hours_since_last_completed_feeding"]
            ),
        }
        for row in rows
    ]
    import pandas as pd

    x = pd.DataFrame(feature_rows, columns=FEATURES)
    y = np.asarray([int(row[TARGET]) for row in rows], dtype=int)

    all_indices = np.arange(len(rows))
    train_indices, holdout_indices = train_test_split(
        all_indices,
        test_size=0.30,
        random_state=TRAIN_SPLIT_SEED,
        stratify=y,
    )
    validation_indices, test_indices = train_test_split(
        holdout_indices,
        test_size=0.50,
        random_state=VALIDATION_TEST_SPLIT_SEED,
        stratify=y[holdout_indices],
    )

    if (len(train_indices), len(validation_indices), len(test_indices)) != (840, 180, 180):
        raise RuntimeError("Stratified split did not produce the required 840/180/180 sizes")
    if set(train_indices) & set(validation_indices) or set(train_indices) & set(test_indices) or set(validation_indices) & set(test_indices):
        raise RuntimeError("Split partitions overlap")

    preprocessor = ColumnTransformer(
        transformers=[
            (
                "categorical",
                OneHotEncoder(handle_unknown="ignore"),
                CATEGORICAL_FEATURES,
            ),
            ("numeric", StandardScaler(), NUMERIC_FEATURES),
        ],
        remainder="drop",
    )
    candidate = Pipeline(
        steps=[
            ("preprocessor", preprocessor),
            (
                "classifier",
                LogisticRegression(
                    C=1.0,
                    class_weight=None,
                    max_iter=1000,
                    random_state=MODEL_SEED,
                    solver="liblinear",
                ),
            ),
        ]
    )

    x_train, y_train = x.iloc[train_indices], y[train_indices]
    x_validation, y_validation = x.iloc[validation_indices], y[validation_indices]
    x_test, y_test = x.iloc[test_indices], y[test_indices]

    # Pipeline preprocessing is learned only from x_train.
    candidate.fit(x_train, y_train)
    validation_probabilities = candidate.predict_proba(x_validation)[:, 1]
    selected_threshold, best_validation_f1 = select_f1_threshold(
        y_validation, validation_probabilities
    )
    validation_predictions = (validation_probabilities >= selected_threshold).astype(int)
    validation_metrics = calculate_metrics(y_validation, validation_predictions)

    baseline_validation_predictions = majority_prediction(y_train, len(y_validation))
    baseline_validation_metrics = calculate_metrics(
        y_validation, baseline_validation_predictions
    )
    selected_model = (
        "Logistic Regression"
        if validation_metrics["f1_score"] > baseline_validation_metrics["f1_score"]
        else "Majority-class baseline"
    )

    # The test partition is accessed only after model and threshold selection.
    test_probabilities = candidate.predict_proba(x_test)[:, 1]
    test_predictions = (test_probabilities >= selected_threshold).astype(int)
    test_metrics = calculate_metrics(y_test, test_predictions)
    baseline_test_predictions = majority_prediction(y_train, len(y_test))
    baseline_test_metrics = calculate_metrics(y_test, baseline_test_predictions)

    def counts(indices: np.ndarray) -> dict[str, int]:
        labels = Counter(str(int(value)) for value in y[indices])
        return {"total": len(indices), "0": labels["0"], "1": labels["1"]}

    results: dict[str, Any] = {
        "dataset_path": str(DATASET_PATH.relative_to(BASE_DIR)),
        "dataset_sha256": dataset_sha256,
        "data_provenance": "SYNTHETIC SIMULATED DATA — NOT REAL FARM DATA",
        "record_count": len(rows),
        "overall_class_counts": {
            "0": int(np.sum(y == 0)),
            "1": int(np.sum(y == 1)),
        },
        "split_method": "Stratified train_test_split, 70/15/15",
        "split_seeds": {
            "train_vs_holdout": TRAIN_SPLIT_SEED,
            "validation_vs_test": VALIDATION_TEST_SPLIT_SEED,
        },
        "split_class_counts": {
            "train": counts(train_indices),
            "validation": counts(validation_indices),
            "test": counts(test_indices),
        },
        "features": FEATURES,
        "excluded_columns": ["record_id", "data_provenance", TARGET],
        "preprocessing": {
            "categorical": "OneHotEncoder(handle_unknown='ignore')",
            "numeric": "StandardScaler",
            "fit_partition": "training only, through sklearn Pipeline",
        },
        "candidate_configuration": {
            "algorithm": "Logistic Regression",
            "C": 1.0,
            "class_weight": None,
            "max_iter": 1000,
            "random_state": MODEL_SEED,
            "solver": "liblinear",
        },
        "majority_baseline": {
            "prediction_rule": "Always predict the most frequent training class; ties resolve to class 0",
            "training_majority_class": int(Counter(y_train).most_common(1)[0][0]),
        },
        "threshold_selection": {
            "partition": "validation",
            "objective": "maximize positive-class F1; ties choose threshold closest to 0.5",
            "threshold": selected_threshold,
            "best_validation_f1": best_validation_f1,
        },
        "validation_selection_decision": (
            f"{selected_model} selected by validation positive-class F1 comparison"
        ),
        "selected_model_by_validation": selected_model,
        "validation_metrics": validation_metrics,
        "majority_baseline_validation_metrics": baseline_validation_metrics,
        "test_metrics": test_metrics,
        "majority_baseline_test_metrics": baseline_test_metrics,
        "test_set_usage": "Final evaluation only; not used for fitting, preprocessing, or threshold selection",
        "software": {
            "scikit_learn": sklearn.__version__,
            "numpy": np.__version__,
        },
        "trained_at_utc": datetime.now(timezone.utc).isoformat(),
        "limitations": [
            "All features and labels are synthetic and generated from documented assumptions.",
            "The seven-day missed-rate feature and consecutive-miss sequence are sampled independently, so rows are not coherent chronological histories.",
            "Metrics measure recovery of the simulated label process only; they do not establish real-world performance.",
            "The candidate is not integrated and must not issue automatic backup feeding commands.",
        ],
    }

    candidate_metadata = {
        "candidate_name": "SmartFeeder Synthetic Backup Recommendation Candidate v1",
        "artifact_type": "isolated research candidate; not production-ready",
        "model_file": MODEL_PATH.name,
        "metadata_file": METADATA_PATH.name,
        "training_dataset": results["dataset_path"],
        "training_dataset_sha256": dataset_sha256,
        "data_provenance": results["data_provenance"],
        "target": TARGET,
        "features": FEATURES,
        "threshold": selected_threshold,
        "selected_model_by_validation": selected_model,
        "split_class_counts": results["split_class_counts"],
        "candidate_configuration": results["candidate_configuration"],
        "preprocessing": results["preprocessing"],
        "validation_metrics": validation_metrics,
        "test_metrics": test_metrics,
        "automatic_backup_feeding_enabled": False,
        "limitations": results["limitations"],
    }

    joblib.dump(candidate, MODEL_PATH)
    METADATA_PATH.write_text(json.dumps(candidate_metadata, indent=2) + "\n", encoding="utf-8")
    EVALUATION_JSON_PATH.write_text(json.dumps(results, indent=2) + "\n", encoding="utf-8")
    EVALUATION_MD_PATH.write_text(markdown_report(results), encoding="utf-8")

    print(f"Candidate model: {MODEL_PATH}")
    print(f"Candidate metadata: {METADATA_PATH}")
    print(f"Evaluation report: {EVALUATION_MD_PATH}")
    print(json.dumps(results, indent=2))


if __name__ == "__main__":
    main()
