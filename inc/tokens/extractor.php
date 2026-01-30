<?php

/**
 * Token extractor and normalizer.
 */

declare(strict_types=1);

if (! defined('ABSPATH')) {
    exit;
}

/**
 * Extract raw token lists from WP global settings (preferred) with safe fallback.
 * @return array<string,array>
 */
function vlna_a_laska_get_theme_tokens(): array
{
    // Prefer WP API when available
    if (function_exists('wp_get_global_settings')) {
        $settings = (array) wp_get_global_settings();
    } else {
        $settings = (array) (vlna_a_laska_load_theme_json() ?: []);
        if (isset($settings['settings']) && is_array($settings['settings'])) {
            $settings = $settings['settings'];
        }
    }

    $font_sizes = $settings['typography']['fontSizes'] ?? [];
    $colors = $settings['color']['palette'] ?? [];
    $spacing = $settings['spacing']['spacingSizes'] ?? [];

    return [
        'font-size' => is_array($font_sizes) ? $font_sizes : [],
        'color'     => is_array($colors) ? $colors : [],
        'spacing'   => is_array($spacing) ? $spacing : [],
    ];
}


/**
 * Normalize raw tokens to unified internal format.
 * Returns array of items: ['type'=>'font-size','slug'=>'md','value'=>'16px','css'=>'--wp--preset--font-size--md']
 * @return array<int,array<string,string>>
 */
function vlna_a_laska_normalize_tokens(): array
{
    static $cache = null;
    if ($cache !== null) {
        return $cache;
    }

    $raw = vlna_a_laska_get_theme_tokens();
    $config = vlna_a_laska_get_token_config();

    $normalized = [];

    foreach ($raw as $type => $items) {
        if (! isset($config[$type]) || ! is_array($items)) {
            continue;
        }

        foreach ($items as $item) {
            if (! is_array($item)) {
                continue;
            }

            $slug = $item['slug'] ?? ($item['name'] ?? null);
            if (! $slug || ! in_array($slug, $config[$type], true)) {
                continue;
            }

            // Value can be under 'size', 'value', 'color'
            $value = $item['size'] ?? $item['value'] ?? $item['color'] ?? null;
            if (! $value) {
                continue;
            }

            $css = sprintf('--wp--preset--%s--%s', $type, $slug);

            $normalized[] = [
                'type'  => $type,
                'slug'  => $slug,
                'value' => $value,
                'css'   => $css,
            ];
        }
    }

    /** Allow theme/plugins to adjust normalized tokens */
    $cache = (array) apply_filters('vlna_a_laska_normalize_tokens', $normalized);
    return $cache;
}
