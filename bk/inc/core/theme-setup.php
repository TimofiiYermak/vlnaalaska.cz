<?php

/**
 * Theme setup helpers moved from functions.php
 *
 * Contains: init wrapper, plugin compatibility tweaks, customizer hooks,
 * admin audit notices, WooCommerce order statuses and email class registration.
 *
 * @package Vlna a laska
 * @since 1.0.10
 */

declare(strict_types=1);

// Central init wrapper: registers assets and applies plugin compatibility tweaks.
function vlna_a_laska_init(): void
{
    // Plugin compatibility tweaks (kept as a helper, not directly hooked).
    vlna_a_laska_plugin_compat();

    // Register assets centrally. Implementation lives in inc/core/assets.php
    if (function_exists('vlna_a_laska_register_assets')) {
        vlna_a_laska_register_assets();
    }

    // Handle WooCommerce email filters from central init wrapper.
    if (function_exists('vlna_a_laska_woocommerce_email')) {
        vlna_a_laska_woocommerce_email();
    }
}
add_action('init', 'vlna_a_laska_init');


function vlna_a_laska_plugin_compat(): void
{
    add_filter('uagb_enable_redirect_activation', static fn(): bool => false);
    add_filter('woocommerce_enable_setup_wizard', static fn(): bool => false);
}


function vlna_a_laska_woocommerce_email(): void
{
    if (! did_action('woocommerce_init')) {
        return;
    }

    $email_name = (string) get_theme_mod('woocommerce_email_from_name', 'Váš Team vlnaalaska.cz');
    $email_address = (string) get_theme_mod('woocommerce_email_from_address', 'info@vlnaalaska.cz');

    add_filter('woocommerce_email_from_name', static fn($name) => $email_name);
    add_filter('woocommerce_email_from_address', static fn($addr) => $email_address);
}


function vlna_a_laska_get_wc_email_setting(string $setting, ?string $value = null): string
{
    $defaults = [
        'name' => 'Váš team VlnaALáska.cz',
        'address' => 'info@vlnaalaska.cz',
    ];

    $key = 'woocommerce_email_from_' . $setting;
    $default = $defaults[$setting] ?? '';

    if ($value !== null) {
        if (is_admin() && current_user_can('manage_options')) {
            set_theme_mod($key, sanitize_text_field($value));
        }
    }

    return (string) get_theme_mod($key, $default);
}


function vlna_a_laska_customize_register(WP_Customize_Manager $wp_customize): void
{
    $defaults = vlna_a_laska_wc_email_defaults();

    $section_id = 'vlna_a_laska_wc_emails';
    $wp_customize->add_section($section_id, [
        'title' => __('WooCommerce Email Sender', 'vlna-a-laska'),
        'priority' => 160,
        'capability' => 'manage_options',
    ]);

    $wp_customize->add_setting('woocommerce_email_from_name', [
        'default' => $defaults['name'],
        'sanitize_callback' => 'sanitize_text_field',
        'capability' => 'manage_options',
        'transport' => 'refresh',
    ]);
    $wp_customize->add_control('woocommerce_email_from_name', [
        'label' => __('Email sender name', 'vlna-a-laska'),
        'section' => $section_id,
        'type' => 'text',
    ]);

    $wp_customize->add_setting('woocommerce_email_from_address', [
        'default' => $defaults['address'],
        'sanitize_callback' => 'sanitize_text_field',
        'capability' => 'manage_options',
        'transport' => 'refresh',
    ]);
    $wp_customize->add_control('woocommerce_email_from_address', [
        'label' => __('Email sender address', 'vlna-a-laska'),
        'section' => $section_id,
        'type' => 'email',
    ]);
}
add_action('customize_register', 'vlna_a_laska_customize_register');


function vlna_a_laska_admin_audit_wc_email(): void
{
    if (! current_user_can('manage_options')) {
        return;
    }

    $defaults = vlna_a_laska_wc_email_defaults();

    $name = (string) get_theme_mod('woocommerce_email_from_name', $defaults['name']);
    $address = (string) get_theme_mod('woocommerce_email_from_address', $defaults['address']);

    $name_match = $name === $defaults['name'] ? 'default' : 'custom';
    $addr_match = $address === $defaults['address'] ? 'default' : 'custom';

    $customize_link = admin_url('customize.php?autofocus[section]=vlna_a_laska_wc_emails');

    printf(
        '<div class="notice notice-info is-dismissible"><p><strong>Vlna a Láska:</strong> WooCommerce email sender — name: <code>%s</code> (%s), address: <code>%s</code> (%s). <a href="%s">Открыть в Customizer</a></p></div>',
        esc_html($name),
        esc_html($name_match),
        esc_html($address),
        esc_html($addr_match),
        esc_url($customize_link)
    );
}
add_action('admin_notices', 'vlna_a_laska_admin_audit_wc_email');


