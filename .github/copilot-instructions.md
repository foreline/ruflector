# Project: Ruflector

PHP-библиотека для склонения русских слов (существительных, прилагательных) во множественное и единственное число с поддержкой составных выражений и падежей.

## Стек технологий

- PHP 8.1+ (enums, readonly properties, named arguments, match expressions)
- PHPUnit 10.5 — тесты
- PHPStan level 1 — статический анализ
- Composer — менеджер зависимостей
- Требуется расширение `ext-mbstring` для работы с кириллицей

## Команды

- Тесты: `vendor/bin/phpunit`
- Статический анализ: `composer phpstan`

## Архитектура

- `Ruflector` — главный фасад с методами `pluralize()` и `singularize()`
- `Gender/` — определение грамматического рода (enum `Gender`, детекторы)
- `GrammaticalCase/` — падежи (enum `GrammaticalCase`, конвертер, детектор)
- `SpeechPart/` — части речи (enum `SpeechPart`, детекторы, классы частей речи)
- `Rules/` — правила склонения (`PluralRules`, `SingularRules`, отдельно для существительных и прилагательных)
- `reference/` — JSON5-файлы со справочными данными (паттерны падежей, списки слов-исключений)

## Стиль кода

- `declare(strict_types=1)` в каждом файле
- PSR-4 автозагрузка, пространство имён `Ruflector\`
- Отступы: 4 пробела
- Пробелы внутри скобок в управляющих конструкциях: `if ( $condition )`, `foreach ( $items as $item )`
- PHPDoc-блоки на всех публичных методах с `@param`, `@return`, `@throws`
- PHP 8.1 enums для перечислений (Gender, GrammaticalCase, SpeechPart, PluralizationMode)
- `readonly` для неизменяемых свойств
- Статические методы для детекторов (`GenderDetector::detect()`, `SpeechPartDetector::detect()`)
- Регулярные выражения для морфологических паттернов
- В тестах использовать `static::assertEquals` вместо `$this->assertEquals`

## Домен

- Это лингвистическая библиотека. Все правила основаны на русской морфологии.
- Справочные данные (JSON5) содержат исключения и нерегулярные формы.
- Приоритет: алгоритмические правила → затем словари исключений.
- Слова-исключения (`always_plural_nouns.json5`, `always_singular_nouns.json5`) не должны склоняться.
- При работе с кириллицей всегда использовать `mb_*` функции.

## Известные проблемы

Смотри `ISSUES.md` для списка открытых задач и багов.
