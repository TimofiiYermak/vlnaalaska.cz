<?php

/**
 * Vlna a laska functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 * @package Vlna a laska
 * @since 1.0.1
 * @version 1.0.10
 */

declare(strict_types=1);

if (version_compare(PHP_VERSION, '8.4', '<')) {
	wp_die('This theme requires PHP 8.4 or higher.');
}

if (version_compare($GLOBALS['wp_version'], '6.9', '<')) {
	wp_die('This theme requires WordPress 6.9 or higher.');
}

// Theme URIs and paths — use WP functions and support child themes
if (! defined('VLNA_THEME_URI')) {
	define('VLNA_THEME_URI', trailingslashit(get_stylesheet_directory_uri()));
}

if (! defined('VLNA_THEME_DIR')) {
	define('VLNA_THEME_DIR', trailingslashit(get_stylesheet_directory()));
}

/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * @return void
 * @since 1.0.2
 * @changed 1.0.6 Consolidated and removed unused scripts and theme supports.
 */
function vlna_a_laska_setup(): void
{
	load_theme_textdomain('vlna-a-laska', vlna_theme_path('languages'));

	// Theme supports consolidated — values may be string entries or
	// key => args pairs (args passed to add_theme_support).
	// Detect WooCommerce presence early to conditionally register supports.
	$has_wc = (did_action('woocommerce_init') || class_exists('WooCommerce'));

	// Consolidated theme supports. Values may be string entries or
	// key => args pairs (args passed to add_theme_support).
	$theme_supports = [
		'automatic-feed-links',
		'wp-block-styles',
		'post-thumbnails',
		'editor-styles',
		'responsive-embeds',
		'customize-selective-refresh-widgets',
		'title-tag' => ['blog' => true],
		'html5' => ['comment-form', 'comment-list'],
		'wp-post-autosave-rest-api-support',

		// WooCommerce features (will be skipped if WC not active)
		'woocommerce' => ['product_grid' => ['default_rows' => 4, 'default_columns' => 4]],
		'wc-product-block-editor',
		'woocommerce-block-templates',
		'wc-product-gallery-slider',
		'wc-product-gallery-zoom',
		'wc-product-gallery-lightbox',
	];

	foreach ($theme_supports as $support => $args) {
		if (is_int($support)) {
			$name = $args;
			$value = null;
		} else {
			$name = $support;
			$value = $args;
		}

		// Skip WooCommerce-related supports when WooCommerce is not present
		if (! $has_wc && (str_starts_with($name, 'wc-') || $name === 'woocommerce' || str_starts_with($name, 'woocommerce-'))) {
			continue;
		}

		if ($value === null) {
			add_theme_support($name);
		} else {
			add_theme_support($name, $value);
		}
	}
}

/**
 * Unified after_setup_theme entrypoint.
 * Calls theme setup and includes in a single handler to keep one anchor point.
 * @since 1.0.9
 */
function vlna_a_laska_after_setup(): void
{
	vlna_a_laska_setup();
	vlna_a_laska_includes();
}
add_action('after_setup_theme', 'vlna_a_laska_after_setup');

/**
 * Include core init if present
 * @since 1.0.4.
 * @changed 1.0.6
 */
function vlna_a_laska_includes(): void
{
	$path = vlna_theme_path('inc/core/init.php');
	vlna_require_if_readable($path);

	// Optional Token Manager (reads theme.json / wp global settings and exports CSS vars)
	vlna_require_if_readable('inc/tokens/init.php');

	// Modular core files (safe to load; currently placeholders)
	vlna_require_if_readable('inc/core/theme-setup.php');
	vlna_require_if_readable('inc/core/assets.php');
	vlna_require_if_readable('inc/core/enqueue.php');
	vlna_require_if_readable('inc/core/fonts.php');
}


// Assets and enqueue helpers moved to `inc/core/assets.php` as part of modular refactor.
// The full implementations live in that module to keep `functions.php` focused.

/**
 * Plugin compatibility tweaks
 */
/**
 * Combined init handler — central entry for lightweight init tasks.
 *
 * Вызывает вспомогательные инициализаторы, ранее привязанные к `init`.
 * Служит единой точкой входа для простых хук-обработчиков.
 * @since 1.0.8
 */
// `vlna_a_laska_init` and related setup helpers moved to `inc/core/theme-setup.php`.

/**


/**
 * Disable default core block patterns — optional preference for this theme.
 * Removing support on init keeps patterns hidden from inserter.
 */
