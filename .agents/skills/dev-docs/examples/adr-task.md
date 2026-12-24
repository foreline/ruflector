# ADR Task Example (00. file)

**File:** `dev/adr/morphology/algorithmic_case_detection/00. ALGORITHMIC_CASE_DETECTION.md`

```markdown
---
id: "00"
title: "Algorithmic Case Detection"
type: task
status: open
domain: grammatical-case
related_code:
  - "src/GrammaticalCase/GrammaticalCaseDetector.php"
created: "2026-03-26"
---

# Algorithmic Case Detection

Research into replacing JSON5-based case dictionaries with algorithmic grammatical rules.

## Current State
- Case detection relies on JSON5 files (`genitive_patterns.json5`, `prepositional_patterns.json5`)
- Files contain both real exceptions and words that follow standard Russian grammar rules
- Approach does not scale - every new word requires a dictionary update

## Tasks
- [ ] Research current implementation in `GrammaticalCaseDetector`
- [ ] Classify words in JSON5 as regular forms or exceptions
- [ ] Formulate algorithmic rules for standard cases

**Result:** [01. ALGORITHMIC_CASE_DETECTION.md](01.%20ALGORITHMIC_CASE_DETECTION.md)
```
