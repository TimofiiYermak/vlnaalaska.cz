<?php

/**
 * Основные оптимизации производительности для WP 6.9+, PHP 8.4+ и FSE
 *
 * Объединяет функции из performance.php, micro-optimizations.php и block-editor-optimization.php
 * для упрощения структуры и уменьшения количества подключаемых файлов.
 *
 * @package Vlna a laska
 * @since 1.0.5
 */

declare(strict_types=1);

// ============================================================================
// 1. БАЗОВЫЕ ОПТИМИЗАЦИИ WP
// ============================================================================

/**
 * Отключение XML-RPC (безопасность и производительность)
 *
 * @return void
 * @since 1.0.5
 */
function vlna_a_laska_disable_xmlrpc(): void
{
    add_filter('xmlrpc_enabled', static fn(): bool => false);
}
add_action('init', 'vlna_a_laska_disable_xmlrpc');

/**
 * Отключение emoji (сокращает HTTP запросы и размер страницы)
 *
 * @return void
 * @since 1.0.5
 */
function vlna_a_laska_disable_emojis(): void
{
    remove_action('wp_head', 'print_emoji_detection_script', 7);
    remove_action('wp_print_styles', 'print_emoji_styles');
    remove_filter('wp_mail', 'wp_staticize_emoji_for_email');
}
add_action('init', 'vlna_a_laska_disable_emojis');

/**
 * Очистка <head> от ненужных мета-тегов
 *
 * @return void
 * @since 1.0.5
 */
function vlna_a_laska_cleanup_html_head(): void
{
    remove_action('wp_head', 'rsd_link');
    remove_action('wp_head', 'wlwmanifest_link');
    remove_action('wp_head', 'feed_links', 2);
    remove_action('wp_head', 'wp_shortlink_wp_head');

    // Отключить oEmbed
    add_filter(
        'tiny_mce_plugins',
        static function (array $plugins): array {
            return array_diff($plugins, ['wpembed']);
        }
    );

    wp_dequeue_script('wp-embed');
}
add_action('init', 'vlna_a_laska_cleanup_html_head');

// ============================================================================
// 2. ОПТИМИЗАЦИЯ ИЗОБРАЖЕНИЙ
// ============================================================================

/**
 * Ленивая загрузка изображений (WP 6.9+ нативная поддержка)
 *
 * @return void
 * @since 1.0.5
 */
function vlna_a_laska_lazy_load_images(): void
{
    add_filter(
        'wp_img_tag_add_loading_attr',
        static function (string|bool $value, string $tag, string $src): string|bool {
            // Пропускаем первое изображение для оптимизации LCP
            if (
                str_contains($tag, 'wp-image-') ||
                str_contains($src, 'banner') ||
                str_contains($src, 'hero')
            ) {
                return $value;
            }
            return $value ?? 'lazy';
        },
        10,
        3
    );
}
add_action('init', 'vlna_a_laska_lazy_load_images');

/**
 * Preload критических ресурсов
 *
 * @return void
 * @since 1.0.5
 */
function vlna_a_laska_preload_resources(): void
{
    $theme_json = vlna_theme_path('theme.json');
    $preloaded = [];

    if (is_readable($theme_json)) {
        $json = json_decode((string) file_get_contents($theme_json), true);

        $fontFamilies = $json['settings']['typography']['fontFamilies'] ?? [];
        foreach ($fontFamilies as $family) {
            $faces = $family['fontFace'] ?? [];
            foreach ($faces as $face) {
                $srcs = $face['src'] ?? [];
                foreach ($srcs as $src) {
                    if (! is_string($src)) {
                        continue;
                    }

                    // поддерживаем запись file:./path или file:path
                    if (str_starts_with($src, 'file:')) {
                        $rel = preg_replace('#^file:(?:\./)?#', '', $src);
                        $abs_path = vlna_theme_path($rel);
                        if (! is_readable($abs_path)) {
                            continue;
                        }

                        $ext = strtolower(pathinfo($rel, PATHINFO_EXTENSION));
                        $type = match ($ext) {
                            'woff2' => 'font/woff2',
                            'woff' => 'font/woff',
                            'ttf' => 'font/ttf',
                            'otf' => 'font/otf',
                            default => 'font/woff2',
                        };


                        $uri = vlna_theme_uri($rel);

                        // Preload only Poppins font variants (all weights)
                        $family_name = strtolower((string) ($family['fontFamily'] ?? $face['fontFamily'] ?? ''));
                        if (strpos($family_name, 'poppins') === false) {
                            continue;
                        }

                        // Avoid duplicate preloads
                        if (in_array($uri, $preloaded, true)) {
                            continue;
                        }

                        $preloaded[] = $uri;

                        printf('<link rel="preload" href="%s" as="font" type="%s" crossorigin>', esc_url($uri), esc_attr($type));
                    }
                }
            }
        }
    }
}
add_action('wp_head', 'vlna_a_laska_preload_resources', 1);

