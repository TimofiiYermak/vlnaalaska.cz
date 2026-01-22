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
}


/**
 * Assets manifest and enqueue helpers.
 * @since 1.0.2
 */
function vlna_a_laska_get_assets(): array
{
	$default_assets = [
		'styles' => [
			// Modern-normalize must load first (preload)
			['handle' => 'modern-normalize', 'file' => '/assets/css/modern-normalize.min.css', 'deps' => [], 'load' => 'preload'],
			// Main theme stylesheet should load after normalize (preload)
			['handle' => 'vlna-a-laska-theme-style', 'file' => '/assets/css/theme-style.css', 'deps' => ['modern-normalize'], 'load' => 'preload'],
			// Animate CSS is non-critical — load via onload (and enqueue late)
			['handle' => 'vlna-a-laska-animate-css', 'file' => '/assets/css/animate.css', 'deps' => [], 'load' => 'onload'],
		],
		// Global scripts (frontend; some used by blocks)
		'scripts' => [
			['handle' => 'vlna-a-laska-animate', 'file' => '/assets/js/animate.js', 'deps' => [], 'args' => ['in_footer' => true, 'strategy' => 'defer']],
		],
		// Editor-only assets (registered centrally; enqueued only in editor)
		'editor' => [
			['handle' => 'vlna-a-laska-editor-style', 'file' => '/assets/css/editor-style.css', 'deps' => [], 'load' => 'normal'],
		],
		// Block assets (styles & optional scripts) — enqueued via enqueue_block_assets
		'blocks' => [
			['handle' => 'vlna-a-laska-blocks-style', 'file' => '/assets/css/blocks.css', 'deps' => [], 'load' => 'normal'],
			['handle' => 'vlna-a-laska-header-blocks', 'file' => '/assets/css/block-styles/blocks-header.css', 'deps' => ['vlna-a-laska-blocks-style'], 'load' => 'normal'],
			['handle' => 'vlna-a-laska-paragraf-blocks', 'file' => '/assets/css/block-styles/blocks-paragraf.css', 'deps' => ['vlna-a-laska-blocks-style'], 'load' => 'normal'],
			['handle' => 'vlna-a-laska-footer-blocks', 'file' => '/assets/css/block-styles/blocks-footer.css', 'deps' => ['vlna-a-laska-blocks-style'], 'load' => 'normal'],
			['handle' => 'uagb-buttons', 'file' => '/assets/css/block-styles/uagb-buttons.css', 'deps' => [], 'load' => 'normal'],
			['handle' => 'uagb-container', 'file' => '/assets/css/block-styles/uagb-container.css', 'deps' => [], 'load' => 'normal'],
			['handle' => 'uagb-icon-list', 'file' => '/assets/css/block-styles/uagb-icon-list.css', 'deps' => [], 'load' => 'normal'],
			['handle' => 'uagb-advanced-heading', 'file' => '/assets/css/block-styles/uagb-advanced-heading.css', 'deps' => [], 'load' => 'normal'],
			['handle' => 'sidebar-general', 'file' => '/assets/css/block-styles/sidebar-general.css', 'deps' => [], 'load' => 'normal'],
			['handle' => 'sidebar-typography', 'file' => '/assets/css/block-styles/sidebar-typography.css', 'deps' => [], 'load' => 'normal'],
			['handle' => 'sidebar-nav-links', 'file' => '/assets/css/block-styles/sidebar-nav-links.css', 'deps' => [], 'load' => 'normal'],
			['handle' => 'sidebar-search', 'file' => '/assets/css/block-styles/sidebar-search.css', 'deps' => [], 'load' => 'normal'],
			['handle' => 'sidebar-products', 'file' => '/assets/css/block-styles/sidebar-products.css', 'deps' => [], 'load' => 'normal'],
			['handle' => 'woocommerce-product-collection', 'file' => '/assets/css/block-styles/woocommerce-product-collection.css', 'deps' => [], 'load' => 'normal'],
			['handle' => 'home-sections', 'file' => '/assets/css/block-styles/home-sections.css', 'deps' => [], 'load' => 'normal'],
		],
	];

	return (array) apply_filters('vlna_a_laska_assets_manifest', $default_assets);
}

