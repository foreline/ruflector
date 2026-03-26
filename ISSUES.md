# Issues and Improvements for Ruflector

## Bugs

- [x] **Incorrect pluralization for neuter nouns ending in "мя"**
  - Words like "время" are incorrectly pluralized to "времи" instead of "времена"
  - Location: `src/Rules/NounPluralRules.php` and `src/Ruflector.php`
  - Fix needed: Add special handling for neuter nouns ending in "мя" which should become "мена"

- [x] **Некорректное склонение предлогов**. В составных выражениях предлоги не должны склоняться.
  - Например, "запрос на изменение" должен становиться "запросы на изменение", а не "запросы ны изменение".
  - Например, "Ошибка в системе" должна становиться "Ошибки в системе", а не "Ошибки вы системы".
  - Например, "Птица с крыльями" должна становиться "Птицы с крыльями", а не "Птицы сы крыльями".
  - Fix implemented: Added comprehensive preposition detection through new `Preposition` class and `InvariableWordDetector`, enhanced `SpeechPartDetector` to identify prepositions, and modified pluralization logic to skip invariable words in both `MAIN_WORD_ONLY` and `ALL_WORDS` modes

- [x] **Incorrect handling of some nouns**
  - Some nouns are incorrectly pluralized
  - For example, "протоколы доступа" should become "протоколы доступов" in plural, and not "протоколы доступы"
  - For example, "яблоко на снегу" should become "яблоки на снегу" in plural, and not "яблока на снегу"
  - Fix implemented: Added comprehensive grammatical case detection and preservation system with JSON-based reference data

- [ ] **Replace word lists with algorithmic grammatical rules** (Priority: High)
  - Current implementation uses extensive word lists in JSON5 files (e.g., `prepositional_patterns.json5`, `genitive_patterns.json5`) which is not scalable
  - Problem: JSON files contain words that follow standard Russian grammatical patterns and should be handled algorithmically
  - Examples of words that should be handled by rules, not lists:
    - Prepositional case: `дом → доме`, `сад → саду`, `лес → лесу` (follow masculine noun patterns)
    - Genitive case: Most masculine/neuter nouns ending in consonant → add 'а'/'я'
  - Implementation needed:
    - Create algorithmic case detection based on gender + ending patterns
    - Use phonetic rules (hard/soft consonant patterns)
    - Implement rule hierarchy: algorithmic detection first, then exception dictionaries
    - Reduce JSON files to contain only true exceptions (irregular words, foreign loanwords, historical exceptions)
  - Benefits: Better scalability, linguistic accuracy, reduced maintenance, smaller memory footprint
  - Location: `src/GrammaticalCase/GrammaticalCaseDetector.php`, `src/reference/grammatical_cases/*.json5`

- [ ] **Inconsistent file loading in ALWAYS_PLURAL constant**
  - The `ALWAYS_PLURAL` constant is hardcoded in `Ruflector.php` with a `@fixme` comment to load from JSON5 file
  - Location: `src/Ruflector.php:25`
  - Fix needed: Load data from `src/reference/nouns/always_plural_nouns.json5` file

- [ ] **Missing error handling for file operations**
  - `isAlwaysSingularNoun()` and `getSpecial()` methods don't handle file read errors properly
  - Location: `src/Ruflector.php:306, 324`
  - Fix needed: Add proper error handling and logging for file operations

- [ ] **Unused grammaticalCase parameter**
  - The `grammaticalCase` parameter in `pluralize()` and `pluralizeWord()` is passed but not used consistently
  - Location: `src/Ruflector.php:40, 66`
  - Fix needed: Either implement proper case handling or remove unused parameters

- [ ] **Inconsistent case preservation**
  - Case preservation is only applied in singularization but not pluralization
  - Location: `src/Ruflector.php:272`
  - Fix needed: Apply case preservation consistently in both directions

## Features

