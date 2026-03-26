---
name: dev-docs
description: >-
  Creates and manages development documents — proposals, issues, and architectural decision records (ADR).
  All documents live under `./dev/` grouped by topic subdirectories:
  `./dev/proposals/{topic}/`, `./dev/issues/{topic}/`, and `./dev/adr/{topic}/`.
  Use this skill when: suggesting new features or architectural changes, proposing refactoring strategies,
  documenting design decisions, writing issue reports, creating review responses or iterations, or discussing
  complex implementation approaches.
  Triggers: "write a proposal", "create an ADR", "document the design", "file an issue", "write up the problem", "review response", "document the analysis/findings".
---

# Dev Docs

Create and manage development documentation: **proposals**, **issues**, and **architectural decision records (ADR)**.

## Directory Layout

All three categories use **topic subdirectories**. Documents are numbered per-topic.

```
dev/
├── proposals/{topic}/       # Design proposals grouped by topic
│   └── caching/
│       ├── 01. RESPONSE_CACHING.md
│       └── 02. RESPONSE_CACHING_REVIEW.md
├── issues/{topic}/          # Bug reports and improvements grouped by topic
│   └── performance/
│       └── 01. SLOW_QUERY_ON_LARGE_DATASETS.md
└── adr/{topic}/             # Architectural decisions grouped by topic
    ├── authentication/
    │   └── token_refresh/
    │       ├── 00. TOKEN_REFRESH_STRATEGY.md     ← task / problem statement
    │       └── 01. TOKEN_REFRESH_STRATEGY.md     ← analysis & proposal
    ├── logging/
    │   └── structured_logging/
    └── configuration/
        └── environment/
```

### Key Rules

| Category   | Path pattern                                | Numbering scope       |
|------------|---------------------------------------------|-----------------------|
| Proposals  | `./dev/proposals/{topic}/XX. NAME.md`       | Per-topic directory   |
| Issues     | `./dev/issues/{topic}/XX. NAME.md`          | Per-topic directory   |
| ADRs       | `./dev/adr/{topic}/XX. NAME.md`             | Per-topic directory   |

- **ADR `00.` files** are task/problem definitions — short documents outlining what needs to be researched or solved.
- **ADR `01+` files** are the analysis, proposal, or decision documents produced by the task.
- **Topic directories** use `lowercase_with_underscores`. May be nested (e.g., `authentication/token_refresh/`).

---

## Naming Convention

### Format
```
XX. SHORT_DESCRIPTION.md
```

- `XX` — two-digit incremental number (00, 01, 02, …)
- `SHORT_DESCRIPTION` — UPPERCASE English words separated by underscores
- Topic subdirectories: `lowercase_with_underscores`

### Examples
```
✅ GOOD:
dev/proposals/caching/01. RESPONSE_CACHING.md
dev/proposals/caching/02. RESPONSE_CACHING_REVIEW.md
dev/issues/performance/01. SLOW_QUERY_ON_LARGE_DATASETS.md
dev/adr/authentication/token_refresh/00. TOKEN_REFRESH_STRATEGY.md

❌ BAD:
dev/proposals/01. RESPONSE_CACHING.md             (missing topic dir)
dev/issues/Performance/01. bug.md                  (uppercase dir, lowercase title)
dev/adr/AUTHENTICATION/01. STRATEGY.md             (uppercase dir)
```

---

## Linking Convention

Always URL-encode spaces as `%20` in Markdown links.

```markdown
✅ [01. STATUS_IMPLEMENTATION.md](01.%20STATUS_IMPLEMENTATION.md)
❌ [01. STATUS_IMPLEMENTATION.md](01. STATUS_IMPLEMENTATION.md)     ← unencoded space
```

Cross-category links use relative paths from the linking file:

```markdown
Related ADR: [01. TOKEN_REFRESH_STRATEGY.md](../../adr/authentication/token_refresh/01.%20TOKEN_REFRESH_STRATEGY.md)
Related issue: [01. SLOW_QUERY_ON_LARGE_DATASETS.md](../../issues/performance/01.%20SLOW_QUERY_ON_LARGE_DATASETS.md)
```

