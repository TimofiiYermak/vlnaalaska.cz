<?php
<?php
/**
 * Assets manifest and registration helpers (module)
 * Loaded by `vlna_a_laska_includes()`.
 *
 * This file contains the centralized manifest and the registration/enqueue
 * helpers moved from `functions.php` to keep responsibilities separated.
 */

declare(strict_types=1);

if (! function_exists('vlna_a_laska_get_assets')) {
    function vlna_a_laska_get_assets(): array
    {
        $default_assets = [
            'styles' => [
                ['handle' => 'modern-normalize', 'file' => '/assets/css/modern-normalize.min.css', 'deps' => [], 'load' => 'preload'],
                ['handle' => 'vlna-a-laska-theme-style', 'file' => '/assets/css/theme-style.css', 'deps' => ['modern-normalize'], 'load' => 'preload'],
                ['handle' => 'vlna-a-laska-animate-css', 'file' => '/assets/css/animate.css', 'deps' => [], 'load' => 'onload'],
            ],
            'scripts' => [
                ['handle' => 'vlna-a-laska-animate', 'file' => '/assets/js/animate.js', 'deps' => [], 'args' => ['in_footer' => true, 'strategy' => 'defer']],
            ],
            'editor' => [
                ['handle' => 'vlna-a-laska-editor-style', 'file' => '/assets/css/editor-style.css', 'deps' => [], 'load' => 'normal'],
            ],
            'blocks' => [
                ['handle' => 'vlna-a-laska-blocks-style', 'file' => '/assets/css/blocks.css', 'deps' => ['wp-block-library', 'global-styles'], 'load' => 'normal'],
                ['handle' => 'vlna-a-laska-header-blocks', 'file' => '/assets/css/block-styles/blocks-header.css', 'deps' => ['vlna-a-laska-blocks-style'], 'load' => 'normal'],
                ['handle' => 'vlna-a-laska-paragraf-blocks', 'file' => '/assets/css/block-styles/blocks-paragraf.css', 'deps' => ['vlna-a-laska-blocks-style'], 'load' => 'normal'],
                ['handle' => 'vlna-a-laska-footer-blocks', 'file' => '/assets/css/block-styles/blocks-footer.css', 'deps' => ['vlna-a-laska-blocks-style'], 'load' => 'normal'],
                ['handle' => 'uagb-buttons', 'file' => '/assets/css/block-styles/uagb-buttons.css', 'deps' => ['vlna-a-laska-blocks-style'], 'load' => 'normal'],
                ['handle' => 'uagb-container', 'file' => '/assets/css/block-styles/uagb-container.css', 'deps' => ['vlna-a-laska-blocks-style'], 'load' => 'normal'],
                ['handle' => 'uagb-icon-list', 'file' => '/assets/css/block-styles/uagb-icon-list.css', 'deps' => ['vlna-a-laska-blocks-style'], 'load' => 'normal'],
                ['handle' => 'uagb-advanced-heading', 'file' => '/assets/css/block-styles/uagb-advanced-heading.css', 'deps' => ['vlna-a-laska-blocks-style'], 'load' => 'normal'],
                ['handle' => 'sidebar-general', 'file' => '/assets/css/block-styles/sidebar-general.css', 'deps' => ['vlna-a-laska-blocks-style'], 'load' => 'normal'],
                ['handle' => 'sidebar-typography', 'file' => '/assets/css/block-styles/sidebar-typography.css', 'deps' => ['vlna-a-laska-blocks-style'], 'load' => 'normal'],
                ['handle' => 'sidebar-nav-links', 'file' => '/assets/css/block-styles/sidebar-nav-links.css', 'deps' => ['vlna-a-laska-blocks-style'], 'load' => 'normal'],
                ['handle' => 'sidebar-search', 'file' => '/assets/css/block-styles/sidebar-search.css', 'deps' => ['vlna-a-laska-blocks-style'], 'load' => 'normal'],
                ['handle' => 'sidebar-products', 'file' => '/assets/css/block-styles/sidebar-products.css', 'deps' => ['vlna-a-laska-blocks-style'], 'load' => 'normal'],
                ['handle' => 'woocommerce-product-collection', 'file' => '/assets/css/block-styles/woocommerce-product-collection.css', 'deps' => ['vlna-a-laska-blocks-style'], 'load' => 'normal'],
                ['handle' => 'home-sections', 'file' => '/assets/css/block-styles/home-sections.css', 'deps' => ['vlna-a-laska-blocks-style'], 'load' => 'normal'],
                ['handle' => 'vlna-a-laska-sure-forms', 'file' => '/assets/css/block-styles/sure-forms.css', 'deps' => ['vlna-a-laska-blocks-style'], 'load' => 'normal'],
            ],
        ];

        return (array) apply_filters('vlna_a_laska_assets_manifest', $default_assets);
    }
}

