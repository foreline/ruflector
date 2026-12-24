# Domain-Specific Proposal Templates

Use these templates when the standard proposal structure needs to be extended for specific types of work in Ruflector.

---

## Morphological Rule Proposal

```markdown
# Morphological Rule: [Rule Description]

## Overview
What inflection pattern this rule addresses.

## Linguistic Basis
- Grammatical category: [gender / case / number / speech part]
- Declension type: [1st / 2nd / 3rd / irregular]
- Applicable words: ending pattern and examples

## Current Behavior
How the library currently handles these words (if at all).

## Proposed Rule

### Pattern
- Regex: `pattern$`
- Replacement: `replacement`
- Priority: [before/after which existing rule]

### Examples
| Input | Expected | Gender | Notes |
|-------|----------|--------|-------|
| word1 | result1  | masc   |       |
| word2 | result2  | fem    |       |

### Exceptions
Words that match the pattern but need different handling:
- exception1: reason
- exception2: reason

## Affected Files
- `src/Rules/NounPluralRules.php` or similar
- `src/reference/` JSON5 files (if exceptions needed)

## Testing Plan
- Standard words following the rule (5+ examples)
- Exception words
- Edge cases (compound expressions, case preservation)

## Compatibility
- Impact on existing tests
- Words that may change behavior
```

---

## Refactoring Proposal

```markdown
# Refactoring: [Component/Module Name]

## Current Problems
List specific issues with current implementation:
- Problem 1: Description
- Problem 2: Description

## Code Smells Identified
- [ ] Hardcoded data that should be in reference files
- [ ] Duplicated patterns across rules
- [ ] Missing mb_* functions for Cyrillic
- [ ] Overgrown JSON5 dictionaries with rule-following words
- [ ] Other: [specify]

## Refactoring Goals
1. Goal 1
2. Goal 2

## Proposed Changes

### Change 1: [Description]
**Before:**
[Current code]

**After:**
[Refactored code]

**Rationale:** Why this change improves the code.

## Risk Assessment
- **High Risk:** Areas where refactoring could break inflection rules
- **Medium Risk:** Areas requiring careful testing with diverse word sets
- **Low Risk:** Safe refactorings (renaming, extracting methods)

## Testing Strategy
- Words affected by the change (10+ examples per rule)
- Run full test suite: `vendor/bin/phpunit`
- Run PHPStan: `composer phpstan`

## Backward Compatibility
How to maintain BC during transition.
```

---

## Linguistic Analysis

```markdown
# Linguistic Analysis: [Topic]

## Scope
What aspect of Russian morphology this analysis covers.

## Grammatical Rules

### Rule 1: [Pattern]
- **Applies to:** [gender, declension type]
- **Pattern:** ending X -> ending Y
- **Examples:** word1, word2, word3
- **Frequency:** [common / uncommon / rare]

### Rule 2: [Pattern]
- **Applies to:** ...

## Exceptions and Irregular Forms
- Word 1: expected form vs. actual form, reason
- Word 2: ...

## Current Library Coverage
| Rule | Implemented | File | Notes |
|------|------------|------|-------|
| Rule 1 | Yes/No | `src/Rules/...` | |
| Rule 2 | Yes/No | | |

## Recommendations
- Rules to implement algorithmically
- Words to add to exception dictionaries
- Tests to add

## References
- Grammatical sources or reference materials used
```