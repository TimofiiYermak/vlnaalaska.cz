<?php

/**
 * Token Manager bootstrap — load modular pieces.
 */

declare(strict_types=1);

if (! defined('ABSPATH')) {
    exit;
}

// Load pieces in logical order
vlna_require_if_readable('inc/tokens/config.php');
vlna_require_if_readable('inc/tokens/extractor.php');
vlna_require_if_readable('inc/tokens/exporter.php');
