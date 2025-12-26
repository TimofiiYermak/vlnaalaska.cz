<?php

/**
 * Vlna a laska functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 * @package Vlna a laska
 * @since 1.0.1
 * @version 1.0.5
 */

declare(strict_types=1);

if (version_compare(PHP_VERSION, '8.4', '<')) {
	wp_die('This theme requires PHP 8.4 or higher.');
}

if (version_compare($GLOBALS['wp_version'], '6.9', '<')) {
	wp_die('This theme requires WordPress 6.9 or higher.');
}

// Theme URIs and paths тАФ use WP functions and support child themes
if (! defined('VLNA_THEME_URI')) {
	define('VLNA_THEME_URI', trailingslashit(get_stylesheet_directory_uri()));
}

if (! defined('VLNA_THEME_DIR')) {
	define('VLNA_THEME_DIR', trailingslashit(get_stylesheet_directory()));
}

/**
 * Helper: return theme directory path (server-side)
 * Use `VLNA_THEME_DIR` only; avoid creating other THEME_DIR constants.
 *
 * @param string $path Optional relative path to append.
 * @return string
 */
function vlna_theme_path(string $path = ''): string
{
	return VLNA_THEME_DIR . ltrim($path, "\/\\");
}

/**
 * Helper: return theme URI (front-end)
 *
 * @param string $path Optional relative path to append.
 * @return string
 */
function vlna_theme_uri(string $path = ''): string
{
	return VLNA_THEME_URI . ltrim($path, "\/\\");
}

/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * @return void
 */
function vlna_a_laska_setup(): void
{
	load_theme_textdomain('vlna-a-laska', vlna_theme_path('languages'));

	$theme_supports = [
		'automatic-feed-links',
		'wp-block-styles',
		'title-tag' => ['blog' => true],
		'post-thumbnails',
		'editor-styles',
		'responsive-embeds',
		'customize-selective-refresh-widgets',
		'woocommerce' => [
			'product_grid' => ['default_rows' => 4, 'default_columns' => 4],
		],
		'wc-product-block-editor',
		'woocommerce-block-templates',
		'wc-product-gallery-slider',
		'wc-product-gallery-zoom',
		'wc-product-gallery-lightbox',
	];

	foreach ($theme_supports as $support => $args) {
		if (is_array($args)) {
			add_theme_support($support, $args);
		} else {
			add_theme_support($args);
		}
	}

	add_theme_support('html5', ['comment-form', 'comment-list']);

	// ╨Э╨╛╨▓╨╛╨╡ ╨▓ WP 6.9: ╨┐╨╛╨┤╨┤╨╡╤А╨╢╨║╨░ ╨░╤Б╨┐╨╡╨║╤В-╤А╨╡╨╣╤В╨╕╨╛ ╨┤╨╗╤П ╨▒╨╗╨╛╨║╨╛╨▓
	add_theme_support('wp-post-autosave-rest-api-support');
}

add_action('after_setup_theme', 'vlna_a_laska_setup');

/**
 * ╨Я╨╛╨┤╨║╨╗╤О╤З╨╡╨╜╨╕╨╡ ╨╛╤Б╨╜╨╛╨▓╨╜╨╛╨│╨╛ ╤Д╨░╨╣╨╗╨░ ╤П╨┤╤А╨░ ╤В╨╡╨╝╤Л ╤Б ╨┐╤А╨╛╨▓╨╡╤А╨║╨╛╨╣ ╨╜╨░╨╗╨╕╤З╨╕╤П
 *
 * @return void
 */
function vlna_a_laska_includes(): void
{
	$path = vlna_theme_path('inc/core/init.php');
	if (is_readable($path)) {
		require_once $path;
	}
}

add_action('after_setup_theme', 'vlna_a_laska_includes');

/**
 * Enqueue scripts and styles for frontend
 *
 * @return void
 *
 * @since 1.0.3
 */