- [x] **Plural forms in compound expressions** (Priority: high)
  - Implement a pluralization mode for compound expressions, consisting of nouns. The mode should allow to pluralize all words in phrase (which is the default mode) or only the main noun word. When forming plural forms in compound expressions, only the main word (the defining word) is declined if it is a noun. This occurs because the main word carries the primary semantic meaning in the construction, while dependent words agree with it in number.
  - Examples: 
    - "протокол доступа" -> "протоколы доступа" (Main word: протокол (noun), Dependent word: доступа (remains unchanged, genitive case))
    - "источник обращения" -> "источники обращения" (Main word: источник (noun), Dependent word: обращения (remains unchanged, genitive case))
    - "степень влияния" -> "степени влияния" 
    - "запрос на изменение" -> "запросы на изменение" (Main word: запрос (noun), Dependent words: на (preposition) and изменение (remains unchanged))
    - "статус обращения" -> "статусы обращения"
  - It's important to note that in all these cases, the main words ("протокол", "источник", "степень", "запрос", "статус") are masculine nouns that follow the second declension pattern. The dependent words remain unchanged because they are either in the genitive case (all cases with "-а") or connected by the preposition "на".
  - Needs a separate test case

- [ ] **Support for additional grammatical cases** (Priority: High)
  - Currently only nominative case is supported
  - Implementation: Extend rules classes to support genitive, dative, accusative, instrumental, and prepositional cases

- [ ] **Configuration options** (Priority: Medium)
  - Allow users to configure behavior (strict/lenient mode, custom rules)
  - Implementation: Add configuration class and factory pattern

- [ ] **Stress marking support** (Priority: Low)
  - Handle words with stress marks (ударения)
  - Implementation: Add stress-aware transformation rules

## Improvements

### Code Organization and Architecture
- [ ] **Separation of concerns**: Extract file operations into a separate service class
- [ ] **Strategy pattern**: Implement strategy pattern for different transformation approaches
- [ ] **Factory pattern**: Use factory for creating rule instances
- [ ] **Interface segregation**: Define interfaces for detectors and rule providers

### Performance Optimizations
- [ ] **Lazy loading**: Load JSON reference files only when needed
- [ ] **Rule compilation**: Pre-compile regex patterns for better performance
- [ ] **Memory optimization**: Use generators for large data sets
- [ ] **Benchmark tests**: Add performance testing to prevent regressions

### Error Handling and Logging
- [ ] **Custom exceptions**: Create specific exception classes for different error types
- [ ] **Logging integration**: Add PSR-3 compatible logging
- [ ] **Graceful degradation**: Better fallback mechanisms when detection fails
- [ ] **Error context**: Provide more detailed error information

### Testing and Quality
- [ ] **Increase PHPStan level**: Current level 1 is too low, should be at least level 6
- [ ] **Add integration tests**: Test complex phrase transformations
- [ ] **Property-based testing**: Use random word generation for edge case discovery
- [ ] **Mutation testing**: Ensure test quality with mutation testing tools
- [ ] **Code coverage**: Add code coverage reporting and ensure >90% coverage

### Documentation and Developer Experience
- [ ] **API documentation**: Add comprehensive PHPDoc comments
- [ ] **Usage examples**: More extensive examples in README
- [ ] **Changelog**: Maintain proper changelog following semantic versioning
- [ ] **Contributing guide**: Add guidelines for contributors
- [ ] **Type hints**: Improve type hints throughout the codebase

### Data Management
- [ ] **JSON schema validation**: Validate reference JSON files against schemas
- [ ] **Data source documentation**: Document sources for linguistic rules
- [ ] **Version reference data**: Track versions of linguistic data
- [ ] **External data sources**: Consider integrating with external linguistic databases

### Extensibility
- [ ] **Plugin system**: Allow custom rule plugins
- [ ] **Rule priority system**: Allow overriding default rules
- [ ] **Custom word lists**: Allow users to provide custom word lists
- [ ] **Transformation callbacks**: Allow custom transformation functions

### Internationalization Foundation
- [ ] **Abstract language interfaces**: Prepare architecture for other Slavic languages
- [ ] **Unicode normalization**: Ensure consistent Unicode handling
- [ ] **Encoding handling**: Robust encoding detection and conversion

### Development Tools
- [ ] **CLI tool**: Add command-line interface for testing transformations
- [ ] **Debug mode**: Add verbose mode showing transformation steps
- [ ] **Rule visualization**: Tool to visualize which rules are applied
- [ ] **Performance profiler**: Built-in profiling for optimization

### Security and Reliability
- [ ] **Input validation**: Strict validation of input parameters
- [ ] **Resource limits**: Prevent memory exhaustion on large inputs
- [ ] **Thread safety**: Ensure thread-safe operations if needed
- [ ] **Dependency management**: Regular security updates for dependencies