function vlna_a_laska_hide_home_link(string $content, array $block): string
{
    if (is_admin() || ! is_front_page()) {
        return $content;
    }
    if (($block['blockName'] ?? null) === 'core/home-link') {
        return '';
    }
    return $content;
}
add_filter('render_block', 'vlna_a_laska_hide_home_link', 10, 2);


function vlna_a_laska_register_custom_order_statuses(): void
{
    if (! (did_action('woocommerce_init') || class_exists('WooCommerce'))) {
        return;
    }

    $statuses = [
        'wc-prijato' => __('Přijato', 'vlna-a-laska'),
        'wc-cast-nedostupno' => __('Částečně недostupno', 'vlna-a-laska'),
        'wc-pripravuje-se' => __('Připravuje se', 'vlna-a-laska'),
        'wc-probiha-baleni' => __('Probíhá balení', 'vlna-a-laska'),
    ];

    foreach ($statuses as $code => $label) {
        register_post_status($code, [
            'label' => $label,
            'public' => false,
            'exclude_from_search' => true,
            'show_in_admin_all_list' => false,
            'show_in_admin_status_list' => true,
            'label_count' => _n_noop($label . ' <span class="count">(%s)</span>', $label . ' <span class="count">(%s)</span>'),
        ]);
    }
}
add_action('init', 'vlna_a_laska_register_custom_order_statuses', 20);


function vlna_a_laska_add_custom_statuses_to_order_list(array $order_statuses): array
{
    if (! (did_action('woocommerce_init') || class_exists('WooCommerce'))) {
        return $order_statuses;
    }

    $new_statuses = [];
    foreach ($order_statuses as $key => $status) {
        $new_statuses[$key] = $status;
        if ('wc-processing' === $key) {
            $new_statuses['wc-prijato'] = __('Přijato', 'vlna-a-laska');
            $new_statuses['wc-cast-nedostupno'] = __('Částečně недostupno', 'vlna-a-laska');
            $new_statuses['wc-pripravuje-se'] = __('Připravuje se', 'vlna-a-laska');
            $new_statuses['wc-probiha-baleni'] = __('Probíhá balení', 'vlna-a-laska');
        }
    }

    return $new_statuses;
}
add_filter('wc_order_statuses', 'vlna_a_laska_add_custom_statuses_to_order_list', 10, 1);