function vlna_a_laska_scripts(): void
{
	$theme = wp_get_theme();
	$version = $theme->get('Version') ?: wp_hash(wp_json_encode($theme->get_headers()));

	// ╨Ш╤Б╨┐╨╛╨╗╤М╨╖╤Г╨╡╨╝ ╨▓╨╡╤А╤Б╨╕╤О ╨╕╨╖ ╤Д╨░╨╣╨╗╨░ ╨╕╨╗╨╕ ╨║╨╡╤И-╨▒╨░╤Б╤В╨╕╨╜╨│ ╤З╨╡╤А╨╡╨╖ ╤Е╤Н╤И
	$assets = [
		'styles' => [
			['handle' => 'vlna-a-laska-styles', 'file' => '/style.css', 'deps' => [], 'enqueue' => true],
			['handle' => 'vlna-a-laska-animate', 'file' => '/assets/css/animate.css', 'deps' => [], 'enqueue' => true],
			['handle' => 'vlna-a-laska-theme-style', 'file' => '/assets/css/theme-style.css', 'deps' => ['vlna-a-laska-styles'], 'enqueue' => true],
		],
		'scripts' => [
			['handle' => 'vlna-a-laska-animate', 'file' => '/assets/js/animate.js', 'deps' => [], 'in_footer' => true, 'defer' => true],
		],
	];

	foreach ($assets['styles'] as $style) {
		$path = vlna_theme_path(ltrim($style['file'], '/\\'));
		if (! is_readable($path)) {
			continue;
		}

		$ver = filemtime($path) ?: $version;
		wp_register_style(
			$style['handle'],
			vlna_theme_uri(ltrim($style['file'], '/\\')),
			$style['deps'],
			$ver
		);

		if ($style['enqueue']) {
			wp_enqueue_style($style['handle']);
		}
	}

	foreach ($assets['scripts'] as $script) {
		$path = vlna_theme_path(ltrim($script['file'], '/\\'));
		if (! is_readable($path)) {
			continue;
		}

		$ver = filemtime($path) ?: $version;
		wp_register_script(
			$script['handle'],
			vlna_theme_uri(ltrim($script['file'], '/\\')),
			$script['deps'],
			$ver,
			$script['in_footer'] ?? false
		);

		if ($script['in_footer'] ?? false) {
			wp_enqueue_script($script['handle']);
			if ($script['defer'] ?? false) {
				wp_script_add_data($script['handle'], 'defer', true);
			}
		}
	}
}
add_action('wp_enqueue_scripts', 'vlna_a_laska_scripts');

/**
 * Enqueue Modern Normalize CSS from CDN with crossorigin support
 *
 * @return void
 */
function vlna_a_laska_enqueue_cdn_styles(): void
{
	if (is_admin()) {
		return;
	}

	if (wp_style_is('modern-normalize', 'enqueued') || wp_style_is('modern-normalize', 'registered')) {
		return;
	}

	// Prefer local copy when available (added in 1.0.5). Fallback to CDN if missing.
	$local = vlna_theme_path('assets/css/modern-normalize.min.css');
	if (is_readable($local)) {
		$ver = filemtime($local) ?: '3.0.1';
		wp_enqueue_style('modern-normalize', vlna_theme_uri('assets/css/modern-normalize.min.css'), [], $ver);
	} else {
		wp_enqueue_style(
			'modern-normalize',
			'https://cdnjs.cloudflare.com/ajax/libs/modern-normalize/3.0.1/modern-normalize.min.css',
			[],
			'3.0.1'
		);

		// WP 6.9+: ╨┤╨╛╨▒╨░╨▓╨╗╤П╨╡╨╝ ╨░╤В╤А╨╕╨▒╤Г╤В╤Л ╨┤╨╗╤П ╨╛╨┐╤В╨╕╨╝╨╕╨╖╨░╤Ж╨╕╨╕
		wp_style_add_data('modern-normalize', 'crossorigin', 'anonymous');
		wp_style_add_data('modern-normalize', 'integrity', 'sha512-...');
	}
}

add_action('wp_enqueue_scripts', 'vlna_a_laska_enqueue_cdn_styles', 5);

/**
 * Add editor styles for FSE editor
 *
 * @return void
 */
function vlna_a_laska_editor_style(): void
{
	$path = vlna_theme_path('assets/css/editor-style.css');
	if (! is_readable($path)) {
		return;
	}

	$ver = filemtime($path) ?: wp_hash('editor-style');
	wp_enqueue_style(
		'vlna-a-laska-editor-style',
		vlna_theme_uri('assets/css/editor-style.css'),
		[],
		$ver
	);
}

