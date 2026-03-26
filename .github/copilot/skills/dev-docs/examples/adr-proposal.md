# ADR Proposal Example (01. file)

**File:** `dev/adr/morphology/algorithmic_case_detection/01. ALGORITHMIC_CASE_DETECTION.md`

```markdown
---
id: "01"
title: "Algorithmic Case Detection - Analysis & Proposal"
type: architectural
status: draft
parent_decision: "00"
depends_on: ["00"]
impact_level: high
domain: grammatical-case
related_code:
  - "src/GrammaticalCase/GrammaticalCaseDetector.php"
  - "src/reference/grammatical_cases/genitive_patterns.json"
  - "src/reference/grammatical_cases/prepositional_patterns.json"
author: "AI Agent"
created: "2026-03-26"
---

# Algorithmic Case Detection - Analysis & Proposal

**Related:** [00. ALGORITHMIC_CASE_DETECTION.md](00.%20ALGORITHMIC_CASE_DETECTION.md)

## Context
Current case detection uses JSON dictionaries that contain both true exceptions
and words following standard Russian declension rules. This leads to growing
dictionaries and complicates maintenance.

## Problem Statement
- JSON files contain hundreds of words, most following standard rules
- Each new word requires manual addition to dictionaries
- No clear separation between rules and exceptions

## Proposed Solution
Create algorithmic case detection based on gender, ending, and phonetic patterns.
Reduce JSON dictionaries to true exceptions only.

### Implementation Details
1. Determine word gender -> select declension template
2. Regex patterns for endings per case and declension type
3. Hierarchy: algorithmic rules -> then exception dictionary

### Benefits
- Scalability: new words handled automatically
- Linguistic correctness: rules based on grammar, not enumeration
- Reduced JSON dictionary size

### Drawbacks
- Regex complexity for non-standard cases
- Potential regressions in existing behavior

## Implementation Plan

### Phase 1: Classify words in JSON
- Separate existing entries into "standard rules" and "exceptions"

### Phase 2: Algorithmic rules
- Implement case detection by gender + ending in `GrammaticalCaseDetector`

### Phase 3: Migration
- Reduce JSON files to exceptions only
- Update tests

## Success Criteria
- [ ] All existing tests pass without changes
- [ ] JSON files reduced by at least 70%
- [ ] PHPStan passes without errors
```