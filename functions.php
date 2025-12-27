<?php

/**
 * Vlna a laska functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 * @package Vlna a laska
 * @since 1.0.1
 * @version 1.0.6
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

add_action('after_setup_theme', 'vlna_a_laska_setup');

/**
 * Include core init if present
 * @since 1.0.4.
 * @changed 1.0.6
 */
function vlna_a_laska_includes(): void
{
	$path = vlna_theme_path('inc/core/init.php');
	vlna_require_if_readable($path);
}

add_action('after_setup_theme', 'vlna_a_laska_includes');

/**
 * Enqueue scripts and styles for frontend
 */
/**
 * Enqueue scripts and styles for frontend and block editor.
 *
 * @since 1.0.2
 * @changed 1.0.6 Modern-normalize moved here and asset config centralized.
 *
 * @return void
 */
/**
 * Return default assets manifest and allow filtering.
 *
 * @return array
 */
function vlna_a_laska_get_assets(): array
{
	$default_assets = [
		'styles' => [
			// Modern-normalize must load first
			['handle' => 'modern-normalize', 'file' => '/assets/css/modern-normalize.min.css', 'deps' => [], 'enqueue' => true],
			// Main theme stylesheet should load after normalize
			['handle' => 'vlna-a-laska-theme-style', 'file' => '/assets/css/theme-style.css', 'deps' => ['modern-normalize'], 'enqueue' => true],
			// Animate CSS is non-critical — register now but enqueue late in footer
			['handle' => 'vlna-a-laska-animate-css', 'file' => '/assets/css/animate.css', 'deps' => [], 'enqueue' => false],
		],
		'scripts' => [
			['handle' => 'vlna-a-laska-animate', 'file' => '/assets/js/animate.js', 'deps' => [], 'in_footer' => true, 'defer' => true],
			['handle' => 'vlna-a-laska-header-sticky', 'file' => '/assets/js/header-sticky.js', 'deps' => [], 'in_footer' => true, 'defer' => true],
			// Delay loader (temporarily disabled): the loader finds
			// <script type="text/plain" data-delay-load> tags and replaces them
			// with real scripts when the browser is idle. This can affect the
			// timing of Google/advertising scripts and may cause ads to run
			// before GDPR consent is handled. Commented out for investigation.
			// ['handle' => 'vlna-delay-loader', 'file' => null, 'deps' => [], 'in_footer' => true],
		],
	];

	return (array) apply_filters('vlna_a_laska_assets_manifest', $default_assets);
}


/**
 * Enqueue styles only (priority 10).
 */
function vlna_a_laska_enqueue_styles(): void
{
	$theme = wp_get_theme();
	$version = $theme->get('Version') ?: wp_hash(wp_json_encode($theme->get_headers()));
	$assets = vlna_a_laska_get_assets();
	$styles = $assets['styles'] ?? [];

	foreach ($styles as $style) {
		$file = $style['file'] ?? '';

		if ($file) {
			$info = vlna_resolve_asset($file, $version);
			if ($info === null) {
				continue;
			}
			$ver = $info['ver'];
			$src = $info['src'];
		} else {
			$ver = $version;
			$src = '';
		}

		wp_register_style($style['handle'], $src, $style['deps'] ?? [], $ver);
		if (! empty($style['enqueue'])) {
			wp_enqueue_style($style['handle']);
		}
	}
}
add_action('wp_enqueue_scripts', 'vlna_a_laska_enqueue_styles', 10);


/**
 * Enqueue scripts only (priority 20) and attach inline loader (disabled).
 */
function vlna_a_laska_enqueue_scripts(): void
{
	$theme = wp_get_theme();
	$version = $theme->get('Version') ?: wp_hash(wp_json_encode($theme->get_headers()));
	$assets = vlna_a_laska_get_assets();
	$scripts = $assets['scripts'] ?? [];

	foreach ($scripts as $script) {
		$file = $script['file'] ?? null;
		if ($file) {
			$info = vlna_resolve_asset($file, $version);
			if ($info === null) {
				continue;
			}
			$ver = $info['ver'];
			wp_register_script($script['handle'], $info['src'], $script['deps'] ?? [], $ver, $script['in_footer'] ?? false);
		} else {
			wp_register_script($script['handle'], '', $script['deps'] ?? [], $version, $script['in_footer'] ?? false);
		}

		if ($script['in_footer'] ?? false) {
			wp_enqueue_script($script['handle']);
			if (! empty($script['defer'])) {
				wp_script_add_data($script['handle'], 'defer', true);
			}
		}
	}

	// Delay loader remains disabled to avoid interfering with ad/GDPR flows.
	// Inline loader code is commented out in the manifest handling.
}
add_action('wp_enqueue_scripts', 'vlna_a_laska_enqueue_scripts', 20);