add_action('enqueue_block_editor_assets', 'vlna_a_laska_editor_style');

/**
 * Enqueue block assets with FSE support
 *
 * @return void
 */
function vlna_a_laska_block_assets(): void
{
	$theme = wp_get_theme();
	$version = $theme->get('Version') ?: wp_hash(wp_json_encode($theme->get_headers()));

	$assets = [
		'blocks' => vlna_theme_path('assets/css/blocks.css'),
		'header_blocks' => vlna_theme_path('assets/css/blocks-header.css'),
		'header_sticky' => vlna_theme_path('assets/js/header-sticky.js'),
	];

	// ╨С╨╗╨╛╨║╨╕ ╤Б╤В╨╕╨╗╨╕
	if (is_readable($assets['blocks'])) {
		$ver = filemtime($assets['blocks']) ?: $version;
		wp_register_style('vlna-a-laska-blocks-style', vlna_theme_uri('assets/css/blocks.css'), [], $ver);
		wp_enqueue_style('vlna-a-laska-blocks-style');
	}

	// ╨Ч╨░╨│╨╛╨╗╨╛╨▓╨╛╨║ ╨▒╨╗╨╛╨║╨╕
	if (is_readable($assets['header_blocks'])) {
		$ver = filemtime($assets['header_blocks']) ?: $version;
		wp_register_style(
			'vlna-a-laska-header-blocks',
			vlna_theme_uri('assets/css/blocks-header.css'),
			['vlna-a-laska-blocks-style'],
			$ver
		);
		wp_enqueue_style('vlna-a-laska-header-blocks');
	}

	// Sticky header ╤Б╨║╤А╨╕╨┐╤В
	if (is_readable($assets['header_sticky'])) {
		$ver = filemtime($assets['header_sticky']) ?: $version;
		wp_register_script(
			'vlna-a-laska-header-sticky',
			vlna_theme_uri('assets/js/header-sticky.js'),
			[],
			$ver,
			true
		);
		wp_enqueue_script('vlna-a-laska-header-sticky');
		wp_script_add_data('vlna-a-laska-header-sticky', 'defer', true);
	}
}

add_action('enqueue_block_assets', 'vlna_a_laska_block_assets');

/**
 * Plugin compatibility: skip redirects after plugin activation
 *
 * @return void
 *
 * @since 1.0.1
 */
function vlna_a_laska_plugin_compat(): void
{
	add_filter('uagb_enable_redirect_activation', static fn(): bool => false);
	add_filter('woocommerce_enable_setup_wizard', static fn(): bool => false);
	// WP 6.9: ╨Ю╤В╨║╨╗╤О╤З╨░╨╡╨╝ ╤Г╤Б╤В╨░╤А╨╡╨▓╤И╨╕╨╡ ╨┐╤А╨╡╨┤╤Г╨┐╤А╨╡╨╢╨┤╨╡╨╜╨╕╤П
	add_filter('wp_kses_allowed_html', static fn(array $tags): array => $tags, 10);
}

add_action('init', 'vlna_a_laska_plugin_compat');

/**
 * Skip Elementor redirect on admin_init
 *
 * @return void
 *
 * @since 1.0.1
 */
add_action(
	'admin_init',
	static function (): void {
		if (! did_action('elementor/loaded') || ! class_exists('\\Elementor\\Plugin')) {
			return;
		}

		$elementor = \Elementor\Plugin::instance();
		if (! isset($elementor->admin)) {
			return;
		}
		// Nothing to do for Elementor here; function reserved for future tweaks.
	}
);

/**
 * Set WooCommerce email "from" name and address from theme mods.
 *
 * For FSE themes in WP 6.9+, settings are commonly stored in theme_mods.
 * @since 1.0.3
 */
function vlna_a_laska_woocommerce_email(): void
{
	if (! did_action('woocommerce_init')) {
		return;
	}

	$email_name = (string) get_theme_mod('woocommerce_email_from_name', 'V├б┼б Team vlnaalaska.cz');
	$email_address = (string) get_theme_mod('woocommerce_email_from_address', 'info@vlnaalaska.cz');

	add_filter('woocommerce_email_from_name', static fn($name) => $email_name);
	add_filter('woocommerce_email_from_address', static fn($addr) => $email_address);
}
add_action('init', 'vlna_a_laska_woocommerce_email');

