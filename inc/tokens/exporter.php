<?php

/**
 * Token exporter — attaches normalized tokens to a stylesheet handle as inline CSS.
 */

declare(strict_types=1);

if (! defined('ABSPATH')) {
    exit;
}

/**
 * Export tokens into CSS variables attached to `global-styles` (and editor wrapper).
 * Safe: if `global-styles` is not registered, falls back to `vlna-a-laska-blocks-style`.
 */
function vlna_a_laska_export_tokens_to_css(): void
{
    $tokens = vlna_a_laska_normalize_tokens();
    if (empty($tokens)) {
        return;
    }

    $rules = [];
    foreach ($tokens as $t) {
        $rules[] = $t['css'] . ': ' . $t['value'] . ';';
    }
    $css = implode(' ', $rules);

    // Prefer global-styles handle; allow filter to override.
    $preferred = 'global-styles';
    $handle = (string) apply_filters('vlna_a_laska_token_export_handle', $preferred);

    if (! wp_style_is($handle, 'registered')) {
        // Fallback to theme blocks handle registered by the theme
        $handle = 'vlna-a-laska-blocks-style';
        if (! wp_style_is($handle, 'registered')) {
            // Give up: nothing to attach to; this is unlikely but safe.
            return;
        }
    }

    $final = ':root{' . $css . '} .editor-styles-wrapper{' . $css . '}';
    wp_add_inline_style($handle, $final);
}

// Hooks: run after styles registration/enqueue — priority 20 (after global-styles)
add_action('wp_enqueue_scripts', 'vlna_a_laska_export_tokens_to_css', 20);
add_action('enqueue_block_editor_assets', 'vlna_a_laska_export_tokens_to_css', 20);
