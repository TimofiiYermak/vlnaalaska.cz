<?php

/**
 * Initiate core files for Vlna a Laska theme
 *
 * Оптимизированная структура с минимальным количеством файлов
 * для улучшения производительности загрузки темы.
 *
 * @package Vlna a laska
 * @since 1.0.5
 */

declare(strict_types=1);

/**
 * Основные файлы ядра темы
 *
 * Структура упрощена для снижения количества подключений:
 * - core-optimizations.php: объединяет все оптимизации производительности
 * - block-patterns.php: паттерны блоков для FSE
 * - block-styles.php: кастомные стили блоков
 * - woocommerce-blocks-optimization.php: специфичные оптимизации WooCommerce
 */
$core_files = [
    'core-optimizations.php',         // Основные оптимизации (заменяет 3 файла)
    'block-patterns.php',             // Паттерны блоков
    'block-styles.php',               // Стили блоков
    'woocommerce-blocks-optimization.php', // WooCommerce оптимизации
];

foreach ($core_files as $file) {
    $path = __DIR__ . '/' . $file;
    if (is_readable($path)) {
        require_once $path;
    }
}