add_action('init', static function (): void {
	remove_theme_support('core-block-patterns');
}, 20);

/**
 * Plugin compatibility tweaks (helper called from `vlna_a_laska_init`).
 * @since 1.0.2
 * @changed 1.0.8 Converted to helper and invoked from `vlna_a_laska_init`.
 */
// `vlna_a_laska_plugin_compat` moved to `inc/core/theme-setup.php`.

/**
 * Skip Elementor redirect on admin_init
 * Removed no-op check — kept intentionally empty previously.
 * If Elementor-specific admin tweaks are required, implement here.
 */

/**
 * WooCommerce email from theme mods
 */
// `vlna_a_laska_woocommerce_email` moved to `inc/core/theme-setup.php`.

/**
 * WooCommerce email helper
 */
// `vlna_a_laska_get_wc_email_setting` moved to `inc/core/theme-setup.php`.

/**
 * Customizer: expose WooCommerce email sender settings for easy editing.
 *
 * Adds two settings/controls: `woocommerce_email_from_name` and
 * `woocommerce_email_from_address` (capability `manage_options`).
 * @since 1.0.8
 */
// Customizer registration moved to `inc/core/theme-setup.php`.

/**
 * Admin audit notice: show current theme_mod values for WooCommerce email sender.
 * Visible only to users with `manage_options`.
 * This helps audit current runtime values without direct DB inspection.
 * @since 1.0.8
 */
// Admin audit notice moved to `inc/core/theme-setup.php`.

/**
 * Hide core/home-link on front page
 */
/**
 * Hide `core/home-link` block on the front page.
 *
 * @since 1.0.5
 * @param string $content Block HTML content.
 * @param array  $block   Block data array.
 * @return string
 */
// `vlna_a_laska_hide_home_link` moved to `inc/core/theme-setup.php`.

// logo tweaks removed — handled by unified image attributes below

/**
 * Inline core block styles
 */
// Enqueue and image attribute hooks moved to `inc/core/enqueue.php`.

/**
 * Helper: return theme directory path (server-side)
 * Use `VLNA_THEME_DIR` only; avoid creating other THEME_DIR constants.
 *
 * @param string $path Optional relative path to append.
 * @return string
 * @since 1.0.5
 */
function vlna_theme_path(string $path = ''): string
{
	return VLNA_THEME_DIR . ltrim($path, '/\\');
}

/**
 * Helper: return theme URI (front-end)
 *
 * @param string $path Optional relative path to append.
 * @return string
 * @since 1.0.5
 */
function vlna_theme_uri(string $path = ''): string
{
	return VLNA_THEME_URI . ltrim($path, '/\\');
}

/**
 * Require a file if readable.
 *
 * Accepts either an absolute path or a theme-relative path (e.g. 'inc/core/init.php').
 * If a relative path is provided, it will be resolved with `vlna_theme_path()`.
 *
 * @since 1.0.6
 * @param string $path Absolute or theme-relative path to file.
 * @return bool True when file was required, false otherwise.
 */
function vlna_require_if_readable(string $path): bool
{
	// Resolve theme-relative paths
	$is_absolute = str_starts_with($path, '/') || str_starts_with($path, '\\') || preg_match('/^[A-Za-z]:\\\\/', $path) === 1;
	if (! $is_absolute) {
		$path = vlna_theme_path(ltrim($path, '/\\'));
	}

	if (! is_readable($path)) {
		return false;
	}

	require_once $path;
	return true;
}

/**
 * Resolve theme asset info for a given relative or absolute file path.
 *
 * Returns an associative array with keys `path`, `src`, `ver` when the
 * asset exists and is readable; otherwise returns null.
 *
 * @since 1.0.6
 * @param string|null $file Theme-relative or absolute path (may be null).
 * @param string $fallback_version Fallback version to use when filemtime unavailable.
 * @return array<string,mixed>|null
 */
function vlna_resolve_asset(?string $file, string $fallback_version): ?array
{
	if (! $file) {
		return null;
	}

	// Implementation moved to `inc/core/assets.php`.
	return null;
}

/**
 * Utilities: theme version and small helpers for registering/enqueuing assets
 *
 * Сборник утилит, используемых при регистрации/подключении ассетов: получение
 * версии темы, логирование при WP_DEBUG, регистрация/проверки/enqueue-обёртки.
 * Все функции были введены в версии 1.0.8.
 */

/**
 * Get the theme version used as a fallback or cache-buster.
 * @since 1.0.8
 */
