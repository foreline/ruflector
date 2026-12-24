# Proposal Example

**File:** `dev/proposals/reference_data/01. LOAD_ALWAYS_PLURAL_FROM_JSON.md`

```markdown
---
id: "01"
title: "Load Always-Plural Words from JSON5 File"
type: refactoring
status: draft
parent_decision: null
depends_on: []
impact_level: low
domain: reference-data
related_code:
  - "src/Ruflector.php"
  - "src/reference/nouns/always_plural_nouns.json5"
  - "src/reference/ReferenceDataLoader.php"
created: "2026-03-26"
---

# Load Always-Plural Words from JSON5 File

## Context
The `ALWAYS_PLURAL` constant in `Ruflector.php` contains a hardcoded list of
pluralia tantum words. There is a `@fixme` comment to load from JSON5 file.

## Problem Statement
- Exception word list is duplicated: in PHP constant and in JSON5 file
- Adding a new word requires changing PHP code instead of reference data
- Violates single source of truth principle

## Proposed Solution
Replace `ALWAYS_PLURAL` constant with data loaded from
`src/reference/nouns/always_plural_nouns.json5` via `ReferenceDataLoader`.

### Benefits
- Single data source - JSON5 file
- Adding words does not require PHP code changes
- Consistent with other reference data in the project

### Drawbacks
- Additional file read operation (can be cached)

## Implementation Plan

### Phase 1: Load from JSON5
- Use `ReferenceDataLoader` to load `always_plural_nouns.json5`
- Remove `ALWAYS_PLURAL` constant
- Cache result in instance property

## Success Criteria
- [ ] Data loaded from JSON5 file
- [ ] `ALWAYS_PLURAL` constant removed
- [ ] All tests pass
- [ ] PHPStan passes
```