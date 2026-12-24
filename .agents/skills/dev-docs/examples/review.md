# Review Response Example

**File:** `dev/proposals/reference_data/02. LOAD_ALWAYS_PLURAL_FROM_JSON_REVIEW.md`

```markdown
---
id: "02"
title: "Load Always-Plural Words from JSON5 - Review"
type: review
status: approved
parent_decision: "01"
depends_on: ["01"]
impact_level: low
domain: reference-data
related_code:
  - "src/Ruflector.php"
created: "2026-03-26"
---

# Load Always-Plural Words from JSON5 - Review

**Related:** This is a response to [01. LOAD_ALWAYS_PLURAL_FROM_JSON.md](01.%20LOAD_ALWAYS_PLURAL_FROM_JSON.md)

## Summary
Proposal to replace hardcoded `ALWAYS_PLURAL` with JSON5 loading.
Approach is correct and aligns with the project architecture.

## Feedback

### Strengths
- Eliminates data duplication
- Consistent with approach already used for `always_singular_nouns.json5`
- Minimal code changes

### Concerns
1. **Performance:** File read on every call could slow things down
2. **Error handling:** What if JSON5 file is corrupted or missing?

### Questions
1. Should the result be cached in a static property for repeated calls?

## Recommendations
1. Cache loaded data in a static class property
2. Add `JsonException` and `file_get_contents` error handling
3. Simultaneously update `ALWAYS_SINGULAR` the same way for consistency

## Next Steps
- [ ] Implement data caching
- [ ] Add file operation error handling
- [ ] Update both constants (`ALWAYS_PLURAL` and similar) in one PR
```
