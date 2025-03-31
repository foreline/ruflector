PHP библиотека для склонения существительных и прилагательных во множественные и единственные числа.

## Использование
```php
$ruflector = new Ruflector();

// Basic pluralization
echo $ruflector->pluralize('страница'); // страницы
echo $ruflector->pluralize('Контактное лицо'); // Контактные лица

// Compound phrases
echo $ruflector->pluralize('корень дерева'); // корни дерева

// Basic singularization
echo $ruflector->singularize('Страницы'); // страница
echo $ruflector->singularize('листы бумаги'); // Лист бумаги
echo $ruflector->singularize('листья растений'); // лист растения

// Exception handling
echo $ruflector->pluralize('мука'); // мука (remains singular)
echo $ruflector->singularize('обои'); // обои (remains plural)
```

## Установка
```bash
composer require foreline/ruflector
```
