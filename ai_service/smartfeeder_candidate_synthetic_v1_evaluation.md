# Synthetic SmartFeeder candidate — training and evaluation

> **SYNTHETIC SIMULATED DATA — NOT REAL FARM DATA.** Metrics below measure agreement with the declared synthetic label-generation process only. They do not establish real-world predictive performance or deployment readiness.

## Dataset and split

- Dataset: `datasets\smartfeeder_missed_feeding_synthetic_v1.csv`
- SHA-256: `b9c02441478c9b5a1e33ef635fd7e5179e0bf20fa904dd4b8142c3901d8c9bca`
- Total examples: 1200
- Overall class counts: {'0': 626, '1': 574}
- Split: stratified 70/15/15; seeds 20261203 and 20261204.
- Model inputs: `feeding_period`, `sensor_state_at_decision`, `recent_missed_rate_7d`, `hours_since_last_completed_feeding`.
- Excluded from model inputs: `record_id`, `data_provenance`, target, chicken population, and feed quantity.
- Preprocessing is inside the sklearn pipeline and is fitted only on the training partition.

| Partition | Rows | Class 0 | Class 1 |
|---|---:|---:|---:|
| Train | 840 | 438 | 402 |
| Validation | 180 | 94 | 86 |
| Test | 180 | 94 | 86 |

## Training configuration

- Candidate: Logistic Regression (`solver=liblinear`, `C=1.0`, `class_weight=None`, `max_iter=1000`, `random_state=42`).
- Categorical preprocessing: OneHotEncoder with unknown categories ignored.
- Numeric preprocessing: StandardScaler.
- Majority baseline: always predicts the most frequent training class.
- Threshold selected on validation by maximizing positive-class F1: `0.500000`.
- Validation selection: Logistic Regression selected by validation positive-class F1 comparison.

## Validation results

### Logistic Regression at validation-selected threshold

| Metric | Value |
|---|---:|
| Confusion matrix (true rows, predicted columns; labels 0,1) | `[[75, 19], [25, 61]]` |
| Accuracy | 0.7556 |
| Precision (positive class 1) | 0.7625 |
| Recall (positive class 1) | 0.7093 |
| F1-score (positive class 1) | 0.7349 |
| Balanced accuracy | 0.7536 |

### Majority-class baseline

| Metric | Value |
|---|---:|
| Confusion matrix (true rows, predicted columns; labels 0,1) | `[[94, 0], [86, 0]]` |
| Accuracy | 0.5222 |
| Precision (positive class 1) | 0.0000 |
| Recall (positive class 1) | 0.0000 |
| F1-score (positive class 1) | 0.0000 |
| Balanced accuracy | 0.5000 |

## Final held-out test results

The test partition was not used for fitting, preprocessing, threshold selection, or model selection.

### Logistic Regression at validation-selected threshold

| Metric | Value |
|---|---:|
| Confusion matrix (true rows, predicted columns; labels 0,1) | `[[78, 16], [28, 58]]` |
| Accuracy | 0.7556 |
| Precision (positive class 1) | 0.7838 |
| Recall (positive class 1) | 0.6744 |
| F1-score (positive class 1) | 0.7250 |
| Balanced accuracy | 0.7521 |

### Majority-class baseline

| Metric | Value |
|---|---:|
| Confusion matrix (true rows, predicted columns; labels 0,1) | `[[94, 0], [86, 0]]` |
| Accuracy | 0.5222 |
| Precision (positive class 1) | 0.0000 |
| Recall (positive class 1) | 0.0000 |
| F1-score (positive class 1) | 0.0000 |
| Balanced accuracy | 0.5000 |

## Limitations

- All feature values and labels were simulated from assumptions in `datasets/README.md`; none are measured farm or device data.
- The seven-day missed-rate feature and consecutive-miss sequence are sampled independently, so rows are not coherent chronological histories.
- The target is generated stochastically from a declared score. Metrics therefore assess recovery of that simulation rule, not ground-truth backup need.
- This candidate is not integrated with Laravel or the AI API and must not be used to issue feeding commands.
- Do not enable automatic backup feeding based on these results. Real labeled data and separate validation are required.