/**
 * Add `defer` attribute for non-critical scripts to avoid render-blocking.
 * Handles list is conservative — contains theme scripts that are safe to defer.
 *
 * @param string $tag
 * @param string $handle
 * @param string $src
 * @return string
 */
function vlna_a_laska_defer_script_loader_tag(string $tag, string $handle, string $src): string
{
    $defer_handles = [
        'vlna-a-laska-animate',
        'vlna-a-laska-header-sticky',
        'vlna-button-variations',
    ];

    if (in_array($handle, $defer_handles, true)) {
        if (stripos($tag, ' defer') === false) {
            $tag = str_replace('<script ', '<script defer ', $tag);
        }
    }

    return $tag;
}
add_filter('script_loader_tag', 'vlna_a_laska_defer_script_loader_tag', 10, 3);


/**
 * Preload non-critical theme styles using onload swap (preload->stylesheet) to avoid render-blocking.
 * Only acts on registered styles from the current theme.
 *
 * @return void
 */
function vlna_a_laska_print_style_preloads(): void
{
    $handles = [
        'vlna-a-laska-theme-style',
        'vlna-a-laska-animate',
        'vlna-a-laska-blocks-style',
        'vlna-a-laska-header-blocks',
    ];

    global $wp_styles;
    if (! isset($wp_styles) || ! is_object($wp_styles)) {
        return;
    }

    foreach ($handles as $handle) {
        if (! isset($wp_styles->registered[$handle])) {
            continue;
        }

        $src = $wp_styles->registered[$handle]->src;
        if (! $src) {
            continue;
        }

        // If src is relative, build full theme URI
        if (strpos($src, 'http') !== 0 && strpos($src, '//') !== 0) {
            $src = vlna_theme_uri(ltrim($src, '/\\'));
        }

        printf('<link rel="preload" href="%s" as="style" onload="this.onload=null;this.rel=\'stylesheet\'">', esc_url($src));
        printf('<noscript><link rel="stylesheet" href="%s"></noscript>', esc_url($src));
    }
}
add_action('wp_head', 'vlna_a_laska_print_style_preloads', 2);

// ============================================================================
// 3. ОПТИМИЗАЦИЯ РЕДАКТОРА БЛОКОВ (FSE)
// ============================================================================

/**
 * Оптимизация редактора блоков для FSE
 *
 * @return void
 * @since 1.0.5
 */
function vlna_a_laska_optimize_block_editor(): void
{
    add_action(
        'enqueue_block_editor_assets',
        static function (): void {
            // Оптимизация конфигурации редактора
            wp_localize_script('wp-blocks', 'wpBlocksConfig', ['maxBackupSize' => 0]);
        }
    );

    // Оптимизация рендеринга блоков
    add_filter(
        'wp_kses_allowed_html',
        static function (array $allowed, string $context): array {
            if ($context === 'post') {
                // Разрешить data-атрибуты для кеширования блоков
                $allowed['div']['data-*'] = true;
                $allowed['section']['data-*'] = true;
            }
            return $allowed;
        },
        10,
        2
    );
}
add_action('init', 'vlna_a_laska_optimize_block_editor');

// ============================================================================
// 4. КЕШИРОВАНИЕ БЛОКОВ (требует Object Cache)
// ============================================================================

/**
 * Проверка наличия внешнего объектного кеша (Redis/Memcached)
 *
 * @return bool
 * @since 1.0.5
 */
