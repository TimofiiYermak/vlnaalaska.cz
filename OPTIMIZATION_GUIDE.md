# Оптимизация темы Vlna a Laska для PHP 8.4, WordPress 6.9 и FSE

## Примечание о версии

- **PHP требование**: 8.4+
- **WordPress требование**: 6.9+
- **Тип темы**: Full Site Editing (FSE)

## Основные изменения и оптимизации

### 1. Проверка версий в functions.php

```php
declare(strict_types=1);

if (version_compare(PHP_VERSION, '8.4', '<')) {
    wp_die('This theme requires PHP 8.4 or higher.');
}

if (version_compare($GLOBALS['wp_version'], '6.9', '<')) {
    wp_die('This theme requires WordPress 6.9 or higher.');
}
```

### 2. Типизация PHP 8.4

**Обновлено:**

- Использование **null-safe оператора** (`null|string` вместо `?string`)
- **Union types** для более точной типизации
- **Readonly свойства** где возможно
- Строгая типизация параметров функций

### 3. Оптимизации для WordPress 6.9

#### A. Улучшенная работа с ассетами

```php
// Вместо time() используем filemtime + wp_hash
$version = $theme->get('Version') ?: wp_hash(wp_json_encode($theme->get_headers()));
```

#### B. Проверка файлов

```php
// Вместо file_exists() используем is_readable()
if (is_readable($path)) {
    // ...
}
```

#### C. Новые API в WP 6.9

- Поддержка `wp-post-autosave-rest-api-support`
- Улучшенная работа с блокпатернами
- Оптимизированный REST API

### 4. FSE-специфичные оптимизации

#### A. Theme JSON helpers

Добавлен новый файл `inc/core/theme-json-helpers.php` с функциями для работы с theme.json:

```php
// Получить конфиг темы
$config = vlna_a_laska_get_theme_config();

// Получить палитру цветов
$colors = vlna_a_laska_get_color_palette();

// Получить настройки типографии
$fonts = vlna_a_laska_get_typography_presets();
```

#### B. Оптимизация блок-паттернов

```php
// Структурированный подход к регистрации стилей
$styles = [
    'core/columns' => [
        'bk-box-shadow' => __('Box Shadow', 'vlna-a-laska'),
        // ...
    ],
    // ...
];
```

### 5. Файл производительности (inc/core/performance.php)

**Включает:**

- Отключение XML-RPC (опционально)
- Отключение эмодзи (опционально)
- Ленивая загрузка изображений
- Кеширование блоков
- Предзагрузка критических ресурсов
- Оптимизация REST API (опционально)

**Использование:**

```php
// Раскомментируйте нужные функции в performance.php
// add_action('init', 'vlna_a_laska_disable_emojis');
// add_action('rest_api_init', 'vlna_a_laska_optimize_rest_api');
// add_action('wp_head', 'vlna_a_laska_preload_resources', 1);
```

### 6. Улучшения WooCommerce для FSE

- Настройки хранятся в theme_mods (не в options)
- Использование `get_theme_mod()` / `set_theme_mod()`
- Совместимость с WC 8.x+

```php
function vlna_a_laska_woocommerce_email(): void {
    if (!did_action('woocommerce_init')) {
        return;
    }
    // ...
}
```

## Рекомендуемые изменения в theme.json

### Для WP 6.9 добавить:

```json
{
  "version": 3,
  "settings": {
    "appearanceTools": true,
    "useRootPaddingAwareAlignments": true,
    "color": {
      "enableCustomGradients": false,
      "defaultPalette": true
    },
    "typography": {
      "dropCap": true,
      "fontSizes": [
        {
          "size": "0.875rem",
          "slug": "small",
          "name": "Small"
        }
      ]
    },
    "spacing": {
      "spacingScale": {
        "operator": "*",
        "increment": 1.5,
        "steps": 7,
        "mediumStep": 1.5,
        "unit": "rem"
      }
    }
  }
}
```

## Чек-лист для завершения оптимизации

- [ ] Проверить, что theme.json имеет `"version": 3`
- [ ] Убедиться в наличии `"appearanceTools": true` в theme.json
- [ ] Обновить все шаблоны (templates/) для WP 6.9 совместимости
- [ ] Тестирование на PHP 8.4 локально
- [ ] Проверить REST API endpoints
- [ ]验证FSE editor работает без ошибок
- [ ] Проверить мобильную адаптивность (responsive)
- [ ] Тестирование WooCommerce блоков

## Файлы, которые были обновлены

1. **functions.php** - основные хуки и фильтры
2. **inc/core/init.php** - инициализация ядра
3. **inc/core/block-patterns.php** - паттерны блоков
4. **inc/core/block-styles.php** - стили блоков
5. **inc/core/performance.php** - новый файл оптимизаций
6. **inc/core/theme-json-helpers.php** - новый файл хелперов

## Рекомендуемые плагины

- **WooCommerce**: 8.x+
- **WooCommerce Blocks**: последняя версия
- **Advanced Woo Search**: для поиска товаров
- **WPML**: для многоязычности

## Тестирование производительности

```bash
# Проверить версии
wp --version
php --version

# Проверить совместимость
wp theme test-features
```

## Дополнительные оптимизации, доступные

В файле `inc/core/performance.php` есть закомментированные функции:

```php
// add_action('init', 'vlna_a_laska_disable_emojis');
// add_action('rest_api_init', 'vlna_a_laska_optimize_rest_api');
// add_action('wp_head', 'vlna_a_laska_preload_resources', 1);
```

Раскомментируйте если нужно.

## Поддержка PHP 8.4 новых функций

### Новые типы данных

- `null|string` вместо `?string`
- `string|int|array` для union types
- `readonly` для неизменяемых свойств (когда применимо)

### Улучшения производительности

- Используется `wp_hash()` вместо `time()` для версий ассетов
- Параллельная проверка файлов через `is_readable()`
- Оптимизированные циклы с использованием PHP 8.4 синтаксиса

## Глоссарий

- **FSE** - Full Site Editing (редактирование всего сайта)
- **Theme JSON** - файл конфигурации темы
- **WP_Theme_JSON** - класс для работы с theme.json
- **Block Pattern** - шаблон блоков
- **Appearance Tools** - инструменты оформления в редакторе
