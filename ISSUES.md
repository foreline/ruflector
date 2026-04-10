# Issues and Improvements for Ruflector

## Features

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
- [ ] **Graceful degradation**: Better fallback mechanisms when detection fails
- [ ] **Error context**: Provide more detailed error information

### Testing and Quality
- [ ] **Add integration tests**: Test complex phrase transformations
- [ ] **Property-based testing**: Use random word generation for edge case discovery
- [ ] **Mutation testing**: Ensure test quality with mutation testing tools
- [ ] **Code coverage**: Add code coverage reporting and ensure >90% coverage

### Documentation and Developer Experience
- [ ] **API documentation**: Add comprehensive PHPDoc comments
- [ ] **Usage examples**: More extensive examples in README
- [ ] **Contributing guide**: Add guidelines for contributors
- [ ] **Type hints**: Improve type hints throughout the codebase

### Data Management
- [ ] **JSON schema validation**: Validate reference JSON files against schemas
- [ ] **Data source documentation**: Document sources for linguistic rules
- [ ] **Version reference data**: Track versions of linguistic data
- [ ] **External data sources**: Consider integrating with external linguistic databases

### Extensibility
- [ ] **Rule priority system**: Allow overriding default rules
- [ ] **Custom word lists**: Allow users to provide custom word lists
