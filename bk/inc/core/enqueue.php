<?php

/**
 * Enqueue and small runtime filters moved from functions.php
 *
 * Registers lightweight filters and actions related to asset loading
 * and image attribute enhancements.
 *
 * @package Vlna a laska
 * @since 1.0.10
 */

declare(strict_types=1);

// Prevent WP from loading separate core block assets (theme prefers bundled styles).
add_filter('should_load_separate_core_block_assets', '__return_false');

// Preload theme fonts and LCP image. Implementation lives in inc/core/fonts.php
if (function_exists('vlna_a_laska_preload_fonts')) {
    add_action('wp_head', 'vlna_a_laska_preload_fonts', 1);
}

// Enhance image attributes (width/height/fetchpriority)
add_filter('wp_get_attachment_image_attributes', static function (array $attr, $attachment = null, $size = null): array {
    if (function_exists('vlna_a_laska_is_admin_area') && vlna_a_laska_is_admin_area()) {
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
<?php

/**
 * Enqueue and block assets loader (module)
 * Loaded by `vlna_a_laska_includes()`.
 */

declare(strict_types=1);

// Placeholder module — enqueue functions currently live in `functions.php`.
// Future refactor will move `vlna_a_laska_enqueue_assets()` etc. here.

if (! function_exists('vlna_a_laska_enqueue_module_loaded')) {
    function vlna_a_laska_enqueue_module_loaded(): void
    {
        // no-op
    }
}
