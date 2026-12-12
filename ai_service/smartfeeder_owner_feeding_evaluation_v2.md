# SmartFeeder owner-feeding candidate v2: evaluation

> **SYNTHETIC SIMULATED DATA - NOT REAL FARM DATA.** These results measure recovery of the documented synthetic policy only. They do not establish real-world poultry accuracy, safety, or deployment readiness.

## Workflow and task

Each eligible example is a missed owner feeding period evaluated at its 10-minute grace deadline. Successful manual feedings within grace are excluded from AI training and evaluation. The period times are owner expectations, not automatic normal feeding commands. Model output is a recommendation only and cannot activate a servo.

## Dataset and split

- Dataset SHA-256: `e149d23a80f61b73d520cefcc719023e1ba7fc1426b27877014ac5b737f99119`
- All period rows: 21000; AI-eligible missed rows: 3460
- Eligible target counts: `{'0': 2686, '1': 774}` (0 NO_BACKUP_NEEDED, 1 BACKUP_NEEDED)
- Scenario split counts: `{'train': 140, 'validation': 30, 'test': 30}`
- Eligible rows by split: `{'train': 2420, 'validation': 545, 'test': 495}`
- Eligible class counts by split (0/1): `{'train': {'0': 1869, '1': 551}, 'validation': {'0': 429, '1': 116}, 'test': {'0': 388, '1': 107}}`
- Features: `feeding_period, sensor_state_at_decision, recent_missed_rate_7d, hours_since_last_completed_feeding`
- Split is inherited from independent `scenario_id` groups. No row-level random split was performed.
- Preprocessing was fit separately inside each candidate pipeline using training rows only.

## Algorithm and selection

- Algorithm: Decision Tree Classifier. A constrained tree can represent the synthetic policy's categorical/numeric threshold interactions and is easier to inspect than a black-box model for this rule-based proof of concept.
- Selected parameters: `{'max_depth': 3, 'min_samples_leaf': 5, 'class_weight': 'balanced'}`
- Threshold: `0.835743` selected using validation only.
- Validation objective: maximize BACKUP_NEEDED F2/recall subject to at least 0.50 precision when any threshold satisfies the guard; otherwise use the best F2 threshold.
- Categorical preprocessing: one-hot encoding; numeric features pass through unchanged. The fitted preprocessor and complete inference pipeline are saved separately.

## Validation metrics

### Decision tree candidate

| Metric | Value |
|---|---:|
| Confusion matrix (true rows, predicted columns; 0,1) | `[[428, 1], [0, 116]]` |
| Accuracy | 0.9982 |
| Precision (BACKUP_NEEDED) | 0.9915 |
| Recall (BACKUP_NEEDED) | 1.0000 |
| F1 (BACKUP_NEEDED) | 0.9957 |
| Balanced accuracy | 0.9988 |
| False positives | 1 |
| False negatives | 0 |

### Majority-class baseline

| Metric | Value |
|---|---:|
| Confusion matrix (true rows, predicted columns; 0,1) | `[[429, 0], [116, 0]]` |
| Accuracy | 0.7872 |
| Precision (BACKUP_NEEDED) | 0.0000 |
| Recall (BACKUP_NEEDED) | 0.0000 |
| F1 (BACKUP_NEEDED) | 0.0000 |
| Balanced accuracy | 0.5000 |
| False positives | 0 |
| False negatives | 116 |

## Per-class validation performance

| Class | Precision | Recall | F1 | Support |
|---|---:|---:|---:|---:|
| NO_BACKUP_NEEDED | 1.0000 | 0.9977 | 0.9988 | 429 |
| BACKUP_NEEDED | 0.9915 | 1.0000 | 0.9957 | 116 |

## Untouched test metrics

The test scenarios were not used to fit preprocessing, select hyperparameters, or choose a threshold.

### Decision tree candidate

| Metric | Value |
|---|---:|
| Confusion matrix (true rows, predicted columns; 0,1) | `[[388, 0], [0, 107]]` |
| Accuracy | 1.0000 |
| Precision (BACKUP_NEEDED) | 1.0000 |
| Recall (BACKUP_NEEDED) | 1.0000 |
| F1 (BACKUP_NEEDED) | 1.0000 |
| Balanced accuracy | 1.0000 |
| False positives | 0 |
| False negatives | 0 |

### Majority-class baseline

| Metric | Value |
|---|---:|
| Confusion matrix (true rows, predicted columns; 0,1) | `[[388, 0], [107, 0]]` |
| Accuracy | 0.7838 |
| Precision (BACKUP_NEEDED) | 0.0000 |
| Recall (BACKUP_NEEDED) | 0.0000 |
| F1 (BACKUP_NEEDED) | 0.0000 |
| Balanced accuracy | 0.5000 |
| False positives | 0 |
| False negatives | 107 |

## Per-class test performance

| Class | Precision | Recall | F1 | Support |
|---|---:|---:|---:|---:|
| NO_BACKUP_NEEDED | 1.0000 | 1.0000 | 1.0000 | 388 |
| BACKUP_NEEDED | 1.0000 | 1.0000 | 1.0000 | 107 |

## Sensor-state label limitation

In the v2 labels, all 1,006 NO_FEED rows are class 0; none are class 1. Among FEED_DETECTED rows, 1,680 are class 0 and 774 are class 1. In particular, the dataset assigns class 0 to every NO_FEED example. This encodes the generator's safety-oriented synthetic policy; it does **not** establish that an unavailable feed supply means backup is unnecessary. NO_FEED is a physical availability/safety state, whereas NO_BACKUP_NEEDED is the model's synthetic recommendation class. A future domain policy must define what AI should recommend in this condition without altering these v2 labels silently.

The candidate's sensor-stratified test confusion counts are included in the JSON report. Because the target rule directly uses sensor state, these results are especially susceptible to reproducing the declared policy rather than learning real feeding need.

## Interpretation and safety

- `BACKUP_NEEDED` and `NO_BACKUP_NEEDED` are labels for a synthetic shadow recommendation. Neither value sends a command or operates hardware.
- Do not infer actual need, animal welfare, or physical feed availability from the model class alone.
- The dataset and its labels are simulated. No real farm or ESP32 measurements were used.
- This v2 candidate is suitable only for further offline academic review. It is not suitable for production integration or automatic feeding.
- Automatic backup feeding remains disabled.
