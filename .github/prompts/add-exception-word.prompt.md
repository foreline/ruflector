---
description: 'Добавить слово-исключение в справочные данные'
mode: 'agent'
tools:
  - read_file
  - replace_string_in_file
  - run_in_terminal
  - grep_search
---

# Добавить слово-исключение

1. Определи, к какой категории относится слово:
   - Всегда во множественном числе → `src/reference/nouns/always_plural_nouns.json`
   - Всегда в единственном числе → `src/reference/nouns/always_singular_nouns.json`
   - Особые мужские слова на -а/-я → `src/reference/nouns/special_masculine_words.json`
   - Нерегулярная форма падежа → `src/reference/grammatical_cases/`
2. Добавь слово в соответствующий JSON-файл в алфавитном порядке
3. Добавь тестовый случай в `tests/`
4. Запусти тесты: `vendor/bin/phpunit`
