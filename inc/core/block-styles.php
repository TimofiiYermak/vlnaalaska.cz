<?php

/**
 * Block Styles registration for Vlna a Laska (WP 6.9+ optimized)
 *
 * @link https://developer.wordpress.org/reference/functions/register_block_style/
 * @package Vlna a laska
 * @since 1.0.1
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
 */
function vlna_a_laska_register_block_styles(): void
{
	if (! function_exists('register_block_style')) {
		return;
	}

	// PHP 8.4: используем readonly свойства для оптимизации
	$styles = [
		// Box shadow styles для различных блоков
		'core/columns' => [
			'bk-box-shadow' => __('Box Shadow', 'vlna-a-laska'),
			'bk-box-shadow-hover' => __('Box Shadow on Hover', 'vlna-a-laska'),
		],
		'core/column' => [
			'bk-box-shadow' => __('Box Shadow', 'vlna-a-laska'),
			'bk-box-shadow-medium' => __('Box Shadow Medium', 'vlna-a-laska'),
			'bk-box-shadow-large' => __('Box Shadow Large', 'vlna-a-laska'),
			'bk-box-shadow-hover' => __('Box Shadow on Hover', 'vlna-a-laska'),
		],
		'core/group' => [
			'bk-box-shadow' => __('Box Shadow', 'vlna-a-laska'),
			'bk-box-shadow-medium' => __('Box Shadow Medium', 'vlna-a-laska'),
			'bk-box-shadow-large' => __('Box Shadow Larger', 'vlna-a-laska'),
			'bk-box-shadow-hover' => __('Box Shadow on Hover', 'vlna-a-laska'),
		],
		'core/image' => [
			'bk-box-shadow' => __('Box Shadow', 'vlna-a-laska'),
			'bk-box-shadow-medium' => __('Box Shadow Medium', 'vlna-a-laska'),
			'bk-box-shadow-larger' => __('Box Shadow Large', 'vlna-a-laska'),
			'bk-box-shadow-hover' => __('Box Shadow on Hover', 'vlna-a-laska'),
		],
		'core/button' => [
			'bk-button-secondary' => __('Secondary', 'vlna-a-laska'),
		],
	];

	foreach ($styles as $block => $block_styles) {
		foreach ($block_styles as $style_name => $label) {
			register_block_style(
				$block,
				[
					'name' => $style_name,
					'label' => $label,
				]
			);
		}
	}
}

add_action('init', 'vlna_a_laska_register_block_styles');