/**
 * Register all assets centrally (styles, scripts, editor, blocks).
 * Registration is done once on init; enqueue functions only enqueue handles.
 *
 * @since 1.0.6
 * @changed 1.0.7 Centralized registration retained; added args handling and safety checks.
 */
function vlna_a_laska_register_assets(): void
{
	$version = vlna_a_laska_get_theme_version();
	$assets = vlna_a_laska_get_assets();

	// Register styles from styles and editor sections, and CSS entries from blocks
	$style_sections = array_merge($assets['styles'] ?? [], $assets['editor'] ?? []);
	foreach ($assets['blocks'] ?? [] as $b) {
		$file = $b['file'] ?? '';
		if (is_string($file) && str_ends_with($file, '.css')) {
			$style_sections[] = $b;
		}
	}
	foreach ($style_sections as $style) {
		vlna_a_laska_register_style_from_manifest($style, $version);
	}

	// Register scripts from top-level scripts and JS entries inside blocks
	$scripts = $assets['scripts'] ?? [];
	foreach ($assets['blocks'] ?? [] as $b) {
		$file = $b['file'] ?? '';
		if (is_string($file) && str_ends_with($file, '.js')) {
			$scripts[] = $b;
		}
	}
	foreach ($scripts as $script) {
		vlna_a_laska_register_script_from_manifest($script, $version);
	}
}

/**
 * Enqueue styles only (priority 10).
 *
 * @changed 1.0.7 Adjusted enqueue checks and load strategies.
 */
function vlna_a_laska_enqueue_styles(): void
{
	$assets = vlna_a_laska_get_assets();
	$styles = $assets['styles'] ?? [];

	foreach ($styles as $style) {
		$handle = $style['handle'] ?? '';
		$load = $style['load'] ?? 'normal';
		if (! $handle) {
			continue;
		}
		vlna_a_laska_enqueue_style_with_load($handle, $load);
	}
}
add_action('wp_enqueue_scripts', 'vlna_a_laska_enqueue_assets', 10);

/**
 * Enqueue scripts only (priority 20) and attach inline loader (disabled).
 *
 * @changed 1.0.7 Enqueue-only; logs missing/duplicate scripts.
 */
function vlna_a_laska_enqueue_scripts(): void
{
	$assets = vlna_a_laska_get_assets();
	$scripts = $assets['scripts'] ?? [];

	// Enqueue only (registration done in vlna_a_laska_register_assets()).
	foreach ($scripts as $script) {
		$handle = $script['handle'] ?? '';
		if (! $handle) {
			continue;
		}
		vlna_a_laska_enqueue_script_handle($handle);
	}
}

/**
 * Single wp_enqueue_scripts handler that delegates to styles and scripts enqueuers.
 * Keeps a single action bound to `wp_enqueue_scripts` while preserving order.
 * @since 1.0.9
 */
function vlna_a_laska_enqueue_assets(): void
{
	vlna_a_laska_enqueue_styles();
	vlna_a_laska_enqueue_scripts();
}

/**
 * Editor styles for block editor
 */
/**
 * Enqueue editor styles.
 *
 * @since 1.0.2
 * @changed 1.0.7 Now reads manifest and applies load strategies; admin-only.
 * @return void
 */
function vlna_a_laska_editor_style(): void
{
	// Only run in admin context. If available, also ensure we are in the block editor.
	if (! is_admin()) {
		return;
	}

	if (function_exists('is_block_editor') && ! is_block_editor()) {
		return;
	}

	$assets = vlna_a_laska_get_assets();
	$editor_styles = $assets['editor'] ?? [];

	foreach ($editor_styles as $style) {
		$handle = $style['handle'] ?? '';
		$load = $style['load'] ?? 'normal';
		if (! $handle) {
			continue;
		}
		vlna_a_laska_enqueue_style_with_load($handle, $load);
	}
}
add_action('enqueue_block_editor_assets', 'vlna_a_laska_editor_style');

/**
 * Block assets loader (delegates to the centralized manifest).
 *
 * @since 1.0.3
 * @changed 1.0.7 Single-pass loader; applies load strategies and logging.
 * @return void
 */