function vlna_a_laska_register_email_classes(array $email_classes): array
{
    if (! class_exists('WC_Email')) {
        return $email_classes;
    }

    if (! class_exists('WC_Email_Vlna_Alaska_Custom')) {
        class WC_Email_Vlna_Alaska_Custom extends WC_Email
        {
            protected array $status_data;

            public function __construct(array $status_data)
            {
                $this->status_data = $status_data;

                $this->id             = 'vlna_laska_' . $status_data['id'];
                $this->customer_email = true;
                $this->title          = 'Vlna a Laska: ' . $status_data['name'];
                $this->description    = 'Odesílá se zákazníkovi, když objednávka změní stav na ' . $status_data['name'];

                $this->template_html  = 'emails/customer-vlna-' . $status_data['id'] . '.php';
                $this->template_plain = 'emails/plain/customer-vlna-' . $status_data['id'] . '.php';
                $this->email_type     = 'html';

                $this->placeholders = array('{order_date}' => '', '{order_number}' => '');

                parent::__construct();

                $this->init_form_fields();
                $this->init_settings();

                $this->enabled   = $this->get_option('enabled', 'yes');
                $this->subject   = $this->get_option('subject', $this->get_default_subject());
                $this->heading   = $this->get_option('heading', $status_data['name']);
                $this->additional_content = $this->get_option('additional_content', '');

                add_action('woocommerce_order_status_' . $status_data['id'] . '_notification', array($this, 'trigger'), 10, 2);
            }

            public function init_form_fields()
            {
                $default_subjects = [
                    'prijato' => 'Skvělá zpráva! Vaše objednávka č. {order_number} je potvrzena',
                    'cast-nedostupno' => 'Informace k Vaší objednávce č. {order_number}',
                    'pripravuje-se' => 'Vaše klubíčka se připravují k odeslání (obj. {order_number})',
                    'probiha-baleni' => 'Vaše objednávka č. {order_number} je téměř na cestě',
                ];

                $default_additional = [
                    'prijato' => "Dobrý den! Vaši objednávku jsem právě zkontrolovala a všechnu vybranou vlnu jsem pro Vás rezervovala. Pokud čekáme na naskladnění od dodavatele, v pondělí Vám upřesním termín odeslání. Děkujeme za Vaši důvěru!",
                    'cast-nedostupno' => "Dobrý den, děkujeme za objednávku! Při kontrole jsem zjistila, že část položek momentálně není skladem u nás ani u dodavatele. Brzy se Vám ozvu osobně (telefonicky nebo e-mailem), abychom se domluvili na výměně za jinou barvu nebo úpravě objednávky.",
                    'pripravuje-se' => "Vaši objednávku jsme právě vytáhli z fronty a připravujeme vše potřebné k expedici. Brzy dostanete další zprávu s číslem zásilky. Už se nemůžeme dočkat, až z naší vlny něco krásného vytvoříte!",
                    'probiha-baleni' => "Právě teď pečlivě balíme Vaši objednávku. Kontrolujeme každé klubíčko, aby k Vám dorazilo v perfektním stavu. Jakmile balíček předáme kurýrovi, pošleme Vám potvrzení.",
                ];

                $id = $this->status_data['id'];

                $this->form_fields = array(
                    'enabled' => array(
                        'title' => __('Enable/Disable', 'vlna-a-laska'),
                        'type' => 'checkbox',
                        'label' => __('Enable this email notification', 'vlna-a-laska'),
                        'default' => 'yes',
                    ),
                    'email_type' => array(
                        'title' => __('Email type', 'vlna-a-laska'),
                        'type' => 'select',
                        'description' => __('Choose HTML, plain text or multipart.', 'vlna-a-laska'),
                        'default' => 'html',
                        'options' => array(
                            'html' => __('HTML', 'vlna-a-laska'),
                            'plain' => __('Plain text', 'vlna-a-laska'),
                            'multipart' => __('Multipart', 'vlna-a-laska'),
                        ),
                    ),
                    'subject' => array(
                        'title' => __('Subject', 'vlna-a-laska'),
                        'type' => 'text',
                        'description' => __('Email subject.', 'vlna-a-laska'),
                        'default' => $default_subjects[$id] ?? '',
                    ),
                    'heading' => array(
                        'title' => __('Email heading', 'vlna-a-laska'),
                        'type' => 'text',
                        'default' => $this->status_data['name'],
                    ),
                    'additional_content' => array(
                        'title' => __('Additional content', 'vlna-a-laska'),
                        'type' => 'textarea',
                        'default' => $default_additional[$id] ?? '',
                        'description' => __('Content shown below heading in the email.', 'vlna-a-laska'),
                    ),
                );
            }

            public function trigger($order_id, $order = null)
            {
                if (! $order_id) {
                    return;
                }

                $order = wc_get_order($order_id);
                if (! $order) {
                    return;
                }

                $this->object = $order;
                $this->recipient = $this->object->get_billing_email();

                $this->placeholders['{order_date}']   = wc_format_datetime($this->object->get_date_created());
                $this->placeholders['{order_number}'] = $this->object->get_order_number();

                if (! $this->is_enabled() || ! $this->get_recipient()) {
                    return;
                }

                $this->send($this->get_recipient(), $this->get_subject(), $this->get_content(), $this->get_headers(), $this->get_attachments());
            }

            public function get_content_html()
            {
                ob_start();
                wc_get_template($this->template_html, array(
                    'order' => $this->object,
                    'email_heading' => $this->get_heading(),
                    'additional_content' => $this->get_additional_content(),
                ));
                return (string) ob_get_clean();
            }

            public function get_content_plain()
            {
                ob_start();
                wc_get_template($this->template_plain, array(
                    'order' => $this->object,
                    'email_heading' => $this->get_heading(),
                    'additional_content' => $this->get_additional_content(),
                ));
                return (string) ob_get_clean();
            }

            public function get_default_subject()
            {
                return $this->subject;
            }

            public function get_default_heading()
            {
                return $this->heading;
            }
        }
    }

    $my_statuses = [
        ['id' => 'prijato', 'name' => 'Přijato'],
        ['id' => 'cast-nedostupno', 'name' => 'Částečně недostupno'],
        ['id' => 'pripravuje-se', 'name' => 'Připravuje se'],
        ['id' => 'probiha-baleni', 'name' => 'Probíhá balení'],
    ];

    foreach ($my_statuses as $status) {
        $class_key = 'WC_Email_Vlna_Alaska_' . str_replace('-', '_', $status['id']);
        $email_classes[$class_key] = new WC_Email_Vlna_Alaska_Custom($status);
    }

    return $email_classes;
}

add_filter('woocommerce_email_classes', 'vlna_a_laska_register_email_classes', 20, 1);
<?php

/**
 * Theme setup helpers (module)
 * Loaded by `vlna_a_laska_includes()` as part of modular refactor.
 */

declare(strict_types=1);

// Placeholder module — functions are currently defined in `functions.php`.
// Future refactor: move `vlna_a_laska_setup()` and `vlna_a_laska_after_setup()` here.

if (! function_exists('vlna_a_laska_theme_setup_module_loaded')) {
    function vlna_a_laska_theme_setup_module_loaded(): void
    {
        // no-op placeholder to verify module load
    }
}