/**
 * Enqueue modern-normalize strictly from local file (no CDN fallback)
 */
function vlna_a_laska_enqueue_cdn_styles(): void
{
	if (is_admin()) {
		return;
	}

	if (wp_style_is('modern-normalize', 'enqueued') || wp_style_is('modern-normalize', 'registered')) {
		return;
	}

	$local = vlna_theme_path('assets/css/modern-normalize.min.css');
	if (! is_readable($local)) {
		return;
	}

	$ver = filemtime($local) ?: '3.0.1';
	wp_enqueue_style('modern-normalize', vlna_theme_uri('assets/css/modern-normalize.min.css'), [], $ver);
}
// modern-normalize is now registered via the main assets manifest in `vlna_a_laska_scripts`.
// removed: add_action('wp_enqueue_scripts', 'vlna_a_laska_enqueue_cdn_styles', 5);

/**
 * Editor styles for block editor
 */
/**
 * Enqueue editor styles.
 *
 * @since 1.0.2
 * @changed 1.0.6 Now driven from assets manifest via `vlna_a_laska_assets_manifest`.
 *
 * @return void
 */
function vlna_a_laska_editor_style(): void
{
	// Keep a small wrapper for backward compatibility; the style is registered
	// via `vlna_a_laska_scripts` manifest and should be enqueued conditionally.
	$handle = 'vlna-a-laska-editor-style';
	if (wp_style_is($handle, 'registered') && ! wp_style_is($handle, 'enqueued')) {
		wp_enqueue_style($handle);
	}
}
add_action('enqueue_block_editor_assets', 'vlna_a_laska_editor_style');

/**
 * Block assets (FSE)
 */
/**
 * Block assets loader (delegates to the centralized manifest).
 *
 * @since 1.0.3
 * @changed 1.0.6 Now driven from `vlna_a_laska_assets_manifest`.
 *
 * @return void
 */
function vlna_a_laska_block_assets(): void
{
	// Wrapper for backward compatibility. Assets are registered in vlna_a_laska_scripts.
	$handle = 'vlna-a-laska-blocks-style';
	if (wp_style_is($handle, 'registered') && ! wp_style_is($handle, 'enqueued')) {
		wp_enqueue_style($handle);
	}

	$handle = 'vlna-a-laska-header-blocks';
	if (wp_style_is($handle, 'registered') && ! wp_style_is($handle, 'enqueued')) {
		wp_enqueue_style($handle);
	}

	$handle = 'vlna-a-laska-header-sticky';
	if (wp_script_is($handle, 'registered') && ! wp_script_is($handle, 'enqueued')) {
		wp_enqueue_script($handle);
	}
}
add_action('enqueue_block_assets', 'vlna_a_laska_block_assets');

/**
 * Plugin compatibility tweaks
 */
function vlna_a_laska_plugin_compat(): void
{
	add_filter('uagb_enable_redirect_activation', static fn(): bool => false);
	add_filter('woocommerce_enable_setup_wizard', static fn(): bool => false);
	add_filter('wp_kses_allowed_html', static fn(array $tags): array => $tags, 10);
}
add_action('init', 'vlna_a_laska_plugin_compat');

/**
 * Skip Elementor redirect o n admin_init
 */
add_action('admin_init', static function (): void {
	if (! did_action('elementor/loaded') || ! class_exists('\\Elementor\\Plugin')) {
		return;
	}

	$elementor = \Elementor\Plugin::instance();
	if (! isset($elementor->admin)) {
		return;
	}
});

/**
 * WooCommerce email from theme mods
 */
function vlna_a_laska_woocommerce_email(): void
{
	if (! did_action('woocommerce_init')) {
		return;
	}

	$email_name = (string) get_theme_mod('woocommerce_email_from_name', 'Váš Team vlnaalaska.cz');
	$email_address = (string) get_theme_mod('woocommerce_email_from_address', 'info@vlnaalaska.cz');

	add_filter('woocommerce_email_from_name', static fn($name) => $email_name);
	add_filter('woocommerce_email_from_address', static fn($addr) => $email_address);
}
add_action('init', 'vlna_a_laska_woocommerce_email');

