<?php

/**
 * Block Styles registration for Vlna a Laska (WP 6.9+ optimized)
 *
 * @link https://developer.wordpress.org/reference/functions/register_block_style/
 * @package Vlna a laska
 * @since 1.0.1
 * @changed 1.0.6 JSON-driven registration of block styles (styles/block-styles)
 */

declare(strict_types=1);

/**
 * Register block styles for theme blocks
 *
 * Uses readonly properties and named arguments for PHP 8.4 optimization
 *
 * @return void
 *
 * @since 1.0.1
 * @changed 1.0.6 Now loads styles from styles/block-styles/*.json; PHP fallback removed
 */
function vlna_a_laska_register_block_styles(): void
{
	if (! function_exists('register_block_style')) {
		return;
	}

	// Prefer block-style JSON files from theme: styles/block-styles/*.json
	$json_dir = vlna_theme_path('styles/block-styles');
	$loaded = false;

	if (is_dir($json_dir)) {
		$files = glob($json_dir . '/*.json');
		if ($files) {
			foreach ($files as $file) {
				$content = file_get_contents($file);
				if (! $content) {
					continue;
				}
				$data = json_decode($content, true);
				if (! is_array($data) || empty($data['block']) || empty($data['styles'])) {
					continue;
				}
				$block = (string) $data['block'];
				foreach ($data['styles'] as $s) {
					if (empty($s['name']) || empty($s['label'])) {
						continue;
					}
					register_block_style($block, ['name' => (string) $s['name'], 'label' => (string) $s['label']]);
				}
				$loaded = true;
			}
		}
	}

	// Only JSON-driven registration is used; if no JSON files present, do nothing.
}

add_action('init', 'vlna_a_laska_register_block_styles');
