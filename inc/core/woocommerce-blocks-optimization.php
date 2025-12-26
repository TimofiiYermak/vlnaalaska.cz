<?php

/**
 * WooCommerce 8.x и блоки оптимизация для WP 6.9 FSE
 *
 * @package Vlna a laska
 * @since 1.0.4
 */

declare(strict_types=1);

// ============================================================================
// WOOCOMMERCE СПЕЦИФИЧНЫЕ ОПТИМИЗАЦИИ
// ============================================================================

/**
 * Регистрация WooCommerce блоков с поддержкой WP 6.9
 *
 * @return void
 *
 * @since 1.0.4
 */
function vlna_a_laska_register_woocommerce_blocks(): void
{
    if (! class_exists('WooCommerce')) {
        return;
    }

    // Проверить версию WooCommerce (рекомендуемая минимальная версия для этой темы)
    if (! defined('WC_VERSION') || version_compare(WC_VERSION, '10.4.3', '<')) {
        _doing_it_wrong(
            __FUNCTION__,
            'WooCommerce 10.4.3 or higher is recommended for full compatibility with this theme',
            '1.0.4'
        );
        // Не прерываем выполнение полностью — некоторые фичи могут работать на младших версиях
    }

    // Включить поддержку WooCommerce блоков
    add_theme_support('wc-product-gallery-slider');
    add_theme_support('wc-product-gallery-zoom');
    add_theme_support('wc-product-gallery-lightbox');
}

add_action('after_setup_theme', 'vlna_a_laska_register_woocommerce_blocks');

/**
 * Оптимизация товаров для ускорения загрузки
 *
 * @return void
 *
 * @since 1.0.4
 */
function vlna_a_laska_optimize_woocommerce(): void
{
    if (! class_exists('WooCommerce')) {
        return;
    }

    // Удалить ненужные WooCommerce скрипты на фронтенде
    // add_action(
    //     'wp_enqueue_scripts',
    //     static function (): void {
    //         if (is_shop() || is_product() || is_cart() || is_checkout()) {
    //             return;
    //         }

    //         // Отключить WooCommerce скрипты на страницах где они не нужны
    //         wp_dequeue_script('wc-cart-fragments');
    //         wp_dequeue_script('wc-country-select');
    //         wp_dequeue_script('wc-currency-format');
    //     },
    //     100
    // );

    // Кешировать данные товаров: безопасно устанавливаем параметр в WP_Query через action
    add_action(
        'woocommerce_product_query',
        static function (
            \WP_Query $q
        ): void {
            if (! $q instanceof \WP_Query) {
                return;
            }

            // Включаем встроенное кэширование результатов запроса
            $q->set('cache_results', true);
        },
        10,
        1
    );

    // Оптимизировать изображения товаров
    // add_filter(
    //     'woocommerce_product_get_image_id',
    //     static function (int|string|null $image_id, \WC_Product $product): int|string|null {
    //         // Использовать размер image для быстрой загрузки
    //         // WP 6.9 автоматически создает responsive images
    //         return $image_id;
    //     },
    //     10,
    //     2
    // );
}

add_action('init', 'vlna_a_laska_optimize_woocommerce');

// ============================================================================
// Mini-cart caching (uses external object cache if available)
// ============================================================================

/**
 * Generate cache key for mini-cart based on cart hash / user
 *
 * @return string
 */
function vlna_a_laska_mini_cart_cache_key(): string
{
    if (! function_exists('wp_using_ext_object_cache') || ! wp_using_ext_object_cache()) {
        return '';
    }

    // Prefer cart hash when available
    try {
        $hash = '';
        if (function_exists('WC') && WC()->cart) {
            if (method_exists(WC()->cart, 'get_cart_hash')) {
                $hash = (string) WC()->cart->get_cart_hash();
            } else {
                $hash = md5(wp_json_encode(WC()->cart->get_cart() ?? []));
            }
        }
    } catch (\Throwable $e) {
        $hash = '';
    }

    $ver = (int) get_option('vlna_mini_cart_cache_version', 1);

    $suffix = $hash !== '' ? $hash : (is_user_logged_in() ? 'u' . (string) get_current_user_id() : 'guest');

    return 'vlna_mini_cart_v' . $ver . '_' . $suffix;
}

