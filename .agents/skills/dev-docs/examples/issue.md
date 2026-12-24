# Issue Example

**File:** `dev/issues/pluralization/01. INCORRECT_NEUTER_MYA_PLURALIZATION.md`

```markdown
---
id: "01"
title: "Incorrect Pluralization for Neuter Nouns Ending in -мя"
type: bug
status: resolved
severity: high
domain: rules
related_code:
  - "src/Rules/NounPluralRules.php"
  - "src/Ruflector.php"
related_docs: []
created: "2026-03-26"
---

# Incorrect Pluralization for Neuter Nouns Ending in -мя

## Description
Neuter nouns ending in "-мя" (irregular declension group) are pluralized incorrectly.
The word "время" becomes "времи" instead of "времена".

## Steps to Reproduce
1. Create a Ruflector instance
2. Call `$ruflector->pluralize('время')`
3. Observe incorrect result "времи" instead of "времена"

## Expected Behaviour
Replace the ending "-мя" with "-мена" in the plural forms below.
- время -> времена
- имя -> имена
- пламя -> пламена

## Actual Behaviour
Words are processed by the general neuter rule which strips "-я" and adds "-и",
producing incorrect results.

## Root Cause Analysis
`NounPluralRules::NEUTER` lacks a special pattern for the ending `мя$`.
The word falls through to the general rule `я$ -> и`.

## Proposed Fix
Add pattern `'мя$' => 'мена'` to `NounPluralRules::NEUTER` with higher priority
than the general `я$` rule.

## Acceptance Criteria
- [ ] время -> времена
- [ ] имя -> имена
- [ ] пламя -> пламена
- [ ] Existing tests do not break
```
