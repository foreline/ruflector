# ADR Task Example (00. file)

**File:** `dev/adr/morphology/algorithmic_case_detection/00. ALGORITHMIC_CASE_DETECTION.md`

```markdown
# Algorithmic Case Detection

Research into replacing JSON-based case dictionaries with algorithmic grammatical rules.

## Current State
- Case detection relies on JSON files (`genitive_patterns.json`, `prepositional_patterns.json`)
- Files contain both real exceptions and words that follow standard Russian grammar rules
- Approach does not scale - every new word requires a dictionary update

## Tasks
- [x] Research current implementation in `GrammaticalCaseDetector`
- [x] Classify words in JSON: standard rules vs. true exceptions
- [x] Formulate algorithmic rules for standard cases

**Result:** [01. ALGORITHMIC_CASE_DETECTION.md](01.%20ALGORITHMIC_CASE_DETECTION.md)
```