/**
 * WooCommerce email helper
 */
function vlna_a_laska_get_wc_email_setting(string $setting, ?string $value = null): string
{
	$defaults = [
		'name' => 'Váš team VlnaALáska.cz',
		'address' => 'info@vlnaalaska.cz',
	];

	$key = 'woocommerce_email_from_' . $setting;
	$default = $defaults[$setting] ?? '';

	if ($value !== null) {
		// Only allow changing theme mods from authorized users
		if (is_admin() && current_user_can('manage_options')) {
			set_theme_mod($key, sanitize_text_field($value));
		}
	}

	return (string) get_theme_mod($key, $default);
}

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
function vlna_a_laska_hide_home_link(string $content, array $block): string
{
	if (is_admin()) {
		return $content;
	}
	if (! is_front_page()) {
		return $content;
	}
	if (($block['blockName'] ?? null) === 'core/home-link') {
		return '';
	}
	return $content;
}
add_filter('render_block', 'vlna_a_laska_hide_home_link', 10, 2);

// logo tweaks removed — handled by unified image attributes below

/**
 * Inline core block styles
 */
add_filter('should_load_separate_core_block_assets', '__return_false');

/**
 * Defer local scripts, delay heavy 3rd-party scripts
 */
// script_loader_tag filter removed — deferring/ delaying scripts handled
// explicitly by theme's asset manifest and by marking third-party scripts
// with `data-delay-load` server-side where appropriate.

/**
 * Footer loader for delayed scripts
 */
// Footer loader is now registered as an inline script via the main asset manifest
// and attached to handle `vlna-delay-loader` in `vlna_a_laska_scripts`.

/**
 * Preload fonts and logo/LCP image
 */
add_action('wp_head', static function (): void {
	if (is_admin()) {
		return;
	}

	$fonts = [
		'assets/fonts/poppins/poppins-semibold.woff2',
		'assets/fonts/poppins/poppins-medium.woff2',
		'assets/fonts/poppins/poppins-regular.woff2',
	];

	foreach ($fonts as $f) {
		$path = vlna_theme_path($f);
		if (is_readable($path)) {
			$url = vlna_theme_uri($f);
			printf('<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>', esc_url($url));
		}
	}

	$logo_id = (int) get_theme_mod('custom_logo');
	if ($logo_id) {
		$src = wp_get_attachment_image_src($logo_id, 'full');
		if (! empty($src[0])) {
			printf('<link rel="preload" as="image" href="%s">', esc_url($src[0]));
		}
	}

	$lcp = trim((string) get_theme_mod('lcp_image', ''));
	if ($lcp !== '') {
		printf('<link rel="preload" as="image" href="%s">', esc_url($lcp));
	}
}, 1);

/**
 * Enhance image attributes (width/height/fetchpriority)
 */
add_filter('wp_get_attachment_image_attributes', static function (array $attr, $attachment = null, $size = null): array {
	if (is_admin()) {
		return $attr;
	}

	$class = (string) ($attr['class'] ?? '');
	if ($class !== '' && str_contains($class, 'custom-logo')) {
		if (empty($attr['sizes'])) {
			$attr['sizes'] = '90px';
		}
		if (empty($attr['loading'])) {
			$attr['loading'] = 'eager';
		}
		if ($attachment) {
			$img = wp_get_attachment_image_src($attachment, is_string($size) ? $size : 'full');
			if (! empty($img[1]) && ! empty($img[2])) {
				$attr['width'] = (int) $img[1];
				$attr['height'] = (int) $img[2];
			}
		}
		$attr['fetchpriority'] = 'high';
		return $attr;
	}

	if ($attachment && (empty($attr['width']) || empty($attr['height']))) {
		$img = wp_get_attachment_image_src($attachment, is_string($size) ? $size : 'full');
		if (! empty($img[1]) && ! empty($img[2])) {
			$attr['width'] = (int) $img[1];
			$attr['height'] = (int) $img[2];
		}
	}

	return $attr;
}, 11, 3);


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

	$path = vlna_theme_path(ltrim($file, '/\\'));
	if (! is_readable($path)) {
		return null;
	}

	$ver = filemtime($path) ?: $fallback_version;
	$src = vlna_theme_uri(ltrim($file, '/\\'));

	return ['path' => $path, 'src' => $src, 'ver' => $ver];
}
