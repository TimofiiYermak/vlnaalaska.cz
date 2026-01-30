<?php

/**
 * Token config (contract) — перечислите только те слаги, которые тема использует.
 */

declare(strict_types=1);

if (! defined('ABSPATH')) {
    exit;
}

/**
 * Return token config used by the theme.
 * @return array<string,array<int,string>>
 */
function vlna_a_laska_get_token_config(): array
{
    $default = [
        'font-size' => ['xs', 'sm', 'md', 'lg', 'xl'],
        'color'     => ['primary', 'secondary', 'muted'],
        'spacing'   => ['xs', 'sm', 'md', 'lg'],
    ];

    return (array) apply_filters('vlna_a_laska_token_config', $default);
}
