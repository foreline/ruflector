# Issue: Missing Error Handling for File Operations

**Status:** REAL / CONFIRMED  
**Priority:** LOW-MEDIUM  
**Impact:** Silent failures, debugging difficulty  

## Description

The `isAlwaysSingularNoun()` and `getSpecial()` methods use `file_get_contents()` without proper error handling. When files cannot be read, they silently return `false` instead of providing any error information or logging.

## Current Behavior

```php
// src/Ruflector.php, line 658-674
private function isAlwaysSingularNoun(string $word): bool
{
    $lowerWord = mb_strtolower($word);
    $file = __DIR__ . '/reference/nouns/always_singular_nouns.json5';
    
    if ( !$content = file_get_contents($file) ) {  // Silent failure
        return false;
    }
    
    $alwaysSingularNouns = \json5_decode($content, true, 512);
    
    if ( in_array($lowerWord, $alwaysSingularNouns, true ) ) {
        return true;
    }
    
    return false;
}

// src/Ruflector.php, line 680-697
private function getSpecial(string $word): bool|string
{
    $lowerWord = mb_strtolower($word);
    $file = __DIR__ . '/reference/nouns/special_masculine_plural_forms.json5';

    if ( !$content = file_get_contents($file) ) {  // Silent failure
        return false;
    }

    $specialMasculineWords = \json5_decode($content, true, 512);

    if ( array_key_exists($lowerWord, $specialMasculineWords) ) {
        return $specialMasculineWords[$lowerWord];
    }

    return false;
}
```

## Issues

1. **Silent failures**: If a reference file is missing or unreadable, the method returns `false` (same as when data is not found)
2. **No distinction**: Caller cannot tell if a word genuinely isn't in the list or if the file failed to load
3. **Hard to debug**: No logging or error messages to help diagnose file I/O problems
4. **JSON decode errors**: If `json5_decode()` fails, it returns `false` but errors are not captured

## Current Test Data

All tests pass because:
- Reference files exist and are readable in the test environment
- The hardcoded data matches what would be in the files

## Solution Options

### Option 1: Use ReferenceDataLoader (Recommended)

Replace file operations with the existing `ReferenceDataLoader` class which already handles data loading:

```php
use Ruflector\Reference\ReferenceDataLoader;

private function isAlwaysSingularNoun(string $word): bool
{
    $lowerWord = mb_strtolower($word);
    
    try {
        $alwaysSingularNouns = ReferenceDataLoader::getAlwaysSingularNouns();
        return in_array($lowerWord, $alwaysSingularNouns, true);
    } catch (JsonException) {
        // File not found or invalid JSON
        return false;
    }
}
```

### Option 2: Add Error Logging

```php
private function isAlwaysSingularNoun(string $word): bool
{
    $lowerWord = mb_strtolower($word);
    $file = __DIR__ . '/reference/nouns/always_singular_nouns.json5';
    
    if (!file_exists($file)) {
        // @todo: Log warning about missing file
        return false;
    }
    
    $content = @file_get_contents($file);
    if ($content === false) {
        // @todo: Log error about unreadable file
        return false;
    }
    
    try {
        $alwaysSingularNouns = \json5_decode($content, true, 512);
    } catch (JsonException $e) {
        // @todo: Log error about invalid JSON
        return false;
    }
    
    return in_array($lowerWord, $alwaysSingularNouns, true);
}
```

## Recommendations

1. **Short term**: No action needed - system works as designed with silent fallbacks
2. **Medium term**: Use `ReferenceDataLoader` to centralize data loading (see related issue about ALWAYS_PLURAL)
3. **Long term**: Implement optional logging for debugging production issues

## Notes

- This pattern is acceptable for a deterministic UI library
- Fallback behavior (returning `false`) is safe - words won't be incorrectly classified
- Tests don't reveal this issue because files are always present in test environment
- Similar patterns exist throughout the codebase (`ReferenceDataLoader`, `GrammaticalCaseConverter`)
