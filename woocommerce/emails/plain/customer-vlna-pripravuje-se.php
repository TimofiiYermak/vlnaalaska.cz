<?php
if (! defined('ABSPATH')) {
    exit;
}

echo "" . $email_heading . "\n\n";

if (! empty($additional_content)) {
    echo wp_strip_all_tags($additional_content) . "\n\n";
}

if (is_a($order, 'WC_Order')) {
    echo wc_get_email_order_items($order, array('show_sku' => false, 'show_image' => false));
    echo "\n";
}

echo "\n";
