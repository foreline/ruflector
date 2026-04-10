# Issue: Hardcoded ALWAYS_PLURAL Constant

**Status:** REAL / CONFIRMED  
**Priority:** MEDIUM  
**Impact:** Maintenance, data management  

## Description

The `ALWAYS_PLURAL` constant in `src/Ruflector.php` is hardcoded with only 3 words instead of loading from the existing `src/reference/nouns/always_plural_nouns.json5` file.

## Current Behavior

```php
// src/Ruflector.php, line 25-28
private const ALWAYS_PLURAL = [
    'обои', 'бусы', 'весы',
    // @todo Add more always-plural words here
];
```

The JSON5 reference file exists at `src/reference/nouns/always_plural_nouns.json5` and contains:
```json5
[
  "обои",
  "бусы",
  "весы"
]
```

## Root Cause

The constant was defined during early development with a `@fixme` comment (line 25) and the reference file was created later, but the constant was never updated to use it.

## Impact

- Maintenance burden: developers forget to update both places
- Limited scope: hardcoding restricts the list to 3 words  
- Could be expanded in the future by updating JSON5 file directly

## Solution

Load from the JSON5 file instead. This could be done:

1. **Lazy-load on first use** (Recommended)
   ```php
   private ?array $alwaysPluralNouns = null;
   
   private function getAlwaysPluralNouns(): array
   {
       if ($this->alwaysPluralNouns === null) {
           $this->alwaysPluralNouns = ReferenceDataLoader::getAlwaysPluralNouns();
       }
       return $this->alwaysPluralNouns;
   }
   ```

2. **Load in constructor**
   ```php
   private array $alwaysPluralNouns;
   
   public function __construct()
   {
       $this->alwaysPluralNouns = ReferenceDataLoader::getAlwaysPluralNouns();
   }
   ```

## Test Cases

```php
// Add test for always-plural words
$ruflector = new Ruflector();
assert('обои' === $ruflector->singularize('обои'));
assert('бусы' === $ruflector->singularize('бусы'));
assert('весы' === $ruflector->singularize('весы'));
```

## Notes

- All 3 words in the constant match the JSON5 file
- This is a low-risk change since behavior won't change
- Preparation for future expansion of the always-plural list
- Related: `ReferenceDataLoader` class exists and can be extended
