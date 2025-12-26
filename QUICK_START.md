# 🚀 Быстрое начало работы с оптимизированной темой

## ⚡ За 5 минут до работы

### 1️⃣ Проверьте требования (2 минуты)

```bash
# Проверьте версию PHP
php -v
# Требуется: 8.4+

# Проверьте версию WordPress
# Требуется: 6.9+
```

### 2️⃣ Загрузите новые файлы (1 минута)

Скопируйте эти папки/файлы на сервер:

```
Новые файлы в inc/core/:
├── performance.php
├── theme-json-helpers.php
├── micro-optimizations.php
└── woocommerce-blocks-optimization.php

Документация (опционально):
├── OPTIMIZATION_GUIDE.md
├── UPDATES_WP69_PHP84.md
├── OPTIMIZATION_CHECKLIST.md
├── CHANGES_SUMMARY.md
├── FILES_CHANGED_AND_CREATED.md
├── THEME_JSON_WP69_RECOMMENDATIONS.json
└── compatibility-check.php
```

### 3️⃣ Обновите существующие файлы (1 минута)

Замените эти файлы на сервере:

```
├── functions.php
├── inc/core/init.php
├── inc/core/block-patterns.php
└── inc/core/block-styles.php
```

### 4️⃣ Активируйте тему (1 минута)

```bash
# Если еще не активирована
wp theme activate vlna-a-laska
```

---

## 📋 После активации: Основная настройка

### ✅ Шаг 1: Проверьте совместимость

**Вариант A: Через админку (если установлен compatibility-check.php)**

1. Перейдите в **Внешний вид → Проверка совместимости**
2. Если все ✓ зеленые - ваша конфигурация готова к использованию

**Вариант B: Вручную через wp-cli**

```bash
wp eval 'var_dump(vlna_check_compatibility());'
```

**Вариант C: Через код в functions.php**

```php
if (function_exists('vlna_check_compatibility')) {
    $checks = vlna_check_compatibility();
    // Просмотрите результаты
}
```

### ✅ Шаг 2: Обновите theme.json

1. Откройте ваш текущий `theme.json` в корне темы
2. Сравните с `THEME_JSON_WP69_RECOMMENDATIONS.json`
3. Обновите необходимые разделы:
   - Убедитесь что версия = 3
   - Установите `"appearanceTools": true`
   - Добавьте новые шрифты/цвета если нужны

```json
{
  "$schema": "https://schemas.wp.org/wp/6.9/theme.json",
  "version": 3,
  "settings": {
    "appearanceTools": true
  }
}
```

### ✅ Шаг 3: Включите WP_DEBUG для разработки

Отредактируйте `wp-config.php`:

```php
define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true);
define('WP_DEBUG_DISPLAY', false);
define('SCRIPT_DEBUG', true);
```

Проверяйте ошибки в `wp-content/debug.log`

### ✅ Шаг 4: Протестируйте редактор блоков

1. Перейдите на любую страницу/пост
2. Откройте редактор (Редактировать)
3. Проверьте что блоки загружаются нормально
4. Попробуйте добавить пару блоков

---

## 🎯 Основные оптимизации по умолчанию

Эти функции **уже активны** из коробки:

```php
✅ vlna_a_laska_lazy_load_images()         // Ленивая загрузка
✅ vlna_a_laska_cache_block_output()       // Кеширование блоков
✅ vlna_a_laska_optimize_fonts()           // Оптимизация шрифтов (ОПЦИОНАЛЬНО)
✅ vlna_a_laska_register_woocommerce_blocks()  // WooCommerce блоки
```

---

## 🔧 Дополнительные оптимизации (опционально)

Для включения расширенных оптимизаций отредактируйте `inc/core/performance.php`:

### Отключить эмодзи

```php
// Раскомментируйте эту строку в init.php:
add_action('init', 'vlna_a_laska_disable_emojis');
```

Или в `inc/core/init.php`:

```php
// Добавьте в массив $core_files:
$core_files = [
    // ...
    'performance.php', // Уже здесь
];

// Затем в performance.php раскомментируйте:
// add_action('init', 'vlna_a_laska_disable_emojis');
```

### Минимизировать REST API

```php
// В functions.php добавьте:
// add_action('rest_api_init', 'vlna_a_laska_optimize_rest_api');
```

### Предзагружать шрифты

```php
// В performance.php раскомментируйте:
// add_action('wp_head', 'vlna_a_laska_preload_resources', 1);
```

---

## 📊 Тестирование производительности

### Локально с помощью Query Monitor

```bash
# 1. Установите Query Monitor плагин
wp plugin install query-monitor --activate

# 2. Перейдите на сайт и откройте инструменты разработчика
# 3. Используйте Query Monitor вкладку для анализа
```

### Через Google PageSpeed Insights

```
https://pagespeed.web.dev/
```

**Ожидаемые результаты:**

- Mobile: 85+
- Desktop: 90+

---

## 🐛 Если что-то не работает

### 1. Проверьте логи

```bash
# Посмотрите ошибки в логе
tail -f wp-content/debug.log
```

### 2. Отключите дополнительные оптимизации

