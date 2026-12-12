# SmartFeeder Owner-Feeding Dataset v2

**SYNTHETIC SIMULATED DATA - NOT REAL FARM DATA.** This version models the corrected owner-led workflow. It contains no real farm observations, real sensor captures, or verified evidence that a backup feeding is needed. It is for a reproducible academic proof of concept only.

## Files and version protection

- Dataset: `smartfeeder_owner_feeding_dataset_v2.csv`
- Generator and validator: `generate_smartfeeder_dataset_v2.py`
- V2 uses separate filenames and refuses to overwrite its CSV unless `--force` is explicitly supplied. V1 dataset, generator, model, metadata, and reports are not read or changed.
- Generating this dataset does not train a model or alter Laravel, the database, ESP32 firmware, or feeding history.

## Owner feeding workflow represented

The three times are owner feeding times, not automatic regular feeding commands:

| Period | Expected owner feeding time |
|---|---:|
| Morning | 7:00 AM |
| Noon | 12:00 PM |
| Afternoon | 4:30 PM |

For every period, the owner may complete a **manual** feeding from the expected time through the 10-minute grace deadline, inclusive. A completion in that interval is recorded as `COMPLETED`; its timestamp updates the scenario's latest successful manual feeding time, and the period has no AI decision. If no successful manual completion exists at the deadline, the period is `MISSED`, becomes AI eligible, and the shadow decision timestamp equals the grace deadline. In 12% of missed scenarios, the owner later completes a manual feeding before the next owner period. That future completion is recorded in the event row, does not change eligibility or the already-taken AI snapshot, and updates elapsed-time history for subsequent decisions. The simulation never creates or assumes an automatic regular scheduled feeding command. A shadow recommendation is not a feeding command.

Each of 200 independent scenarios contains 7 days of simulated history followed by 35 exported chronological days (105 owner periods). The seven history days provide the 21 previous owner-period outcomes needed for a full seven-day missed rate at the first exported decision. Schedule intervals are 5 hours from Morning to Noon, 4.5 hours from Noon to Afternoon, and 14.5 hours from Afternoon to the next Morning. Manual completion times are sampled within the relevant grace window; late completions are sampled after the deadline and before the next expected period. Completion probabilities are simulation assumptions: Morning 0.84, Noon 0.80, Afternoon 0.86; late completion probability after a miss is 0.12.

All timestamps are local SmartFeeder scenario time (Asia/Manila wall-clock values without an offset). Each scenario starts on the fixed synthetic date 2026-01-01. Scenario RNG seeds are derived reproducibly from base seed `20261205` and scenario number.

## CSV fields

| Column | Meaning |
|---|---|
| `record_id` | Unique synthetic owner-period row identifier. |
| `data_provenance` | Explicit synthetic data disclosure on every row. |
| `scenario_id` | Independent simulated chronological history. |
| `scenario_split` | Scenario-level `train`, `validation`, or `test` assignment; keep all rows in the assigned partition. |
| `scenario_day_index` | Day index in the 35-day exported history. |
| `period_index` | Daily period order: 0 Morning, 1 Noon, 2 Afternoon. |
| `expected_owner_feeding_at` | Expected owner feeding timestamp. |
| `feeding_period` | One of the three fixed system periods; one of the four model features. |
| `manual_feeding_status` | `COMPLETED` for an owner-initiated manual feeding inside grace; `MISSED` if no completion existed at the grace deadline. |
| `manual_feeding_completion_at` | Actual simulated manual completion timestamp. It can be after the deadline on an eligible missed row; blank if no completion occurs in the simulated interval. |
| `grace_deadline_at` | Expected owner time plus 10 minutes. |
| `missed_feeding_eligible` | `TRUE` only when no successful manual completion exists by the deadline. |
| `ai_decision_at` | Deadline for eligible missed periods; blank for completed periods. |
| `sensor_reading_at` | Timestamp of the simulated binary sensor observation; exactly the AI decision timestamp for eligible rows, blank when no AI decision exists. |
| `sensor_state_at_decision` | Simulated `FEED_DETECTED` or `NO_FEED` at the AI decision time; blank when no AI decision exists. One of the four model features. |
| `recent_missed_rate_7d` | Missed count among the preceding 21 chronological owner periods, divided by 21; blank for completed periods. One of the four model features. |
| `hours_since_last_completed_feeding` | Elapsed hours from the latest successful manual completion before this decision to the decision timestamp; blank for completed periods. One of the four model features. |
| `backup_recommended` | Deterministic simulated policy label (`1` recommend, `0` do not recommend); blank when the current period was manually completed. |
| `history_window_missed_flags` | 21-character prior history, oldest to newest: `M` missed, `C` manually completed. Supports auditing the seven-day feature. |
| `last_successful_manual_feeding_at` | Latest successful manual completion before the current period/decision; supports auditing elapsed hours. |