---

## Document Templates

> **Every document MUST start with YAML frontmatter** (the `---` delimited block).

### ADR Task Template (00. files)

```markdown
# [Topic Title]

Brief description of what needs to be researched or solved.

## Current State
Summary of the current situation or observed problem.

## Tasks
- [ ] Research / analyse the current implementation
- [ ] Identify root causes or improvement opportunities
- [ ] Write detailed analysis and proposal in a separate document

### Output
- Proposal: [01. TOPIC_NAME.md](01.%20TOPIC_NAME.md)
```

### Proposal / ADR Analysis Template

```markdown
---
id: "XX"
title: "Document Title"
type: architectural          # architectural | refactoring | feature
status: draft                # draft | in-review | approved | implemented | rejected
parent_decision: null        # ID of parent document, or null
depends_on: []               # IDs of documents this depends on
impact_level: medium         # low | medium | high
domain: "context-name"       # project-specific domain (e.g., morphology, gender, grammatical-case, speech-part, rules, reference-data)
related_code: []             # e.g., ["src/Rules/NounPluralRules.php"]
author: "AI Agent"
created: "YYYY-MM-DD"
---

# [Document Title]

**Related:** [Link to task file or previous document if applicable]

## Context
Brief description of the problem or opportunity.

## Current Situation
What exists today and why it is insufficient.

## Problem Statement
Clear definition of the problem to solve.

## Proposed Solution
Detailed explanation of the suggested approach.

### Architecture / Implementation Details

### Benefits
- Benefit 1

### Drawbacks
- Drawback 1

### Alternatives Considered

## Implementation Plan

### Phase 1: [Description]
- Step 1

## Impact Analysis

### Breaking Changes
### Migration Path
### Backward Compatibility

## Success Criteria
- [ ] Criterion 1

## Open Questions
- Question 1?

## References
- [Related Document](link)
```

### Issue Template

```markdown
---
id: "XX"
title: "Issue Title"
type: bug                    # bug | improvement | task
status: open                 # open | in-progress | resolved | wont-fix
severity: medium             # low | medium | high | critical
domain: "context-name"       # project-specific domain (e.g., morphology, gender, grammatical-case, speech-part, rules, reference-data)
related_code: []
related_docs: []
author: "AI Agent"
created: "YYYY-MM-DD"
---

# [Issue Title]

## Description
Clear description of the bug, improvement, or task.

## Steps to Reproduce (bugs only)
1. Step 1

## Expected Behaviour
## Actual Behaviour

## Environment
- OS: …
- Runtime version: …

## Root Cause Analysis
## Proposed Fix

## Related Documents
- [Link to related ADR or proposal](relative/path)

## Acceptance Criteria
- [ ] Criterion 1
```

### Review Response Template

```markdown
---
id: "XX"
title: "Response Title"
type: review
status: draft
parent_decision: "XX"
depends_on: ["XX"]
impact_level: medium
domain: "context-name"       # project-specific domain (e.g., morphology, gender, grammatical-case, speech-part, rules, reference-data)
related_code: []
author: "AI Agent"
created: "YYYY-MM-DD"
---

# [Response Title]

**Related:** This is a response to [XX. ORIGINAL_DOCUMENT.md](XX.%20ORIGINAL_DOCUMENT.md)

## Summary

## Feedback
### Strengths
### Concerns
### Questions

## Alternative Suggestions
## Recommendations

## Next Steps
- [ ] Action item 1
```

---

## Step-by-Step Process

### Finding the Next Number

Use the helper script to find the next available number in any topic directory:

```powershell
& .\.github\copilot\skills\dev-docs\scripts\find-next-number.ps1 -Path .\dev\proposals\caching\
# Output: 03
```

Or manually:

```powershell
Get-ChildItem -Path .\dev\<category>\<topic>\ -Filter "*.md" | Sort-Object Name | Select-Object -Last 5
```

