<?php

/**
 * Fonts preload helpers (module)
 * Loaded by `vlna_a_laska_includes()`.
 */

declare(strict_types=1);

// Placeholder module — font helpers currently live in `functions.php`.
// Future refactor will move `vlna_a_laska_preload_fonts()` and helpers here.

if (! function_exists('vlna_a_laska_fonts_module_loaded')) {
    function vlna_a_laska_fonts_module_loaded(): void
    {
        // no-op
    }

    if (! function_exists('vlna_a_laska_load_theme_json')) {
        function vlna_a_laska_load_theme_json(): ?array
        {
            static $cache = null;
            if ($cache !== null) {
                return $cache;
            }
            $theme_json = vlna_theme_path('theme.json');
            if (! is_readable($theme_json)) {
                $cache = null;
                return null;
            }
            $decoded = json_decode((string) file_get_contents($theme_json), true);
            if (! is_array($decoded)) {
                $cache = null;
                return null;
            }
            $cache = $decoded;
            return $cache;
        }
    }

    if (! function_exists('vlna_a_laska_extract_font_sources_from_theme_json')) {
        function vlna_a_laska_extract_font_sources_from_theme_json(): array
        {
            $fonts = [];
            $decoded = vlna_a_laska_load_theme_json();
            if (! is_array($decoded)) {
                return $fonts;
            }
            $families = $decoded['settings']['typography']['fontFamilies'] ?? null;
            if (! is_array($families)) {
                return $fonts;
            }
            foreach ($families as $family) {
                $fontFace = $family['fontFace'] ?? null;
                if (! is_array($fontFace)) {
                    continue;
                }
                foreach ($fontFace as $face) {
                    $srcs = $face['src'] ?? [];
                    if (! is_array($srcs)) {
                        continue;
                    }
                    foreach ($srcs as $s) {
                        if (! is_string($s)) {
                            continue;
                        }
                        if (str_starts_with($s, 'file:')) {
                            $s = substr($s, 5);
                        }
                        $s = ltrim($s, './');
                        if (str_contains($s, '.woff') || str_contains($s, '.woff2') || str_starts_with($s, 'http://') || str_starts_with($s, 'https://')) {
                            $fonts[] = $s;
                        }
                    }
                }
                if (! empty($fonts)) {
                    break;
                }
            }
            return $fonts;
        }
    }

    if (! function_exists('vlna_a_laska_print_preload_font')) {
        function vlna_a_laska_print_preload_font(string $f): void
        {
            $url = '';
            $file_path = vlna_theme_path($f);
            if (is_readable($file_path)) {
                $url = vlna_theme_uri($f);
            } elseif (str_starts_with($f, 'http://') || str_starts_with($f, 'https://')) {
                $url = $f;
            } else {
                return;
            }
            printf('<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>', esc_url($url));
        }
    }

    if (! function_exists('vlna_a_laska_preload_fonts')) {
        function vlna_a_laska_preload_fonts(): void
        {
            if (vlna_a_laska_is_admin_area()) {
                return;
            }

            $fonts = vlna_a_laska_extract_font_sources_from_theme_json();

            if (empty($fonts)) {
                $fonts = [
                    'assets/fonts/poppins/poppins-semibold.woff2',
                    'assets/fonts/poppins/poppins-medium.woff2',
                    'assets/fonts/poppins/poppins-regular.woff2',
                ];
            }

            foreach ($fonts as $f) {
                vlna_a_laska_print_preload_font($f);
            }

            $logo_id = (int) get_theme_mod('custom_logo');
            if ($logo_id) {
                $src = wp_get_attachment_image_src($logo_id, 'full');
                if (! empty($src[0])) {
                    printf('<link rel="preload" as="image" href="%s">', esc_url($src[0]));
                }
            }

            $lcp = trim((string) get_theme_mod('lcp_image', ''));
            if ($lcp !== '') {
                printf('<link rel="preload" as="image" href="%s">', esc_url($lcp));
            }
        }
        add_action('wp_head', 'vlna_a_laska_preload_fonts', 1);
    }
}