if (! function_exists('vlna_a_laska_register_assets')) {
    function vlna_a_laska_register_assets(): void
    {
        $version = vlna_a_laska_get_theme_version();
        $assets = vlna_a_laska_get_assets();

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
}

if (! function_exists('vlna_a_laska_enqueue_styles')) {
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
}

if (! function_exists('vlna_a_laska_enqueue_scripts')) {
    function vlna_a_laska_enqueue_scripts(): void
    {
        $assets = vlna_a_laska_get_assets();
        $scripts = $assets['scripts'] ?? [];

        foreach ($scripts as $script) {
            $handle = $script['handle'] ?? '';
            if (! $handle) {
                continue;
            }
            vlna_a_laska_enqueue_script_handle($handle);
        }
    }
}

if (! function_exists('vlna_a_laska_enqueue_assets')) {
    function vlna_a_laska_enqueue_assets(): void
    {
        vlna_a_laska_enqueue_styles();
        vlna_a_laska_enqueue_scripts();
    }
    add_action('wp_enqueue_scripts', 'vlna_a_laska_enqueue_assets', 10);
}

if (! function_exists('vlna_a_laska_editor_style')) {
    function vlna_a_laska_editor_style(): void
    {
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
}

if (! function_exists('vlna_a_laska_block_assets')) {
    function vlna_a_laska_block_assets(): void
    {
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
}

if (! function_exists('vlna_a_laska_get_theme_version')) {
    function vlna_a_laska_get_theme_version(): string
    {
        static $ver = null;
        if ($ver !== null) {
            return $ver;
        }
        if (function_exists('wp_get_theme')) {
            $theme = wp_get_theme();
            $ver = (string) ($theme->get('Version') ?: wp_hash(wp_json_encode(method_exists($theme, 'get_headers') ? $theme->get_headers() : $theme)));
        } else {
            $ver = '1.0.0';
        }
        return $ver;
    }
}

if (! function_exists('vlna_a_laska_log')) {
    function vlna_a_laska_log(string $msg): void
    {
        if (defined('WP_DEBUG') && WP_DEBUG) {
            error_log(sprintf('vlna_a_laska: %s', $msg));
        }
    }
}

if (! function_exists('vlna_a_laska_resolve_asset')) {
    function vlna_a_laska_resolve_asset(?string $file, string $fallback_version): ?array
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
}

if (! function_exists('vlna_a_laska_prepare_manifest_asset')) {
    function vlna_a_laska_prepare_manifest_asset(array $item, string $fallback_version): ?array
    {
        $file = $item['file'] ?? '';
        if ($file) {
            $info = vlna_a_laska_resolve_asset($file, $fallback_version);
            if ($info === null) {
                return null;
            }
            return ['src' => $info['src'], 'ver' => $info['ver']];
        }
        return ['src' => '', 'ver' => $fallback_version];
    }
}

if (! function_exists('vlna_a_laska_register_style_from_manifest')) {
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
}

if (! function_exists('vlna_a_laska_register_script_from_manifest')) {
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
        $in_footer = $args['in_footer'] ?? false;
        wp_register_script($handle, $prepared['src'], $item['deps'] ?? [], $prepared['ver'], (bool) $in_footer);
    }
}

if (! function_exists('vlna_a_laska_can_enqueue_style')) {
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
}

if (! function_exists('vlna_a_laska_can_enqueue_script')) {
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
}

if (! function_exists('vlna_a_laska_enqueue_style_with_load')) {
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
}

if (! function_exists('vlna_a_laska_enqueue_script_handle')) {
    function vlna_a_laska_enqueue_script_handle(string $handle): void
    {
        if (! vlna_a_laska_can_enqueue_script($handle)) {
            return;
        }
        wp_enqueue_script($handle);
    }
}
}
