# Issue: Case Preservation in Noun Pluralization

**Status:** REAL / CONFIRMED  
**Priority:** LOW  
**Impact:** UI formatting (affects case preservation for uppercase nouns)

## Description

When pluralizing nouns, case is not consistently preserved. While adjective pluralization uses the `preserveCase()` method, noun pluralization applies regex rules directly without case preservation.

## Current Behavior

```php
// Adjectives work correctly
'Красивый' -> 'Красивые' ✓ (case preserved)

// Nouns with partial uppercase fail
'ДОМ' -> 'ДОМ' ✗ (case not preserved, should be 'ДОМы')
'Дом' -> 'Домы' ✓ (title case works)
'дом' -> 'дома' ✓ (lowercase works)
```

## Root Cause

In `src/Ruflector.php`, the `applyPluralRules()` method for nouns (lines 445-448):

```php
foreach ( $rules as $search => $replace ) {
    $word = preg_replace("/$search$/", $replace, $word);
}
return $word;
```

This directly modifies the word without calling `preserveCase()`, unlike the `pluralizeAdjective()` method which does:

```php
return $this->preserveCase($adjective, $result);
```

## Solution

Wrap the regex replacement result with `preserveCase()` in the noun pluralization path:

```php
foreach ( $rules as $search => $replace ) {
    $newWord = preg_replace("/$search$/", $replace, $word);
    if ($newWord !== $word) {
        return $this->preserveCase($word, $newWord);
    }
}
return $word;
```

## Test Cases

```php
$ruflector = new Ruflector();

// These should all preserve case
assert('Дом' === $ruflector->pluralize('Дом') || 'Домы' === $ruflector->pluralize('Дом'));
assert('ДОМА' === $ruflector->pluralize('ДОМ'));
assert('Яблоки' === $ruflector->pluralize('Яблоко'));
```

## Notes

- This is a low priority issue since most UI code uses title case or lowercase
- All tests currently pass, so this is an edge case
- This library is designed for deterministic UI text generation, not perfect grammar processing
