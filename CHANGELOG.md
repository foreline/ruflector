# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

## [1.0.0] - 2026-12-24

### Changed
- Composer now enforces the PHP `^8.1` runtime requirement.
- Pluralization reuses cached noun dictionaries.

### Fixed
- Restored noun singularization and agreement with preceding adjectives.
- Corrected noun and adjective detection, capitalization and gender detection for uppercase words.
- Fixed genitive endings in counted expressions and dependent nouns, and preserved indeclinable nouns.
- Corrected prepositional forms in `ALL_WORDS` and head noun selection after a leading preposition.

## [0.2.0] - 2026-12-24

### Added
- `Ruflector::quantify()` selects the noun or phrase form for an integer count, including zero and negative numbers.

### Fixed
- Genitive pluralization applies a single ending and skips nominative overrides, producing `элементов` and `городов`.

## [0.1.0] - 2026-03-26

### Added
- Support for dependent word pluralization in genitive case, enabling correct pluralization of complex noun phrases with adjectives and dependent words
- Documentation for quantification feature proposals and architectural decisions
- JSON5 support for reference data files, allowing comments and better maintainability

### Changed
- Migrated all reference data files from JSON to JSON5 format for improved readability and support for comments
- Added development guidelines and workflows for Russian morphology, code review, testing and documentation
- Upgraded PHPStan static analysis level from 1 to 2 for stricter type checking