/**
 * Helper function to get/set WooCommerce email settings
 *
 * @param string $setting The setting name ('name' or 'address').
 * @param string|null $value The value to set (optional).
 * @return string The setting value.
 * @since 1.0.3
 */
function vlna_a_laska_get_wc_email_setting(string $setting, ?string $value = null): string
{
	$defaults = [
		'name' => 'V├б┼б team VlnaAL├бska.cz',
		'address' => 'info@vlnaalaska.cz',
	];

	$key = 'woocommerce_email_from_' . $setting;
	$default = $defaults[$setting] ?? '';

	if ($value !== null) {
		set_theme_mod($key, sanitize_text_field($value));
	}

	return (string) get_theme_mod($key, $default);
}

/**
 * Hide "Home Link" block on front page (FSE-compatible).
 *
 * @since 1.0.3
 */
add_filter(
	'render_block',
	function (string $content, array $block): string {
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
	},
	10,
	2
);

/**
 * Optimize `custom-logo` image attributes to reduce unnecessary srcset/sizes weight.
 *
 * - Applies only on the front-end.
 * - Sets a conservative `sizes` value if not present and prefers eager loading for visible logos.
 *
 * @since 1.0.5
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
	}

	return $attr;
}, 10, 3);

/**
 * Enable inline block styles to avoid loading separate core block CSS files.
 *
 * ╨Я╨╗╤О╤Б╤Л: ╤Б╤Г╤Й╨╡╤Б╤В╨▓╨╡╨╜╨╜╨╛ ╨╝╨╡╨╜╤М╤И╨╡ CSS-╨╖╨░╨┐╤А╨╛╤Б╨╛╨▓ (╨╗╤Г╤З╤И╨╡ FCP/LCP).
 * ╨Ь╨╕╨╜╤Г╤Б╤Л: ╤З╤Г╤В╤М ╨▒╨╛╨╗╤М╤И╨╡ HTML (╨╕╨╜╨╗╨░╨╣╨╜-╤Б╤В╨╕╨╗╨╕).
 *
 * @since 1.0.5
 */
add_filter('should_load_separate_core_block_assets', '__return_false');

/**
 * Performance: defer local scripts and delay heavy 3rd-party scripts.
 *
 * - Adds `defer` to theme-local scripts automatically.
 * - Marks known heavy 3rd-party scripts (ads, gtm, stripe) with `data-delay-load`.
 * - Injects a small loader in the footer to load those delayed scripts using
 *   `requestIdleCallback` or on first user interaction / window.load.
 *
 * @since 1.0.6
 */
add_filter('script_loader_tag', static function (string $tag, string $handle, string $src): string {
	// Do not modify admin area scripts
	if (is_admin()) {
		return $tag;
	}

	// Normalize URIs
	$theme_uri = rtrim(VLNA_THEME_URI, '/');

	// If script is served from this theme -> add defer (non-blocking)
	if (str_starts_with($src, $theme_uri)) {
		// add defer if not present
		if (! str_contains($tag, ' defer')) {
			$tag = str_replace('<script', '<script defer', $tag);
		}

		return $tag;
	}

	// For heavy 3rd-party hosts, mark for delayed load (loader will pick them up)
	$delay_hosts = [
		'pagead2.googlesyndication.com',
		'googlesyndication.com',
		'google-analytics.com',
		'googletagmanager.com',
		'js.stripe.com',
		'adsbygoogle.js',
	];

	foreach ($delay_hosts as $host) {
		if (str_contains($src, $host)) {
			// add data-delay-load attribute and keep tag inert by changing type
			if (! str_contains($tag, 'data-delay-load')) {
				// change type to text/plain to prevent immediate execution
				$tag = preg_replace('/<script(\s+)/', '<script type="text/plain" data-delay-load="1" $1', $tag, 1);
			}
			return $tag;
		}
	}

	return $tag;
}, 10, 3);

/**
 * Footer loader: finds scripts with `data-delay-load` and injects them later.
 * Uses requestIdleCallback when available, falls back to load/interaction.
 */