function vlna_a_laska_has_object_cache(): bool
{
    return function_exists('wp_using_ext_object_cache') && wp_using_ext_object_cache();
}

/**
 * Кеширование вывода блоков (работает только с Object Cache)
 *
 * @param string $content Содержимое блока
 * @param array<string, mixed> $block Данные блока
 * @return string Кешированное содержимое
 * @since 1.0.5
 */
function vlna_a_laska_cache_block_output(string $content, array $block): string
{
    // Кешируем только при наличии внешнего кеша
    if (! vlna_a_laska_has_object_cache()) {
        return $content;
    }

    // Пропускаем core блоки и пустые
    if (empty($block['blockName']) || str_starts_with($block['blockName'], 'core/')) {
        return $content;
    }

    // Не кешируем для авторизованных пользователей
    if (is_user_logged_in()) {
        return $content;
    }

    // Черный список динамических блоков
    $dynamic_blacklist = [
        'woocommerce/cart',
        'woocommerce/checkout',
        'woocommerce/my-account',
        'woocommerce/mini-cart',
    ];

    if (isset($block['blockName']) && in_array($block['blockName'], $dynamic_blacklist, true)) {
        return $content;
    }

    // Версионированный ключ для простой инвалидации
    $ver = (int) get_option('vlna_blocks_cache_version', 1);
    $cache_key = 'block_' . $ver . '_' . md5(wp_json_encode($block));

    // Попытка получить из кеша
    $cached = wp_cache_get($cache_key, 'vlna_blocks');
    if ($cached !== false && $cached !== null) {
        return $cached;
    }

    // Кешируем на 12 часов
    wp_cache_set($cache_key, $content, 'vlna_blocks', 12 * HOUR_IN_SECONDS);

    return $content;
}
add_filter('render_block', 'vlna_a_laska_cache_block_output', 99, 2);

/**
 * Инвалидация кеша блоков при обновлении контента
 *
 * @param int $post_id ID поста
 * @return void
 * @since 1.0.5
 */
function vlna_a_laska_bump_blocks_cache_version(int $post_id = 0): void
{
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    $v = (int) get_option('vlna_blocks_cache_version', 1) + 1;
    update_option('vlna_blocks_cache_version', $v, false);
}
add_action('save_post', 'vlna_a_laska_bump_blocks_cache_version', 10, 1);
add_action('woocommerce_update_product', 'vlna_a_laska_bump_blocks_cache_version', 10, 1);

// ============================================================================
// 5. КЕШИРОВАНИЕ МЕНЮ (требует Object Cache)
// ============================================================================

/**
 * Кеширование данных навигационного меню
 *
 * @return void
 * @since 1.0.5
 */
function vlna_a_laska_cache_menu_data(): void
{
    if (! vlna_a_laska_has_object_cache()) {
        return;
    }

    add_action(
        'init',
        static function (): void {
            $menu_locations = get_nav_menu_locations();

            if (! empty($menu_locations)) {
                $menu_data = [];
                foreach ($menu_locations as $location => $menu_id) {
                    $menu_data[$location] = wp_get_nav_menu_items($menu_id);
                }

                wp_cache_set('navigation_menus', $menu_data, 'vlna', HOUR_IN_SECONDS);
            }
        }
    );
}
add_action('init', 'vlna_a_laska_cache_menu_data');

// ============================================================================
// 6. ADMIN УВЕДОМЛЕНИЯ
// ============================================================================

/**
 * Уведомление в админке о необходимости включения Object Cache
 *
 * @return void
 * @since 1.0.5
 */