/**
 * Return cached mini-cart HTML if available, otherwise generate and cache it.
 * Uses object cache (wp_cache_*) when present; otherwise returns fresh HTML.
 *
 * @return string
 */
function vlna_a_laska_get_cached_mini_cart_html(): string
{
    $cache_key = vlna_a_laska_mini_cart_cache_key();

    if ($cache_key && function_exists('wp_cache_get')) {
        $cached = wp_cache_get($cache_key, 'vlna_wc');
        if ($cached !== false && $cached !== null) {
            return (string) $cached;
        }
    }

    // Generate mini-cart HTML
    ob_start();
    if (function_exists('woocommerce_mini_cart')) {
        woocommerce_mini_cart();
    } else {
        // Fallback: try to load template directly
        if (function_exists('wc_get_template')) {
            wc_get_template('cart/mini-cart.php');
        }
    }

    $html = (string) ob_get_clean();

    if ($cache_key && function_exists('wp_cache_set')) {
        // Cache for short time; cart may change often
        wp_cache_set($cache_key, $html, 'vlna_wc', 5 * MINUTE_IN_SECONDS);
    }

    return $html;
}

/**
 * Invalidate mini-cart cache on cart changes
 *
 * @return void
 */
function vlna_a_laska_invalidate_mini_cart_cache(): void
{
    if (! function_exists('wp_using_ext_object_cache') || ! wp_using_ext_object_cache()) {
        return;
    }

    // Simple strategy: bump version option which changes cache key
    $v = (int) get_option('vlna_mini_cart_cache_version', 1) + 1;
    update_option('vlna_mini_cart_cache_version', $v, false);

    // Optionally call wp_cache_flush for vlna_wc group, but avoid flushing whole cache
    if (function_exists('wp_cache_delete')) {
        // We cannot iterate keys reliably; rely on versioning above.
    }
}

add_action('woocommerce_add_to_cart', 'vlna_a_laska_invalidate_mini_cart_cache', 10, 0);
add_action('woocommerce_cart_item_removed', 'vlna_a_laska_invalidate_mini_cart_cache', 10, 0);
add_action('woocommerce_cart_item_restored', 'vlna_a_laska_invalidate_mini_cart_cache', 10, 0);
add_action('woocommerce_cart_updated', 'vlna_a_laska_invalidate_mini_cart_cache', 10, 0);
add_action('woocommerce_checkout_order_processed', 'vlna_a_laska_invalidate_mini_cart_cache', 10, 0);

/**
 * Expose cached mini-cart for fragments/ajax
 * Hook into fragment update to return cached HTML if present
 */
add_filter('woocommerce_add_to_cart_fragments', static function (array $fragments): array {
    try {
        $html = vlna_a_laska_get_cached_mini_cart_html();
        if ($html !== '') {
            // Update fragment that WooCommerce expects
            $fragments['div.widget_shopping_cart_content'] = $html;
        }
    } catch (\Throwable $e) {
        // noop
    }

    return $fragments;
}, 20);

/**
 * Кастомизация стилей товаров (WP 6.9+)
 *
 * @return void
 *
 * @since 1.0.4
 */
function vlna_a_laska_customize_product_blocks(): void
{
    // Добавить кастомные стили для блоков товаров
    add_action(
        'init',
        static function (): void {
            // Стиль для карточки товара
            register_block_style(
                'woocommerce/product',
                [
                    'name' => 'vlna-product-card',
                    'label' => __('Vlna Product Card', 'vlna-a-laska'),
                ]
            );

            // Стиль для кнопки "В корзину"
            register_block_style(
                'woocommerce/add-to-cart',
                [
                    'name' => 'vlna-primary-button',
                    'label' => __('Primary Button', 'vlna-a-laska'),
                ]
            );
        }
    );
}

add_action('after_setup_theme', 'vlna_a_laska_customize_product_blocks');

// ============================================================================
// БЛОКИ ОПТИМИЗАЦИЯ
// ============================================================================

/**
 * Регистрировать кастомные блоки с правильной структурой WP 6.9
 *
 * Пример регистрации кастомного блока:
 *
 * @return void
 *
 * @since 1.0.4
 */
