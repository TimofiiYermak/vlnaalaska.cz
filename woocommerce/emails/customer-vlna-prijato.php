<?php
if (! defined('ABSPATH')) {
    exit;
}

do_action('woocommerce_email_header', $email_heading, $email);
?>

<p>Dobrý den,</p>
<p><?php echo wp_kses_post(wpautop($additional_content)); ?></p>

<?php
/** Order details */
do_action('woocommerce_email_order_details', $order, $sent_to_admin, $plain_text, $email);
/** Order meta */
do_action('woocommerce_email_order_meta', $order, $sent_to_admin, $plain_text, $email);
/** Customer details */
do_action('woocommerce_email_customer_details', $order, $sent_to_admin, $plain_text, $email);

do_action('woocommerce_email_footer', $email);
