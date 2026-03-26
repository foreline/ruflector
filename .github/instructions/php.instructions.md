---
applyTo: '**/*.php'
---

# PHP — правила для Ruflector

- Всегда начинай файл с `declare(strict_types=1);`
- Используй PHP 8.1+ возможности: enums, readonly properties, named arguments, match expressions, union types
- Пробелы внутри скобок управляющих конструкций: `if ( $x )`, `foreach ( $arr as $item )`, `match ( $val )`
- PHPDoc-блок на каждом публичном методе. Указывай `@param`, `@return`, `@throws`
- Для работы со строками кириллицы используй `mb_strtolower()`, `mb_substr()`, `mb_strlen()` и т.д.
- Регулярные выражения для кириллицы: используй Unicode-совместимые паттерны
- Именование: PascalCase для классов, camelCase для методов и переменных, UPPER_SNAKE_CASE для констант
- Не используй `@suppress` и не отключай PHPStan-правила без веской причины
- Обработка ошибок: бросай типизированные исключения (`NotImplementedException`, `ValueError`, `JsonException`)