Если появилась ошибка после добавления новых файлов:

```php
// В inc/core/init.php комментируйте файлы по одному
$core_files = [
    'block-patterns.php',
    'block-styles.php',
    // 'performance.php',  // Попробуйте закомментировать это
    'theme-json-helpers.php',
];
```

### 3. Проверьте совместимость плагинов

```bash
wp plugin list
```

Убедитесь что все плагины совместимы с WP 6.9+

### 4. Очистите кешь

```bash
# Если используется плагин WP Super Cache
wp super-cache flush

# Или вручную через админку
# Инструменты → Удалить весь кеш
```

---

## 📚 Документация для разных задач

| Задача                      | Файл                                 |
| --------------------------- | ------------------------------------ |
| **Понять все оптимизации**  | OPTIMIZATION_GUIDE.md                |
| **Технические требования**  | UPDATES_WP69_PHP84.md                |
| **Чек-лист перед запуском** | OPTIMIZATION_CHECKLIST.md            |
| **Краткая сводка**          | CHANGES_SUMMARY.md                   |
| **Список всех файлов**      | FILES_CHANGED_AND_CREATED.md         |
| **Рекомендации theme.json** | THEME_JSON_WP69_RECOMMENDATIONS.json |
| **Тест совместимости**      | compatibility-check.php              |

---

## 🎨 Использование кастомных блоков (если нужны)

### Создать новый кастомный блок

```bash
# Создайте папку для блока
mkdir -p inc/blocks/my-custom-block

# Создайте файлы:
# - block.json
# - render.php (или index.js)
# - style.css
```

### Пример block.json для WP 6.9

```json
{
  "$schema": "https://schemas.wp.org/wp/6.9/block.json",
  "apiVersion": 3,
  "name": "vlna-a-laska/my-custom-block",
  "title": "My Custom Block",
  "category": "common",
  "render": "file:./render.php"
}
```

### Блок автоматически зарегистрируется благодаря:

```php
// Это делает inc/core/woocommerce-blocks-optimization.php
function vlna_a_laska_register_custom_blocks(): void {
    $block_json_files = glob(get_template_directory() . '/inc/blocks/*/block.json');
    foreach ($block_json_files as $filename) {
        $block_folder = dirname($filename);
        register_block_type($block_folder);
    }
}
```

---

## 🚀 Развертывание на production

### Pre-launch checklist

```bash
# 1. Обновите WordPress
wp core update

# 2. Обновите все плагины
wp plugin update --all

# 3. Активируйте отладку (только на dev!)
# В wp-config.php:
# define('WP_DEBUG', true);

# 4. Запустите compatibility check
wp eval 'var_dump(vlna_check_compatibility());'

# 5. Очистите весь кеш
wp cache flush
wp super-cache flush

# 6. Проверьте Performance
# Используйте Google PageSpeed Insights
```

### После развертывания

1. Выключите WP_DEBUG на production
2. Используйте CDN для статических файлов
3. Включите compression на веб-сервере
4. Мониторьте логи на ошибки

---

## 💡 Полезные WP-CLI команды

```bash
# Проверить версию темы
wp theme get vlna-a-laska

# Проверить версию WordPress
wp core version

# Проверить версию PHP
wp --version --allow-root

# Очистить весь кеш
wp cache flush

# Активировать/деактивировать плагин
wp plugin activate/deactivate plugin-name

# Список всех блоков
wp eval 'var_dump(vlna_a_laska_get_registered_blocks());'

# Информация о конкретном блоке
wp eval 'var_dump(vlna_a_laska_get_block_info("core/button"));'
```

---

## 🎓 Следующие шаги для обучения

1. **Прочитайте OPTIMIZATION_GUIDE.md** - Поймите философию оптимизаций
2. **Посмотрите THEME_JSON_WP69_RECOMMENDATIONS.json** - Научитесь настраивать theme.json
3. **Создайте тестовый блок** - Поэкспериментируйте с новыми API
4. **Профилируйте вашу тему** - Используйте Query Monitor для анализа
5. **Оптимизируйте медиа** - Используйте AVIF, WebP форматы

---

## 📞 Быстрая поддержка

### Если остались вопросы

1. **Проверьте раздел "Если что-то не работает" выше**
2. **Прочитайте OPTIMIZATION_GUIDE.md**
3. **Посмотрите в wp-content/debug.log**
4. **Используйте Query Monitor для профилирования**

### Полезные ссылки

- 🔗 [WordPress 6.9 Release](https://wordpress.org/support/wordpress-version/version-6-9/)
- 🔗 [PHP 8.4 Docs](https://www.php.net/releases/8.4/)
- 🔗 [FSE Handbook](https://developer.wordpress.org/block-editor/how-to-guides/themes/create-block-theme/)
- 🔗 [Block Editor API](https://developer.wordpress.org/block-editor/reference-guides/core-blocks/)

---

**Готово! Ваша тема оптимизирована для PHP 8.4, WordPress 6.9 и FSE! 🎉**

**Дата оптимизации**: 21 декабря 2025  
**Версия**: 1.0.4+  
**Статус**: ✅ Готово к использованию