The model inputs remain exactly `feeding_period`, `sensor_state_at_decision`, `recent_missed_rate_7d`, and `hours_since_last_completed_feeding`. Use only eligible rows (`missed_feeding_eligible=TRUE`) for model training. Do not feed audit identifiers, timestamps, scenario assignments, provenance, eligibility, completion status, or target into the model.

## Sensor assumptions

The sensor is binary availability information, not a weight or quantity measurement. For an eligible decision, the generator samples `NO_FEED` with probability `min(0.10 + 0.018 * hours_since_last_completed_feeding + 0.15 * recent_missed_rate_7d, 0.85)`; otherwise it samples `FEED_DETECTED`. This is a declared synthetic observation model, not a physical sensor simulation or a claim about actual feeder contents. A `NO_FEED` state means the policy does not recommend backup feeding because the local feed-availability gate would block execution.

## Deterministic synthetic label policy

For an eligible missed period, `backup_recommended=1` only when the sensor says `FEED_DETECTED` **and** at least one rule is true:

1. It is Morning and elapsed time since the last successful manual feeding is at least 12 hours.
2. Elapsed time is at least 18 hours, regardless of period.
3. The previous seven-day missed rate is at least 0.30 and elapsed time is at least 8 hours.

All other eligible rows receive label `0`. Completed owner periods have no label because the workflow skips AI for them. These thresholds are invented policy assumptions, not observed needs or agronomic recommendations. The label describes the simulated recommendation only; it does not authorize or execute a feeding command. The policy depends only on the four model features. Therefore identical feature vectors receive the same label. Sensor state itself is generated from a seeded probabilistic assumption, separately from the deterministic target policy.

## Validation and leakage controls

The generator validates:

- Exactly 200 scenarios x 35 days x 3 periods = 21,000 exported rows.
- Expected period timestamps and the 7:00 AM, 12:00 PM, and 4:30 PM sequence.
- Each grace deadline is exactly 10 minutes after expected time.
- A within-grace manual completion is inside the inclusive deadline; completed rows have no AI decision or target. Any post-deadline completion follows the AI decision and precedes the next expected period.
- Missed-at-deadline rows are eligible and have an AI decision exactly at the deadline; any later owner completion is not used for that decision.
- The simulated sensor observation timestamp equals the AI decision timestamp.
- Seven-day missed rate equals the count of `M` in the preceding 21-period history window.
- Elapsed hours equal the difference between AI decision time and the latest successful manual feeding timestamp.
- Manual completion timestamps, including late completion after an AI decision, update elapsed-time history for subsequent periods.
- Eligible rows have complete model inputs and a binary target; empty AI fields on completed rows are intentional.
- Unique row and scenario-period keys, no duplicate simulated outcome histories, and no conflicting labels for identical four-feature vectors.
- Scenario-level split assignment with no scenario crossing partitions: 140 train, 30 validation, 30 test. This is 70/15/15 by independent scenario, not random row splitting.

These checks establish internal consistency with the generator's assumptions, not real-world validity. A future trainer must filter to eligible rows and honor `scenario_split`; it must fit preprocessing on training scenarios only and leave validation/test scenarios untouched for their intended use.

## Generated v2 validation summary

The generated file contains 21,000 owner-period rows across 200 scenarios. It records 17,540 periods completed manually within grace and 3,460 periods missed at the deadline and eligible for shadow AI evaluation. Of those missed periods, 434 have a later manual completion before the next period; that later event updates subsequent history but is not used for the already-created decision.

Eligible-row label distribution:

| Label | Count | Share |
|---|---:|---:|
| `0` - no backup recommendation | 2,686 | 77.63% |
| `1` - backup recommendation under the synthetic policy | 774 | 22.37% |

The scenario split is 140 train, 30 validation, and 30 test scenarios. This corresponds to 2,420 / 545 / 495 eligible rows respectively. Split label counts are train 1,869/551, validation 429/116, and test 388/107 for labels 0/1.

The generator reported zero duplicate simulated outcome histories, zero conflicting labels for identical model inputs, zero missing model values on eligible rows, and zero missing required non-conditional fields. The CSV SHA-256 is `e149d23a80f61b73d520cefcc719023e1ba7fc1426b27877014ac5b737f99119`.

## Reproduce

From the project root:

```powershell
& 'ai_service/venv/Scripts/python.exe' ai_service/datasets/generate_smartfeeder_dataset_v2.py --force
```

The generator refuses to replace an existing v2 dataset unless explicitly run with `--force`. Use that flag only when intentionally regenerating this v2 CSV from its fixed seed. It reports validation results, class counts, scenario-level split counts, and the output SHA-256. It does not train a model.

## Limitations

- Completion behavior, sensor state, and labels are entirely synthetic assumptions.
- The target is a transparent policy label, so a high model score would show recovery of this policy, not predictive performance on actual owners or farms.
- The sensor process is a simple probability rule, not validated against the IR sensor's physical behavior.
- No population or feed quantity is represented.
- No model was trained as part of v2 dataset generation. Automatic backup feeding must remain disabled.