function vlna_a_laska_block_assets(): void
{
	// Enqueue block assets — registration must happen centrally in
	// `vlna_a_laska_register_assets()`.

	$assets = vlna_a_laska_get_assets();
	$blocks = $assets['blocks'] ?? [];

	foreach ($blocks as $b) {
		$file = $b['file'] ?? '';
		$handle = $b['handle'] ?? '';

		if (! $handle || ! is_string($file)) {
			continue;
		}

		$ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
		switch ($ext) {
			case 'css':
				$load = $b['load'] ?? 'normal';
				vlna_a_laska_enqueue_style_with_load($handle, $load);
				break;

			case 'js':
				vlna_a_laska_enqueue_script_handle($handle);
				break;

			default:
				vlna_a_laska_log(sprintf('block asset has unsupported extension: %s (%s)', $handle, $file));
				break;
		}
	}
}
add_action('enqueue_block_assets', 'vlna_a_laska_block_assets');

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
function vlna_a_laska_init(): void
{
	// Plugin compatibility tweaks (kept as a helper, not directly hooked).
	vlna_a_laska_plugin_compat();

	// Register assets centrally.
	vlna_a_laska_register_assets();
	// Handle WooCommerce email filters from central init wrapper.
	vlna_a_laska_woocommerce_email();
}
add_action('init', 'vlna_a_laska_init');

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
function vlna_a_laska_plugin_compat(): void
{
	add_filter('uagb_enable_redirect_activation', static fn(): bool => false);
	add_filter('woocommerce_enable_setup_wizard', static fn(): bool => false);
}

/**
 * Skip Elementor redirect on admin_init
 * Removed no-op check — kept intentionally empty previously.
 * If Elementor-specific admin tweaks are required, implement here.
 */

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
 * Customizer: expose WooCommerce email sender settings for easy editing.
 *
 * Adds two settings/controls: `woocommerce_email_from_name` and
 * `woocommerce_email_from_address` (capability `manage_options`).
 * @since 1.0.8
 */
function vlna_a_laska_customize_register(WP_Customize_Manager $wp_customize): void
{
	$defaults = vlna_a_laska_wc_email_defaults();

	$section_id = 'vlna_a_laska_wc_emails';
	$wp_customize->add_section($section_id, [
		'title' => __('WooCommerce Email Sender', 'vlna-a-laska'),
		'priority' => 160,
		'capability' => 'manage_options',
	]);

	$wp_customize->add_setting('woocommerce_email_from_name', [
		'default' => $defaults['name'],
		'sanitize_callback' => 'sanitize_text_field',
		'capability' => 'manage_options',
		'transport' => 'refresh',
	]);
	$wp_customize->add_control('woocommerce_email_from_name', [
		'label' => __('Email sender name', 'vlna-a-laska'),
		'section' => $section_id,
		'type' => 'text',
	]);

	$wp_customize->add_setting('woocommerce_email_from_address', [
		'default' => $defaults['address'],
		'sanitize_callback' => 'sanitize_text_field',
		'capability' => 'manage_options',
		'transport' => 'refresh',
	]);
	$wp_customize->add_control('woocommerce_email_from_address', [
		'label' => __('Email sender address', 'vlna-a-laska'),
		'section' => $section_id,
		'type' => 'email',
	]);
}
add_action('customize_register', 'vlna_a_laska_customize_register');

/**
 * Admin audit notice: show current theme_mod values for WooCommerce email sender.
 * Visible only to users with `manage_options`.
 * This helps audit current runtime values without direct DB inspection.
 * @since 1.0.8
 */