// `vlna_a_laska_get_theme_version` moved to `inc/core/assets.php`.

/**
 * Log a debug message when WP_DEBUG is enabled.
 * @since 1.0.8
 */
// `vlna_a_laska_log` moved to `inc/core/assets.php`.

/**
 * Register a style defined in the assets manifest.
 * @since 1.0.8
 */
// `vlna_a_laska_register_style_from_manifest` moved to `inc/core/assets.php`.

/**
 * Register a script defined in the assets manifest.
 * Note: accepts `args` entry in manifest; introduced in this form in 1.0.8.
 * @since 1.0.8
 */
// `vlna_a_laska_register_script_from_manifest` moved to `inc/core/assets.php`.

/**
 * Check whether a style can be enqueued (registered + not already enqueued).
 * @since 1.0.8
 */
// `vlna_a_laska_can_enqueue_style` moved to `inc/core/assets.php`.

/**
 * Check whether a script can be enqueued (registered + not already enqueued).
 * @since 1.0.8
 */
// `vlna_a_laska_can_enqueue_script` moved to `inc/core/assets.php`.

/**
 * Enqueue a style and apply load strategy (preload/onload/normal).
 * @since 1.0.8
 */
// `vlna_a_laska_enqueue_style_with_load` moved to `inc/core/assets.php`.

/**
 * Enqueue a registered script handle.
 * @since 1.0.8
 */
// `vlna_a_laska_enqueue_script_handle` moved to `inc/core/assets.php`.

/**
 * Utilities extracted from repeated code patterns.
 *
 * - `vlna_a_laska_load_theme_json`: cached loader for theme.json
 * - `vlna_a_laska_extract_font_sources_from_theme_json`: extract font srcs
 * - `vlna_a_laska_print_preload_font`: print a single preload link for file or URL
 *
 * These helpers centralize repeated parsing/normalization logic used in
 * `vlna_a_laska_preload_fonts()` and related areas.
 * @since 1.0.9
 */
// `vlna_a_laska_load_theme_json` moved to `inc/core/fonts.php`.

// `vlna_a_laska_extract_font_sources_from_theme_json` moved to `inc/core/fonts.php`.

// `vlna_a_laska_print_preload_font` moved to `inc/core/fonts.php`.

/**
 * Prepare asset `src` and `ver` from a manifest item.
 * Returns null when a referenced file is present but missing/unreadable.
 * @since 1.0.9
 * @param array $item Manifest item with optional `file` key.
 * @param string $fallback_version
 * @return array{src:string,ver:mixed}|null
 */
// `vlna_a_laska_prepare_manifest_asset` moved to `inc/core/assets.php`.

// header-sticky module removed; no module-specific script tag filter needed

/**
 * Return the theme-default values for WooCommerce email sender.
 * Centralized to avoid duplication across functions.
 * @since 1.0.9
 * @return array{name:string,address:string}
 */
function vlna_a_laska_wc_email_defaults(): array
{
	return [
		'name' => 'Váš team VlnaALáska.cz',
		'address' => 'info@vlnaalaska.cz',
	];
}

/**
 * Wrapper for admin-area detection used across the theme.
 * Abstracted so future admin-detection tweaks live in one place.
 * @since 1.0.9
 */
function vlna_a_laska_is_admin_area(): bool
{
	return is_admin();
}
// Disable WooCommerce block patterns

/**
 * Регистрация кастомных статусов заказа (только для WooCommerce)
 */
// Custom order statuses registration moved to `inc/core/theme-setup.php`.

/**
 * Добавляет кастомные статусы в список статусов WooCommerce (интерфейс)
 */
// `vlna_a_laska_add_custom_statuses_to_order_list` moved to `inc/core/theme-setup.php`.

/**
 * Регистрируем классы писем при применении фильтра WooCommerce.
 * Класс будет определён в момент выполнения фильтра (когда WC_Email уже доступен).
 */
function vlna_a_laska_register_email_classes(array $email_classes): array
{
	if (! class_exists('WC_Email')) {
		return $email_classes;
	}

	if (! class_exists('WC_Email_Vlna_Alaska_Custom')) {
		class WC_Email_Vlna_Alaska_Custom extends WC_Email
		{
			protected array $status_data;

			public function __construct(array $status_data)
			{
				$this->status_data = $status_data;

				// Unique id and basic info
				$this->id             = 'vlna_laska_' . $status_data['id'];
				// `vlna_a_laska_register_email_classes` moved to `inc/core/theme-setup.php`.
 */