### Creating a New Proposal

1. **Determine topic** — pick or create a `lowercase_underscore` subdirectory under `.\dev\proposals\`.
2. **Find next number** in the topic folder.
3. **Create file** using the Proposal template.
4. **Fill all relevant sections**, remove sections that don't apply, and link related documents.

### Creating a New Issue

1. **Determine topic** — pick or create a `lowercase_underscore` subdirectory under `.\dev\issues\`.
2. **Find next number** in the topic folder.
3. **Create file** using the Issue template.
4. **Link related ADRs or proposals** using relative paths.

### Creating a New ADR

1. **Determine topic** — pick or create under `.\dev\adr\`. May be nested (e.g., `authentication\token_refresh\`).
2. **Find next number** in the topic folder.
3. **Create `00.` task file** (if starting fresh) using the ADR Task template.
4. **Create `01+` analysis/proposal** using the Proposal template, linking back to the `00.` task.

### Creating a Review / Response

1. **Find the original document** in its topic folder.
2. **Create the next numbered file** with `_REVIEW` suffix.
3. **Link to the original** using the Review Response template.

### Creating an Iteration

When updating a document based on feedback:

```
Original:  01. FEATURE_X.md
Review:    02. FEATURE_X_REVIEW.md
Iteration: 03. FEATURE_X_V2.md
```

Update metadata:
```yaml
id: "03"
parent_decision: "01"
depends_on: ["01", "02"]
supersedes: ["01"]
```

Link both previous documents:
```markdown
**Related:**
- Original: [01. FEATURE_X.md](01.%20FEATURE_X.md)
- Review: [02. FEATURE_X_REVIEW.md](02.%20FEATURE_X_REVIEW.md)
```

---

## Examples

See full examples in the [examples/](examples/) directory:

- [ADR task (00. file)](examples/adr-task.md)
- [ADR proposal (01. file)](examples/adr-proposal.md)
- [Issue](examples/issue.md)
- [Proposal](examples/proposal.md)
- [Review response](examples/review.md)

## Domain-Specific Templates

For extended structures, see [references/domain-specific-templates.md](references/domain-specific-templates.md):

- **Architecture Proposal** — component responsibilities, data flow, technology stack, design patterns
- **Refactoring Proposal** — current problems, code smells checklist, before/after changes, risk assessment
- **Feature Proposal** — user story, functional/non-functional requirements, entities, use cases, API endpoints

## Scripts

- [scripts/find-next-number.ps1](scripts/find-next-number.ps1) — finds the next available document number in a topic directory.

---

## Checklists

### Before Creating Any Document
- [ ] Checked existing documents for duplicates
- [ ] Determined topic subdirectory (create if needed)
- [ ] Found next incremental number in the topic folder
- [ ] Chosen descriptive UPPERCASE_NAME
- [ ] Identified related documents to link
- [ ] Prepared metadata: type, domain, related_code

### Document Content
- [ ] YAML frontmatter complete and valid
- [ ] Clear problem statement or description
- [ ] All relevant sections filled
- [ ] Links URL-encoded (spaces as `%20`)
- [ ] Cross-category links use correct relative paths

### Review / Response
- [ ] Linked to original document
- [ ] `parent_decision` and `depends_on` set correctly

### After Creation
- [ ] File is in the correct topic directory
- [ ] File name follows `XX. UPPERCASE_NAME.md` convention

---

## Common Pitfalls

| Mistake | Fix |
|---|---|
| `01. NEW_FEATURE.md` (vague) | `01. BATCH_UPLOAD_OPTIMIZATION.md` (specific) |
| `(01. NAME.md)` unencoded space | `(01.%20NAME.md)` encode as `%20` |
| Missing frontmatter fields | Always include: `id`, `title`, `type`, `status`, `domain` |
| `parent_decision: "05"` + `depends_on: ["03"]` | Include parent in depends_on: `depends_on: ["05", "03"]` |
| Flat file in category root | Always use a topic subdirectory |

