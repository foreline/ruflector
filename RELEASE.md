## v1.0.5 (2026-12-25)

- Corrected head noun selection and agreement when adjectives follow a preposition.
- Pluralized modifiers and nouns together in ALL_WORDS while preserving whitespace and capitalization.

## v1.0.4 (2026-12-25)

- Made quantify() return malformed UTF-8 unchanged without emitting a warning or throwing a TypeError.

## v1.0.3 (2026-12-25)

- Fixed singular agreement for nouns ending in -ии and for indeclinable nouns such as такси and кенгуру.
- Corrected nominative and genitive plurals for neuter nouns ending in -це.

## v1.0.2 (2026-12-25)

- Corrected first-declension masculine nouns, irregular plurals and counted forms.
- Fixed dependent adjective and noun agreement in ALL_WORDS while retaining existing plural forms.

## v1.0.1 (2026-12-24)

- Updated nine locked Composer packages, including colinodell/json5 3.1.1, PHPUnit 10.5.67 and PHPStan 2.4.1.

## v1.0.0 (2026-12-24)

- Fixed singularization, adjective agreement, noun capitalization and case handling in phrases and counted expressions.
- Composer now requires PHP 8.1 or later in the PHP 8 series and the mbstring extension.

## v0.2.0 (2026-12-24)

- Added `Ruflector::quantify()` for Russian nouns and phrases with integer counts.
- Fixed repeated endings and incorrect nominative overrides in genitive plurals.

## v0.1.1 (2026-12-24)

- Moved project guidance to `AGENTS.md` and documentation templates to the portable `dev-docs` skill.