function vlna_a_laska_register_custom_blocks(): void
{
    $block_json_files = glob(vlna_theme_path('inc/blocks/*/block.json'));

    foreach ($block_json_files as $filename) {
        $block_folder = dirname($filename);
        register_block_type($block_folder);
    }
}

add_action('init', 'vlna_a_laska_register_custom_blocks', 9);

/**
 * Пример block.json для кастомного блока (WP 6.9+)
 *
 * {
 *   "$schema": "https://schemas.wp.org/wp/6.9/block.json",
 *   "apiVersion": 3,
 *   "name": "vlna-a-laska/custom-block",
 *   "title": "Custom Block",
 *   "icon": "star",
 *   "category": "common",
 *   "description": "A custom block for Vlna a Laska",
 *   "keywords": ["custom", "block"],
 *   "example": {
 *     "attributes": {
 *       "title": "Custom Title"
 *     }
 *   },
 *   "attributes": {
 *     "title": {
 *       "type": "string",
 *       "default": "Default Title"
 *     },
 *     "content": {
 *       "type": "string",
 *       "default": ""
 *     }
 *   },
 *   "supports": {
 *     "html": false,
 *     "spacing": {
 *       "margin": true,
 *       "padding": true
 *     },
 *     "color": {
 *       "background": true,
 *       "text": true
 *     },
 *     "typography": {
 *       "fontSize": true
 *     }
 *   },
 *   "render": "file:./render.php",
 *   "editorScript": "file:./index.js",
 *   "editorStyle": "file:./editor.css",
 *   "style": "file:./style.css"
 * }
 */

/**
 * Пример render.php для кастомного блока:
 *
 * <?php
 *
 * declare(strict_types=1);
 *
 * $title = $attributes['title'] ?? 'Default Title';
 * $content = $attributes['content'] ?? '';
 * $classes = isset($attributes['className']) ? esc_attr($attributes['className']) : '';
 *
 * ?>
 * <div class="wp-block-vlna-a-laska-custom-block <?php echo esc_attr($classes); ?>">
 *     <h2><?php echo esc_html($title); ?></h2>
 *     <p><?php echo wp_kses_post($content); ?></p>
 * </div>
 */

/**
 * Динамичный блок пример
 *
 * Для динамичных блоков используйте render_callback вместо render файла
 *
 * @param array<string, mixed> $attributes Block attributes.
 * @param string $content Block content.
 *
 * @return string Block HTML.
 */
function vlna_a_laska_render_dynamic_block(array $attributes, string $content): string
{
    // Пример: вывести последние товары
    $posts = new WP_Query([
        'post_type' => 'product',
        'posts_per_page' => $attributes['postsPerPage'] ?? 4,
        'orderby' => 'date',
        'order' => 'DESC',
    ]);

    if (! $posts->have_posts()) {
        return '<p>' . esc_html__('No products found', 'vlna-a-laska') . '</p>';
    }

    $html = '<div class="wp-block-vlna-a-laska-dynamic">';

    while ($posts->have_posts()) {
        $posts->the_post();
        $html .= '<div class="product">' . esc_html(get_the_title()) . '</div>';
    }

    wp_reset_postdata();

    $html .= '</div>';

    return $html;
}

// ============================================================================
// ИНТЕРАКТИВНОСТЬ БЛОКОВ (WP 6.9+)
// ============================================================================

/**
 * Использование новой Interactivity API в WP 6.9
 *
 * Пример для включения интерактивности в блоке:
 *
 * @return void
 *
 * @since 1.0.4
 */
function vlna_a_laska_enqueue_interactivity_api(): void
{
    // WP 6.9 вводит новую Interactivity API для реактивных блоков
    // Используйте wp_interactivity_process_directives в block.json

    /*
	  "interactivity": {
		"namespace": "vlna-a-laska/interactive-block",
		"interactive": true
	  }
	*/
}

// ============================================================================
// PATTERNS И VARIATIONS
// ============================================================================

/**
 * Зарегистрировать кастомные вариации блоков (WP 6.9+)
 *
 * @return void
 *
 * @since 1.0.4
 */
