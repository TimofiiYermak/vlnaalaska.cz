<?php

/**
 * Тесты совместимости для PHP 8.4, WordPress 6.9 и FSE
 *
 * Используйте этот файл для проверки совместимости вашего сайта
 *
 * Место: wp-content/plugins/ или wp-content/mu-plugins/
 * Использование: Посетите wp-admin/admin.php?page=compatibility-check
 *
 * @package Vlna a Laska
 * @since 1.0.4
 */

declare(strict_types=1);

/**
 * Класс для проверки совместимости
 */
class Vlna_Compatibility_Check
{
    /**
     * Минимальная версия PHP
     */
    private const MIN_PHP_VERSION = '8.4.0';

    /**
     * Минимальная версия WordPress
     */
    private const MIN_WP_VERSION = '6.9.0';

    /**
     * Минимальная версия WooCommerce
     */
    private const MIN_WC_VERSION = '8.0.0';

    /**
     * Результаты проверок
     *
     * @var array<string, bool|string>
     */
    private array $checks = [];

    /**
     * Запустить все проверки
     *
     * @return array<string, bool|string> Результаты проверок
     */
    public function run_all_checks(): array
    {
        $this->check_php_version();
        $this->check_wordpress_version();
        $this->check_theme_compatibility();
        $this->check_required_extensions();
        $this->check_memory_limit();
        $this->check_block_editor();
        $this->check_rest_api();
        $this->check_woocommerce_version();
        $this->check_custom_theme_functions();
        $this->check_file_permissions();

        return $this->checks;
    }

    /**
     * Проверка версии PHP
     *
     * @return void
     */
    private function check_php_version(): void
    {
        $php_version = PHP_VERSION;
        $is_compatible = version_compare($php_version, self::MIN_PHP_VERSION, '>=');

        $this->checks['php_version'] = [
            'passed' => $is_compatible,
            'current' => $php_version,
            'required' => self::MIN_PHP_VERSION,
            'message' => $is_compatible ? "✓ PHP {$php_version}" : "✗ PHP {$php_version} (требуется {self::MIN_PHP_VERSION}+)",
        ];
    }

    /**
     * Проверка версии WordPress
     *
     * @return void
     */
    private function check_wordpress_version(): void
    {
        global $wp_version;
        $is_compatible = version_compare($wp_version, self::MIN_WP_VERSION, '>=');

        $this->checks['wordpress_version'] = [
            'passed' => $is_compatible,
            'current' => $wp_version,
            'required' => self::MIN_WP_VERSION,
            'message' => $is_compatible ? "✓ WordPress {$wp_version}" : "✗ WordPress {$wp_version} (требуется {self::MIN_WP_VERSION}+)",
        ];
    }

    /**
     * Проверка совместимости темы
     *
     * @return void
     */
    private function check_theme_compatibility(): void
    {
        $theme = wp_get_theme();
        $is_block_theme = wp_is_block_theme();
        $has_theme_json = file_exists(vlna_theme_path('theme.json'));

        $this->checks['theme_compatibility'] = [
            'passed' => $is_block_theme && $has_theme_json,
            'is_block_theme' => $is_block_theme,
            'has_theme_json' => $has_theme_json,
            'theme_name' => $theme->get('Name'),
            'message' => $is_block_theme ? "✓ FSE тема активна" : "✗ FSE тема не активна",
        ];
    }

    /**
     * Проверка необходимых расширений PHP
     *
     * @return void
     */
    private function check_required_extensions(): void
    {
        $required_extensions = ['json', 'mbstring', 'curl', 'gd'];
        $missing_extensions = [];

        foreach ($required_extensions as $extension) {
            if (! extension_loaded($extension)) {
                $missing_extensions[] = $extension;
            }
        }

        $this->checks['required_extensions'] = [
            'passed' => empty($missing_extensions),
            'missing' => $missing_extensions,
            'message' => empty($missing_extensions) ? "✓ Все расширения установлены" : "✗ Отсутствуют: " . implode(', ', $missing_extensions),
        ];
    }

    /**
     * Проверка лимита памяти
     *
     * @return void
     */
    private function check_memory_limit(): void
    {
        $memory_limit = wp_convert_hr_to_bytes(WP_MEMORY_LIMIT);
        $min_memory = 128 * 1024 * 1024; // 128 МБ

        $this->checks['memory_limit'] = [
            'passed' => $memory_limit >= $min_memory,
            'current' => size_format($memory_limit),
            'recommended' => size_format($min_memory),
            'message' => $memory_limit >= $min_memory ? "✓ Достаточно памяти" : "⚠ Мало памяти (требуется минимум 128 МБ)",
        ];
    }

    /**
     * Проверка блок-редактора
     *
     * @return void
     */
    private function check_block_editor(): void
    {
        $gutenberg_active = function_exists('gutenberg_get_sidebar_position');
        $block_editor_available = use_block_editor_for_post_type('post');

        $this->checks['block_editor'] = [
            'passed' => $block_editor_available,
            'gutenberg_active' => $gutenberg_active,
            'message' => $block_editor_available ? "✓ Блок-редактор активен" : "⚠ Блок-редактор может быть отключен",
        ];
    }

