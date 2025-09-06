PHP библиотека для склонения существительных и прилагательных во множественные и единственные числа.

## Использование
```php
use Ruflector\Ruflector;
use Ruflector\PluralizationMode;

$ruflector = new Ruflector();

// Basic pluralization
echo $ruflector->pluralize('страница'); // страницы
echo $ruflector->pluralize('Контактное лицо'); // Контактные лица

// Compound expressions - Main word only (default mode)
echo $ruflector->pluralize('протокол доступа'); // протоколы доступа
echo $ruflector->pluralize('источник обращения'); // источники обращения
echo $ruflector->pluralize('запрос на изменение'); // запросы на изменение
echo $ruflector->pluralize('статус обращения'); // статусы обращения

// Compound expressions - All words mode
echo $ruflector->pluralize('протокол доступа', mode: PluralizationMode::ALL_WORDS); // протоколы доступов
echo $ruflector->pluralize('красивый дом', mode: PluralizationMode::ALL_WORDS); // красивые дома

// Basic singularization
echo $ruflector->singularize('Страницы'); // страница
echo $ruflector->singularize('листы бумаги'); // Лист бумаги
echo $ruflector->singularize('листья растений'); // лист растения

// Exception handling
echo $ruflector->pluralize('мука'); // мука (remains singular)
echo $ruflector->singularize('обои'); // обои (remains plural)
```

## Режимы склонения для составных выражений

Поддерживается два режима склонения составных выражений:

### 1. Склонение только главного слова
```php
PluralizationMode::MAIN_WORD_ONLY
```
При образовании множественного числа в составных выражениях склоняется только главное слово (определяемое), если оно является существительным. 
Это происходит потому, что главное слово несет основную смысловую нагрузку в конструкции, а зависимые слова согласуются с ним по числу.

**Примеры:**
- `протокол доступа` → `протоколы доступа` (главное слово: протокол, зависимое: доступа)
- `источник обращения` → `источники обращения` (главное: источник, зависимое: обращения) 
- `степень влияния` → `степени влияния` (главное: степень, зависимое: влияния)

### 2. Склонение всех слов выражения (по-умолчанию)
```php
PluralizationMode::ALL_WORDS
```
Все слова в составном выражении склоняются.

**Примеры:**
- `протокол доступа` → `протоколы доступы`
- `красивый дом` → `красивые дома`
- `новый проект` → `новые проекты`

## Установка
```bash
composer require foreline/ruflector
```
