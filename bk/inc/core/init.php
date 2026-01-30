<?php

/**
 * Initiate core files for Vlna a Laska theme
 *
 * Оптимизированная структура с минимальным количеством файлов
 * для улучшения производительности загрузки темы.
 *
 * @package Vlna a laska
 * @since 1.0.5
 * @changed 1.0.6 Moved block pattern category registration into this file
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
    'block-styles.php',               // Стили блоков
    'woocommerce-blocks-optimization.php', // WooCommerce оптимизации
];

foreach ($core_files as $file) {
    $path = __DIR__ . '/' . $file;
    // Use theme helper when available; fall back to direct include.
    if (function_exists('vlna_require_if_readable')) {
        vlna_require_if_readable($path);
        continue;
    }

    if (is_readable($path)) {
        require_once $path;
    }
}

/**
 * Регистрация категорий блок-паттернов.
 * Перенесено сюда из inc/core/block-patterns.php чтобы централизовать init.
 *
 * @return void
 */
/**
 * Register pattern categories for the theme.
 *
 * @since 1.0.6 Added and moved from inc/core/block-patterns.php
 * @return void
 */
function vlna_a_laska_register_pattern_category(): void
{
    $block_pattern_categories = [
        'all' => ['label' => __('All Patterns', 'vlna-a-laska')],
        'brands' => ['label' => __('Brands', 'vlna-a-laska')],
        'products' => ['label' => __('Products', 'vlna-a-laska')],
        'latest-products' => ['label' => __('Latest Products', 'vlna-a-laska')],
        'template' => ['label' => __('Templates', 'vlna-a-laska')],
    ];

    /**
     * Allow modification of pattern categories.
     *
     * @param array<string, array<string, string>> $block_pattern_categories
     */
    $block_pattern_categories = apply_filters('vlna_a_laska_block_pattern_categories', $block_pattern_categories);

    $registry = WP_Block_Pattern_Categories_Registry::get_instance();

    foreach ($block_pattern_categories as $name => $properties) {
        if (! $registry->is_registered($name)) {
            register_block_pattern_category($name, $properties);
        }
    }
}

add_action('init', 'vlna_a_laska_register_pattern_category', 9);