    /**
     * Проверка REST API
     *
     * @return void
     */
    private function check_rest_api(): void
    {
        $rest_enabled = rest_apis_enabled();

        $this->checks['rest_api'] = [
            'passed' => $rest_enabled,
            'message' => $rest_enabled ? "✓ REST API включен" : "⚠ REST API отключен",
        ];
    }

    /**
     * Проверка версии WooCommerce
     *
     * @return void
     */
    private function check_woocommerce_version(): void
    {
        if (! defined('WC_VERSION')) {
            $this->checks['woocommerce_version'] = [
                'passed' => true,
                'installed' => false,
                'message' => "⚠ WooCommerce не установлен (опционально)",
            ];
            return;
        }

        $is_compatible = version_compare(WC_VERSION, self::MIN_WC_VERSION, '>=');

        $this->checks['woocommerce_version'] = [
            'passed' => $is_compatible,
            'current' => WC_VERSION,
            'required' => self::MIN_WC_VERSION,
            'message' => $is_compatible ? "✓ WooCommerce " . WC_VERSION : "✗ WooCommerce " . WC_VERSION . " (требуется {self::MIN_WC_VERSION}+)",
        ];
    }

    /**
     * Проверка кастомных функций темы
     *
     * @return void
     */
    private function check_custom_theme_functions(): void
    {
        $functions = [
            'vlna_a_laska_setup',
            'vlna_a_laska_scripts',
            'vlna_a_laska_includes',
            'vlna_a_laska_block_assets',
        ];

        $missing = [];
        foreach ($functions as $func) {
            if (! function_exists($func)) {
                $missing[] = $func;
            }
        }

        $this->checks['theme_functions'] = [
            'passed' => empty($missing),
            'missing' => $missing,
            'message' => empty($missing) ? "✓ Все функции темы загружены" : "✗ Отсутствуют функции: " . implode(', ', $missing),
        ];
    }

    /**
     * Проверка прав доступа к файлам
     *
     * @return void
     */
    private function check_file_permissions(): void
    {
        $important_dirs = [
            VLNA_THEME_DIR,
            vlna_theme_path('assets'),
            vlna_theme_path('inc'),
            vlna_theme_path('patterns'),
            vlna_theme_path('parts'),
        ];

        $unreadable = [];
        foreach ($important_dirs as $dir) {
            if (! is_readable($dir)) {
                $unreadable[] = $dir;
            }
        }

        $this->checks['file_permissions'] = [
            'passed' => empty($unreadable),
            'unreadable' => $unreadable,
            'message' => empty($unreadable) ? "✓ Права доступа к файлам корректны" : "✗ Некоторые файлы недоступны для чтения",
        ];
    }

    /**
     * Получить результат в HTML формате
     *
     * @return string HTML результат
     */
    public function get_html_report(): string
    {
        $checks = $this->run_all_checks();
        $html = '<div class="vlna-compatibility-report">';
        $html .= '<h2>Отчет о совместимости темы Vlna a Laska</h2>';
        $html .= '<table border="1" cellpadding="10" cellspacing="0" style="width: 100%; border-collapse: collapse;">';
        $html .= '<tr style="background-color: #f1f1f1;"><th>Проверка</th><th>Статус</th><th>Детали</th></tr>';

        foreach ($checks as $check_name => $check_result) {
            $status = isset($check_result['passed']) && $check_result['passed'] ? '✓ OK' : '✗ ОШИБКА';
            $status_color = isset($check_result['passed']) && $check_result['passed'] ? '#90EE90' : '#FFB6C6';

            $message = $check_result['message'] ?? '';

            $html .= sprintf(
                '<tr><td>%s</td><td style="background-color: %s;">%s</td><td>%s</td></tr>',
                esc_html($check_name),
                esc_attr($status_color),
                esc_html($status),
                esc_html($message)
            );
        }

        $html .= '</table>';
        $html .= '</div>';

        return $html;
    }

    /**
     * Получить результат в JSON формате
     *
     * @return string JSON результат
     */
    public function get_json_report(): string
    {
        $checks = $this->run_all_checks();
        return wp_json_encode($checks);
    }
}

// Интеграция с WordPress

if (is_admin() && current_user_can('manage_options')) {
    add_action(
        'admin_init',
        static function (): void {
            if (! isset($_GET['page']) || $_GET['page'] !== 'compatibility-check') {
                return;
            }

            $checker = new Vlna_Compatibility_Check();
            $report = $checker->get_html_report();

            // Вывести отчет
            wp_die(
                wp_kses_post($report),
                'Vlna a Laska - Проверка совместимости'
            );
        }
    );
}

// Добавить ссылку в админку
if (is_admin()) {
    add_action(
        'admin_menu',
        static function (): void {
            add_submenu_page(
                'themes.php',
                'Проверка совместимости',
                'Проверка совместимости',
                'manage_options',
                'compatibility-check',
                static function (): void {
                    $checker = new Vlna_Compatibility_Check();
                    echo wp_kses_post($checker->get_html_report());
                }
            );
        }
    );
}

// Функция для быстрой проверки
function vlna_check_compatibility(): array
{
    $checker = new Vlna_Compatibility_Check();
    return $checker->run_all_checks();
}
