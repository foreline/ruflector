# Issue Example

**File:** `dev/issues/pluralization/01. INCORRECT_NEUTER_MYA_PLURALIZATION.md`

```markdown
---
id: "01"
title: "Incorrect Pluralization for Neuter Nouns Ending in -mya"
type: bug
status: resolved
severity: high
domain: rules
related_code:
  - "src/Rules/NounPluralRules.php"
  - "src/Ruflector.php"
related_docs: []
author: "AI Agent"
created: "2026-03-26"
---

# Incorrect Pluralization for Neuter Nouns Ending in -mya

## Description
Neuter nouns ending in "-mya" (irregular declension group) are pluralized incorrectly.
The word "vremya" becomes "vremi" instead of "vremena".

## Steps to Reproduce
1. Create a Ruflector instance
2. Call `$ruflector->pluralize('vremya')`
3. Observe incorrect result "vremi" instead of "vremena"

## Expected Behaviour
Irregular nouns ending in "-mya" should receive the "-ena" suffix in plural:
- vremya -> vremena
- imya -> imena
- plamya -> plamena

## Actual Behaviour
Words are processed by the general neuter rule which strips "-ya" and adds "-i",
producing incorrect results.

## Root Cause Analysis
`NounPluralRules::NEUTER` lacks a special pattern for the ending `mya$`.
The word falls through to the general rule `ya$ -> i`.

## Proposed Fix
Add pattern `'mya$' => 'mena'` to `NounPluralRules::NEUTER` with higher priority
than the general `ya$` rule.

## Acceptance Criteria
- [ ] vremya -> vremena
- [ ] imya -> imena
- [ ] plamya -> plamena
- [ ] Existing tests do not break
```