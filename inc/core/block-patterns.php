<?php

/**
 * Block Patterns registration for Vlna a Laska
 *
 * @package Vlna a laska
 * @since 1.0.1
 */

declare(strict_types=1);

/**
 * Registers pattern categories for Vlna a laska (WP 6.9+ optimized)
 *
 * @return void
 *
 * @since 1.0.1
 */
function vlna_a_laska_register_pattern_category(): void
{
	// Используем null-safe operator (PHP 8.0+) вместо проверок
	$block_pattern_categories = [
		'all' => ['label' => __('Vlna a laska Patterns', 'vlna-a-laska')],
		'home' => ['label' => __('Home', 'vlna-a-laska')],
		'services' => ['label' => __('Services', 'vlna-a-laska')],
		'clients' => ['label' => __('Clients', 'vlna-a-laska')],
		'pricing' => ['label' => __('Pricing', 'vlna-a-laska')],
		'callback' => ['label' => __('Call to Action', 'vlna-a-laska')],
	];

	/**
	 * Filters block pattern categories.
	 *
	 * @param array<string, array<string, string>> $block_pattern_categories The pattern categories.
	 *
	 * @return array<string, array<string, string>>
	 */
	$block_pattern_categories = apply_filters('vlna_a_laska_block_pattern_categories', $block_pattern_categories);

	$registry = WP_Block_Pattern_Categories_Registry::get_instance();

	foreach ($block_pattern_categories as $name => $properties) {
		if (! $registry->is_registered($name)) {
			register_block_pattern_category($name, $properties);
		}
	}
}

add_action('init', 'vlna_a_laska_register_pattern_category', 9);
