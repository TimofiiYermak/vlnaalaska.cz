# 🤖 Copilot/AI Agent Instructions for Vlna a Laska Theme

## 🏗️ Архитектура и структура
- **Тема для WordPress 6.9+ с поддержкой FSE и PHP 8.4+**
- Ключевые директории:
  - `inc/core/` — ядро оптимизаций (performance, block-patterns, block-styles, theme-json-helpers, micro-optimizations, woocommerce-blocks-optimization)
  - `assets/` — статика (css, js, fonts, images)
  - `parts/`, `patterns/`, `templates/` — шаблоны и паттерны для FSE
  - `languages/` — переводы
- Главный файл логики: `functions.php` (инициализация, проверки версий, хуки)
- Все новые оптимизации и патчи — в отдельных файлах внутри `inc/core/`

## ⚡ Критические рабочие процессы
- **Активация темы:**
  - `wp theme activate vlna-a-laska`
- **Проверка совместимости:**
  - Запуск `compatibility-check.php` через браузер или wp-cli
  - В коде: `vlna_check_compatibility()`
- **Обновление theme.json:**
  - Сравнивайте с `THEME_JSON_WP69_RECOMMENDATIONS.json` для актуальных настроек
- **Тестирование:**
  - Включайте `WP_DEBUG` в `wp-config.php` для логирования ошибок
  - Используйте Query Monitor (`wp plugin install query-monitor --activate`)
- **Производительность:**
  - Кеширование, ленивая загрузка, оптимизация REST API и WooCommerce — см. функции в `inc/core/`

## 🧩 Проектные паттерны и соглашения
- **Модули оптимизации** — каждая оптимизация в отдельном файле, подключение через массив `$core_files` в `inc/core/init.php`
- **PHP 8.4+** — используйте union types, null-safe оператор, строгую типизацию
- **theme.json** — версия 3, appearanceTools=true, глобальные стили через переменные
- **WooCommerce** — поддержка блоков и кастомизация через отдельный модуль
- **Все изменения и новые файлы** — фиксируются в `FILES_CHANGED_AND_CREATED.md`

## 🛠️ Примеры кода и хуков
- Отключить эмодзи: `add_action('init', 'vlna_a_laska_disable_emojis');`
- Кешировать блоки: `vlna_a_laska_cache_block_output()`
- Оптимизировать REST API: `add_action('rest_api_init', 'vlna_a_laska_optimize_rest_api');`
- Регистрация кастомных блоков WooCommerce: см. `inc/core/woocommerce-blocks-optimization.php`

## 📚 Ключевые файлы для ознакомления
- `README.md` — обзор и быстрый старт
- `QUICK_START.md` — пошаговая инструкция
- `PROJECT_STRUCTURE.md` — структура проекта
- `OPTIMIZATION_GUIDE.md` — подробности оптимизаций
- `FILES_CHANGED_AND_CREATED.md` — список изменений

## ⚠️ Важно
- Не используйте устаревшие хуки WP < 6.9
- Все оптимизации должны быть модульными и отключаемыми
- Проверяйте совместимость с WooCommerce 8.x+
- Для новых настроек theme.json используйте шаблон из `THEME_JSON_WP69_RECOMMENDATIONS.json`

---

_Обновляйте этот файл при изменении архитектуры или ключевых паттернов!_
