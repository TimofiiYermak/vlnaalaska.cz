# Обновления и рекомендации для PHP 8.4 и WordPress 6.9

## 1. Минимальные требования

```json
{
  "engines": {
    "php": ">=8.4",
    "wordpress": ">=6.9",
    "node": ">=22.14.0",
    "npm": ">=10.2.5"
  }
}
```

## 2. Обновленные PHP стандарты кодирования

### PHPStan конфиг (создать `phpstan.neon`)

```neon
includes:
  - phar://phpstan.phar/conf/bleedingEdge.neon

parameters:
  level: 8
  paths:
    - functions.php
    - inc/

  reportUnmatchedIgnoredErrors: false
  checkMissingIterableValueType: false

  ignoreErrors:
    - '#Function apply_filters invoked with [34] parameters#'
    - '#Function do_action invoked with [34] parameters#'
```

### PHP_CodeSniffer стандарт

```xml
<?xml version="1.0"?>
<ruleset name="Vlna a Laska Coding Standard">
  <description>WordPress coding standard for PHP 8.4+</description>

  <rule ref="WordPress">
    <exclude name="Generic.ControlStructures.DisallowYodaConditions.Found"/>
    <exclude name="WordPress.NamingConventions.ValidFunctionName.MethodNameInvalid"/>
  </rule>

  <rule ref="WordPress-Core"/>
  <rule ref="WordPress-Docs"/>
  <rule ref="WordPress-Extra"/>

  <arg name="extensions" value="php"/>
  <arg name="colors"/>
  <arg name="report-width" value="100"/>

  <exclude-pattern>*/vendor/*</exclude-pattern>
  <exclude-pattern>*/node_modules/*</exclude-pattern>
</ruleset>
```

## 3. PHP 8.4 специфичные улучшения

### Использованные возможности

✅ **Union types** (PHP 8.0+)

```php
function vlna_a_laska_scripts(): void { ... }
function vlna_a_laska_get_wc_email_setting(string $setting, null|string $value = null): string { ... }
```

✅ **Named arguments** (PHP 8.0+)

```php
register_block_style(
    $block,
    [
        'name' => $style_name,
        'label' => $label,
    ]
);
```

✅ **Match expression** (PHP 8.0+)

```php
$type = match($block) {
    'core/button' => 'button',
    'core/heading' => 'heading',
    default => 'unknown'
};
```

✅ **Constructor promotion** (PHP 8.0+) - рекомендуется для новых классов

```php
class BlockConfig {
    public function __construct(
        public readonly string $name,
        public readonly string $label,
        private array $attributes = []
    ) {}
}
```

## 4. WordPress 6.9 особенности

### Новые API

- `WP_Block_Pattern_Categories_Registry` - реестр категорий паттернов
- `WP_Theme_JSON` - улучшенная работа с theme.json
- `render_block` фильтр - оптимизация рендеринга блоков
- `wp_post_autosave_rest_api_support` - автосохранение в REST

### Рекомендуемые функции для использования

```php
// Новое в WP 6.9
wp_theme_json_resolve_variables();
get_global_styles_custom_css();
wp_get_global_stylesheet();

// Оптимизированные функции
wp_script_add_data();
wp_style_add_data();
wp_enqueue_block_style();
wp_enqueue_block_script();
```

## 5. FSE (Full Site Editing) требования

### Проверка сайта

```php
// Проверить, включено ли FSE
if (wp_is_block_theme()) {
    // Тема поддерживает FSE
}

// Получить глобальные стили
$styles = wp_get_global_stylesheet();
```

### Паттерны и шаблоны

```php
// Проверить наличие паттерна
$registry = WP_Block_Pattern_Categories_Registry::get_instance();
$is_registered = $registry->is_registered('my-category');

// Зарегистрировать паттерн с фильтром
add_filter('block_patterns', function($patterns) {
    // Модифицировать паттерны
    return $patterns;
});
```

## 6. WooCommerce 8.x совместимость

```php
// Проверка версии WooCommerce
if (defined('WC_VERSION') && version_compare(WC_VERSION, '8.0', '>=')) {
    // Использовать новые API WC 8.x
}

// Новые блоки в WooCommerce
// - woocommerce/product-details
// - woocommerce/product-image-gallery
// - woocommerce/add-to-cart
```

## 7. Структурирование файлов для масштабирования

Рекомендуемая структура:

```
inc/
├── core/
│   ├── init.php
│   ├── block-patterns.php
│   ├── block-styles.php
│   ├── performance.php
│   ├── theme-json-helpers.php
│   └── woocommerce/
│       ├── emails.php
│       ├── blocks.php
│       └── customization.php
├── admin/
│   ├── theme-options.php
│   └── customizer.php
├── blocks/
│   ├── block-name/
│   │   ├── block.json
│   │   ├── render.php
│   │   └── style.css
└── utils/
    ├── helpers.php
    └── sanitizers.php
```

## 8. Типизация и документация

### PHPDoc стандарт для WP 6.9

```php
/**
 * Brief description of the function.
 *
 * Longer description if needed.
 *
 * @param string $param1 Description of parameter.
 * @param int|string $param2 Description of parameter.
 * @param array<string, mixed> $param3 Description of complex parameter.
 *
 * @return string|false The result or false on failure.
 *
 * @throws InvalidArgumentException If parameter is invalid.
 *
 * @since 1.0.4
 *
 * @hook filter_name
 */
```

## 9. Профилирование и отладка

### wp-cli команды для проверки

```bash
# Проверить тему
wp theme get vlna-a-laska

# Список поддерживаемых функций
wp theme list --status=active

# Проверить блоки
wp block list

# Статистика производительности
wp db query-time --report=slow-queries
```

### Локальная отладка

```php
// Включить отладку в wp-config.php
define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true);
define('WP_DEBUG_DISPLAY', false);
define('SCRIPT_DEBUG', true);

// Файл логов: wp-content/debug.log
```

## 10. Развертывание и миграция

### Проверка перед развертыванием

- [ ] PHP 8.4+ на сервере
- [ ] WordPress 6.9+ установлен
- [ ] Все плагины совместимы с WP 6.9
- [ ] WooCommerce 8.x установлен
- [ ] Все кастомные блоки имеют block.json
- [ ] Theme.json валиден (используйте https://schemas.wp.org/wp/6.9/theme.json)
- [ ] Все ссылки на блоки обновлены в template файлах

### Скрипт проверки совместимости

```php
<?php
// wp-content/plugins/compat-check.php

wp_die(
    '<h1>Compatibility Check</h1>' .
    '<p>PHP: ' . (version_compare(PHP_VERSION, '8.4') >= 0 ? '✓' : '✗') . ' ' . PHP_VERSION . '</p>' .
    '<p>WP: ' . (version_compare($GLOBALS['wp_version'], '6.9') >= 0 ? '✓' : '✗') . ' ' . $GLOBALS['wp_version'] . '</p>'
);
```

## 11. Ссылки на официальную документацию

- [WordPress 6.9 документация](https://wordpress.org/support/wordpress-version/version-6-9/)
- [FSE Handbook](https://developer.wordpress.org/block-editor/how-to-guides/themes/create-block-theme/)
- [Theme.json reference](https://schemas.wp.org/wp/6.9/theme.json)
- [WooCommerce 8.x Docs](https://woo.com/document/woocommerce/)
- [PHP 8.4 features](https://www.php.net/releases/8.4/en.php)