function vlna_a_laska_object_cache_admin_notice(): void
{
    if (! current_user_can('manage_options')) {
        return;
    }

    // Проверяем, отклонено ли уведомление
    if (get_option('vlna_object_cache_notice_dismissed', false)) {
        return;
    }

    if (vlna_a_laska_has_object_cache()) {
        // Кеш активен - показываем успешное уведомление
?>
        <div class="notice notice-success is-dismissible" data-vlna-notice="cache-active">
            <p>
                <strong>✓ Object Cache активен!</strong>
                <?php
                $cache_type = 'Unknown';
                if (class_exists('Redis')) {
                    $cache_type = 'Redis';
                } elseif (class_exists('Memcached')) {
                    $cache_type = 'Memcached';
                }
                ?>
                Ваш сайт использует <?php echo esc_html($cache_type); ?> для оптимальной производительности.
            </p>
        </div>
    <?php
    } else {
        // Кеш не активен - показываем предупреждение
    ?>
        <div class="notice notice-warning is-dismissible" data-vlna-notice="cache-inactive">
            <p>
                <strong>⚠️ Рекомендация:</strong> Для максимальной производительности темы Vlna a Laska рекомендуется использовать Object Cache (Redis или Memcached).
            </p>
            <p>
                <strong>Преимущества:</strong>
            </p>
            <ul style="list-style: disc; margin-left: 20px;">
                <li>Кеширование блоков FSE</li>
                <li>Кеширование навигационных меню</li>
                <li>Ускорение запросов к базе данных</li>
                <li>Снижение нагрузки на сервер</li>
            </ul>
            <p>
                <a href="https://developer.wordpress.org/reference/classes/wp_object_cache/" target="_blank" class="button button-primary">Узнать больше</a>
                <button type="button" class="button" onclick="vlnaDismissNotice('cache-inactive')">Скрыть</button>
            </p>
        </div>
        <script>
            function vlnaDismissNotice(type) {
                fetch(ajaxurl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded'
                    },
                    body: 'action=vlna_dismiss_cache_notice&_wpnonce=<?php echo esc_js(wp_create_nonce('vlna_dismiss_cache_notice')); ?>'
                }).then(() => {
                    document.querySelector('[data-vlna-notice="' + type + '"]')?.remove();
                });
            }
        </script>
<?php
    }
}
add_action('admin_notices', 'vlna_a_laska_object_cache_admin_notice');

/**
 * AJAX handler для скрытия уведомления о кеше
 *
 * @return void
 * @since 1.0.5
 */
function vlna_a_laska_dismiss_cache_notice_ajax(): void
{
    check_ajax_referer('vlna_dismiss_cache_notice');

    if (! current_user_can('manage_options')) {
        wp_send_json_error('Insufficient permissions');
        return;
    }

    update_option('vlna_object_cache_notice_dismissed', true, false);
    wp_send_json_success();
}
add_action('wp_ajax_vlna_dismiss_cache_notice', 'vlna_a_laska_dismiss_cache_notice_ajax');

// ============================================================================
// 7. ОТКЛЮЧЕННЫЕ ОПТИМИЗАЦИИ (закомментированы, но доступны при необходимости)
// ============================================================================

/**
 * Оптимизация REST API (ОТКЛЮЧЕНО: требуется для WooCommerce)
 *
 * Раскомментируйте, если не используете WooCommerce или нужно ограничить REST API
 */
/*
function vlna_a_laska_optimize_rest_api(): void
{
	if (! is_user_logged_in()) {
		remove_action('wp_head', 'rest_output_link_wp_head', 10);
	}

	add_filter(
		'rest_endpoints',
		static function (array $endpoints): array {
			$keep = ['/', '/wp/v2/search', '/wp/v2/block-types', '/wp/v2/block-renderer'];
			$filtered = [];

			foreach ($keep as $endpoint) {
				if (isset($endpoints[$endpoint])) {
					$filtered[$endpoint] = $endpoints[$endpoint];
				}
			}

			return ! empty($filtered) ? $filtered : $endpoints;
		}
	);
}
add_action('rest_api_init', 'vlna_a_laska_optimize_rest_api');
*/

/**
 * Оптимизация скриптов редактора (ОТКЛЮЧЕНО: может нарушить работу плагинов)
 *
 * Раскомментируйте только если уверены, что не используете зависимые плагины
 */
/*
function vlna_a_laska_optimize_editor_assets(): void
{
	add_action(
		'enqueue_block_editor_assets',
		static function (): void {
			wp_dequeue_script('wp-polyfill');
			wp_dequeue_style('wp-block-library-theme');
		}
	);
}
add_action('init', 'vlna_a_laska_optimize_editor_assets');
*/