add_action('wp_footer', static function (): void {
	if (is_admin()) {
		return;
	}

	echo "\n";
?>
	<script id="vlna-delay-loader">
		(function() {
			var scripts = Array.prototype.slice.call(document.querySelectorAll('script[type="text/plain"][data-delay-load]'));
			if (!scripts.length) return;

			function loadEl(el) {
				try {
					var s = document.createElement('script');
					// copy attributes except data-delay-load and type
					for (var i = 0; i < el.attributes.length; i++) {
						var a = el.attributes[i];
						if (a.name === 'data-delay-load' || a.name === 'type') continue;
						s.setAttribute(a.name, a.value);
					}
					if (el.src) s.src = el.src;
					document.head.appendChild(s);
					el.parentNode && el.parentNode.removeChild(el);
				} catch (e) {}
			}

			function loadAll() {
				scripts.forEach(loadEl);
			}
			if ('requestIdleCallback' in window) {
				requestIdleCallback(loadAll, {
					timeout: 2000
				});
			} else {
				window.addEventListener('load', loadAll);
				document.addEventListener('DOMContentLoaded', loadAll);
				document.addEventListener('scroll', loadAll, {
					once: true
				});
				document.addEventListener('mousemove', loadAll, {
					once: true
				});
				document.addEventListener('touchstart', loadAll, {
					once: true
				});
			}
		})();
	</script>
<?php
}, 999);

/**
 * Preload critical fonts and LCP/logo image early in the head.
 * - Preloads local Poppins WOFF2 files if present
 * - Preloads theme `custom_logo` attachment if available
 * - Optional theme_mod 'lcp_image' can be set to force preload of main LCP image
 *
 * @since 1.0.6
 */
add_action('wp_head', static function (): void {
	if (is_admin()) {
		return;
	}

	// Preload local Poppins WOFF2 fonts
	$fonts = [
		'assets/fonts/poppins/poppins-semibold.woff2',
		'assets/fonts/poppins/poppins-medium.woff2',
		'assets/fonts/poppins/poppins-regular.woff2',
	];

	foreach ($fonts as $f) {
		$path = vlna_theme_path($f);
		if (is_readable($path)) {
			$url = vlna_theme_uri($f);
			printf('<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>\n', esc_url($url));
		}
	}

	// Preload custom logo if set
	$logo_id = (int) get_theme_mod('custom_logo');
	if ($logo_id) {
		$src = wp_get_attachment_image_src($logo_id, 'full');
		if (! empty($src[0])) {
			printf('<link rel="preload" as="image" href="%s">\n', esc_url($src[0]));
		}
	}

	// Optional: preload a theme_mod 'lcp_image' if theme sets it (full URL expected)
	$lcp = trim((string) get_theme_mod('lcp_image', ''));
	if ($lcp !== '') {
		printf('<link rel="preload" as="image" href="%s">\n', esc_url($lcp));
	}
}, 1);

/**
 * Enhance image attributes: keep previous logo optimization and also add width/height
 * and fetchpriority for LCP/logo images when attachment metadata is available.
 *
 * @since 1.0.6
 */
add_filter('wp_get_attachment_image_attributes', static function (array $attr, $attachment = null, $size = null): array {
	if (is_admin()) {
		return $attr;
	}

	$class = (string) ($attr['class'] ?? '');
	// If it's a custom-logo, ensure conservative sizes and eager loading
	if ($class !== '' && str_contains($class, 'custom-logo')) {
		if (empty($attr['sizes'])) {
			$attr['sizes'] = '90px';
		}
		if (empty($attr['loading'])) {
			$attr['loading'] = 'eager';
		}
		// attempt to fill width/height
		if ($attachment) {
			$img = wp_get_attachment_image_src($attachment, is_string($size) ? $size : 'full');
			if (! empty($img[1]) && ! empty($img[2])) {
				$attr['width'] = (int) $img[1];
				$attr['height'] = (int) $img[2];
			}
		}
		// hint browser that logo is important
		$attr['fetchpriority'] = 'high';
		return $attr;
	}

	// For other images, if attachment ID provided and width/height missing, add them
	if ($attachment && (empty($attr['width']) || empty($attr['height']))) {
		$img = wp_get_attachment_image_src($attachment, is_string($size) ? $size : 'full');
		if (! empty($img[1]) && ! empty($img[2])) {
			$attr['width'] = (int) $img[1];
			$attr['height'] = (int) $img[2];
		}
	}

	return $attr;
}, 11, 3);