function vlna_a_laska_register_block_variations(): void
{
    add_action(
        'enqueue_block_editor_assets',
        static function (): void {
            // Регистрировать вариацию для блока Button
            wp_enqueue_script(
                'vlna-button-variations',
                vlna_theme_uri('assets/js/block-variations.js'),
                ['wp-blocks', 'wp-block-editor'],
                '1.0.4'
            );
        }
    );
}

add_action('after_setup_theme', 'vlna_a_laska_register_block_variations');

/**
 * Пример block-variations.js:
 *
 * wp.blocks.registerBlockVariation( 'core/button', {
 *     name: 'vlna-primary-button',
 *     title: 'Primary Button',
 *     attributes: {
 *         className: 'is-style-primary',
 *         backgroundColor: 'primary',
 *         textColor: 'accent-text',
 *     },
 *     isActive: ( blockAttributes ) => blockAttributes.className?.includes('is-style-primary'),
 * } );
 */

// ============================================================================
// ГЛОБАЛЬНЫЕ СТИЛИ И CSS ПЕРЕМЕННЫЕ
// ============================================================================

/**
 * Выгенерировать CSS переменные из theme.json (WP 6.9+)
 *
 * @return void
 *
 * @since 1.0.4
 */
// function vlna_a_laska_generate_css_variables(): void
// {
//     add_action(
//         'wp_head',
//         static function (): void {
//             // WP 6.9 автоматически генерирует CSS переменные из theme.json
//             // Но можно добавить дополнительные:

//             $colors = vlna_a_laska_get_color_palette();

//             $css = ':root {' . "\n";
//             foreach ($colors as $color) {
//                 $slug = $color['slug'] ?? '';
//                 $value = $color['color'] ?? '';
//                 if ($slug && $value) {
//                     $css .= '--wp--preset--color--' . esc_attr($slug) . ': ' . esc_attr($value) . ";\n";
//                 }
//             }
//             $css .= '}' . "\n";

//             echo '<style>' . wp_kses_post($css) . '</style>';
//         },
//         1
//     );
// }

// ============================================================================
// ПРИМЕРЫ БЛОКИ.JSON ДЛЯ WP 6.9
// ============================================================================

/*

Минимальный block.json для WP 6.9:

{
  "$schema": "https://schemas.wp.org/wp/6.9/block.json",
  "apiVersion": 3,
  "name": "vlna-a-laska/my-block",
  "title": "My Block",
  "category": "common"
}

С поддержкой интерактивности:

{
  "$schema": "https://schemas.wp.org/wp/6.9/block.json",
  "apiVersion": 3,
  "name": "vlna-a-laska/interactive-block",
  "title": "Interactive Block",
  "category": "common",
  "interactivity": {
    "namespace": "vlna-a-laska/interactive-block",
    "interactive": true
  },
  "render": "file:./render.php",
  "script": "file:./view.js"
}

*/

// ============================================================================
// ВСПОМОГАТЕЛЬНЫЕ ФУНКЦИИ
// ============================================================================

/**
 * Получить все зарегистрированные блоки
 *
 * @return array<int, string> Array of block names.
 */
function vlna_a_laska_get_registered_blocks(): array
{
    $registry = WP_Block_Type_Registry::get_instance();
    $blocks = $registry->get_all_registered();

    return array_keys($blocks);
}

/**
 * Проверить поддержку блока
 *
 * @param string $block_name Block name.
 *
 * @return bool Whether block is supported.
 */
function vlna_a_laska_is_block_supported(string $block_name): bool
{
    $registry = WP_Block_Type_Registry::get_instance();

    return $registry->is_registered($block_name);
}

/**
 * Получить информацию о блоке
 *
 * @param string $block_name Block name.
 *
 * @return array<string, mixed>|null Block info or null.
 */
function vlna_a_laska_get_block_info(string $block_name): array|null
{
    $registry = WP_Block_Type_Registry::get_instance();
    $block = $registry->get_registered($block_name);

    if (! $block) {
        return null;
    }

    return [
        'name' => $block->name,
        'title' => $block->title ?? '',
        'category' => $block->category ?? 'common',
        'is_dynamic' => $block->render_callback !== null,
        'supports' => $block->supports ?? [],
    ];
}