function vlna_a_laska_admin_audit_wc_email(): void
{
	if (! current_user_can('manage_options')) {
		return;
	}

	$defaults = vlna_a_laska_wc_email_defaults();

	$name = (string) get_theme_mod('woocommerce_email_from_name', $defaults['name']);
	$address = (string) get_theme_mod('woocommerce_email_from_address', $defaults['address']);

	$name_match = $name === $defaults['name'] ? 'default' : 'custom';
	$addr_match = $address === $defaults['address'] ? 'default' : 'custom';

	$customize_link = admin_url('customize.php?autofocus[section]=vlna_a_laska_wc_emails');

	printf(
		'<div class="notice notice-info is-dismissible"><p><strong>Vlna a Láska:</strong> WooCommerce email sender — name: <code>%s</code> (%s), address: <code>%s</code> (%s). <a href="%s">Открыть в Customizer</a></p></div>',
		esc_html($name),
		esc_html($name_match),
		esc_html($address),
		esc_html($addr_match),
		esc_url($customize_link)
	);
}
add_action('admin_notices', 'vlna_a_laska_admin_audit_wc_email');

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
	if (is_admin() || ! is_front_page()) {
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
 * Preload fonts and logo/LCP image.
 *
 * Read font files from `settings.typography.fontFamilies` in theme.json.
 * Accepts `file:` prefixed theme-relative entries and absolute http(s) URLs.
 */
function vlna_a_laska_preload_fonts(): void
{
	if (vlna_a_laska_is_admin_area()) {
		return;
	}

	$fonts = vlna_a_laska_extract_font_sources_from_theme_json();

	if (empty($fonts)) {
		$fonts = [
			'assets/fonts/poppins/poppins-semibold.woff2',
			'assets/fonts/poppins/poppins-medium.woff2',
			'assets/fonts/poppins/poppins-regular.woff2',
		];
	}

	foreach ($fonts as $f) {
		vlna_a_laska_print_preload_font($f);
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
}
add_action('wp_head', 'vlna_a_laska_preload_fonts', 1);

/**
 * Enhance image attributes (width/height/fetchpriority)
 */
add_filter('wp_get_attachment_image_attributes', static function (array $attr, $attachment = null, $size = null): array {
	if (vlna_a_laska_is_admin_area()) {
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
function vlna_a_laska_get_theme_version(): string
{
	static $ver = null;
	if ($ver !== null) {
		return $ver;
	}
	$theme = wp_get_theme();
	$ver = (string) ($theme->get('Version') ?: wp_hash(wp_json_encode(method_exists($theme, 'get_headers') ? $theme->get_headers() : $theme)));
	return $ver;
}

/**
 * Log a debug message when WP_DEBUG is enabled.
 * @since 1.0.8
 */
function vlna_a_laska_log(string $msg): void
{
	if (defined('WP_DEBUG') && WP_DEBUG) {
		error_log(sprintf('vlna_a_laska: %s', $msg));
	}
}

/**
 * Register a style defined in the assets manifest.
 * @since 1.0.8
 */
function vlna_a_laska_register_style_from_manifest(array $item, string $fallback_version): void
{
	$handle = $item['handle'] ?? '';
	$file = $item['file'] ?? '';
	if (! $handle) {
		return;
	}
	if (wp_style_is($handle, 'registered')) {
		return;
	}
	$prepared = vlna_a_laska_prepare_manifest_asset($item, $fallback_version);
	if ($prepared === null) {
		vlna_a_laska_log(sprintf('style file not found for registration: %s (%s)', $handle, $file));
		return;
	}
	wp_register_style($handle, $prepared['src'], $item['deps'] ?? [], $prepared['ver']);
}

/**
 * Register a script defined in the assets manifest.
 * Note: accepts `args` entry in manifest; introduced in this form in 1.0.8.
 * @since 1.0.8
 */
function vlna_a_laska_register_script_from_manifest(array $item, string $fallback_version): void
{
	$handle = $item['handle'] ?? '';
	$file = $item['file'] ?? '';
	if (! $handle) {
		return;
	}
	if (wp_script_is($handle, 'registered')) {
		return;
	}
	$prepared = vlna_a_laska_prepare_manifest_asset($item, $fallback_version);
	if ($prepared === null) {
		vlna_a_laska_log(sprintf('script file not found for registration: %s (%s)', $handle, $file));
		return;
	}
	$args = is_array($item['args'] ?? null) ? $item['args'] : [];
	// Backwards-compatible: manifest may provide an args array. Extract boolean `in_footer` if present.
	$in_footer = $args['in_footer'] ?? false;
	wp_register_script($handle, $prepared['src'], $item['deps'] ?? [], $prepared['ver'], (bool) $in_footer);
}

/**
 * Check whether a style can be enqueued (registered + not already enqueued).
 * @since 1.0.8
 */
function vlna_a_laska_can_enqueue_style(string $handle): bool
{
	if (! wp_style_is($handle, 'registered')) {
		vlna_a_laska_log(sprintf('style not registered: %s', $handle));
		return false;
	}
	if (wp_style_is($handle, 'enqueued')) {
		vlna_a_laska_log(sprintf('style already enqueued: %s', $handle));
		return false;
	}
	return true;
}

/**
 * Check whether a script can be enqueued (registered + not already enqueued).
 * @since 1.0.8
 */
function vlna_a_laska_can_enqueue_script(string $handle): bool
{
	if (! wp_script_is($handle, 'registered')) {
		vlna_a_laska_log(sprintf('script not registered: %s', $handle));
		return false;
	}
	if (wp_script_is($handle, 'enqueued')) {
		vlna_a_laska_log(sprintf('script already enqueued: %s', $handle));
		return false;
	}
	return true;
}

/**
 * Enqueue a style and apply load strategy (preload/onload/normal).
 * @since 1.0.8
 */
function vlna_a_laska_enqueue_style_with_load(string $handle, string $load = 'normal'): void
{
	if (! vlna_a_laska_can_enqueue_style($handle)) {
		return;
	}
	switch ($load) {
		case 'preload':
			wp_enqueue_style($handle);
			wp_style_add_data($handle, 'preload', 'all');
			break;
		case 'onload':
			wp_style_add_data($handle, 'media', 'print');
			wp_style_add_data($handle, 'onload', "this.media='all'");
			wp_enqueue_style($handle);
			break;
		default:
			wp_enqueue_style($handle);
			break;
	}
}

/**
 * Enqueue a registered script handle.
 * @since 1.0.8
 */
function vlna_a_laska_enqueue_script_handle(string $handle): void
{
	if (! vlna_a_laska_can_enqueue_script($handle)) {
		return;
	}
	wp_enqueue_script($handle);
}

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
function vlna_a_laska_load_theme_json(): ?array
{
	static $cache = null;
	if ($cache !== null) {
		return $cache;
	}
	$theme_json = vlna_theme_path('theme.json');
	if (! is_readable($theme_json)) {
		$cache = null;
		return null;
	}
	$decoded = json_decode((string) file_get_contents($theme_json), true);
	if (! is_array($decoded)) {
		$cache = null;
		return null;
	}
	$cache = $decoded;
	return $cache;
}

function vlna_a_laska_extract_font_sources_from_theme_json(): array
{
	$fonts = [];
	$decoded = vlna_a_laska_load_theme_json();
	if (! is_array($decoded)) {
		return $fonts;
	}
	$families = $decoded['settings']['typography']['fontFamilies'] ?? null;
	if (! is_array($families)) {
		return $fonts;
	}
	foreach ($families as $family) {
		$fontFace = $family['fontFace'] ?? null;
		if (! is_array($fontFace)) {
			continue;
		}
		foreach ($fontFace as $face) {
			$srcs = $face['src'] ?? [];
			if (! is_array($srcs)) {
				continue;
			}
			foreach ($srcs as $s) {
				if (! is_string($s)) {
					continue;
				}
				if (str_starts_with($s, 'file:')) {
					$s = substr($s, 5);
				}
				$s = ltrim($s, './');
				if (str_contains($s, '.woff') || str_contains($s, '.woff2') || str_starts_with($s, 'http://') || str_starts_with($s, 'https://')) {
					$fonts[] = $s;
				}
			}
		}
		if (! empty($fonts)) {
			break;
		}
	}
	return $fonts;
}

function vlna_a_laska_print_preload_font(string $f): void
{
	$url = '';
	$file_path = vlna_theme_path($f);
	if (is_readable($file_path)) {
		$url = vlna_theme_uri($f);
	} elseif (str_starts_with($f, 'http://') || str_starts_with($f, 'https://')) {
		$url = $f;
	} else {
		return;
	}
	printf('<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>', esc_url($url));
}

/**
 * Prepare asset `src` and `ver` from a manifest item.
 * Returns null when a referenced file is present but missing/unreadable.
 * @since 1.0.9
 * @param array $item Manifest item with optional `file` key.
 * @param string $fallback_version
 * @return array{src:string,ver:mixed}|null
 */
function vlna_a_laska_prepare_manifest_asset(array $item, string $fallback_version): ?array
{
	$file = $item['file'] ?? '';
	if ($file) {
		$info = vlna_resolve_asset($file, $fallback_version);
		if ($info === null) {
			return null;
		}
		return ['src' => $info['src'], 'ver' => $info['ver']];
	}
	return ['src' => '', 'ver' => $fallback_version];
}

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
