<?php
/**
 * Title: order-confirmation
 * Slug: vlna-a-laska/order-confirmation
 * Inserter: no
 */
?>
<!-- wp:template-part {"slug":"header"} /-->

<!-- wp:group {"tagName":"main","layout":{"inherit":true,"type":"constrained"}} -->
<main class="wp-block-group"><!-- wp:woocommerce/order-confirmation-status {"fontSize":"large"} /-->

	<!-- wp:woocommerce/order-confirmation-summary /--><!-- wp:woocommerce/order-confirmation-create-account --><div class="wp-block-woocommerce-order-confirmation-create-account alignwide">
					<!-- wp:heading {"level":3} -->
                    <h3 class="wp-block-heading"><?php esc_html_e('Vytvořit účet u vlnaaláska.cz', 'vlna-a-laska');?></h3>
					<!-- /wp:heading -->
					<!-- wp:list {"className":"is-style-checkmark-list"} -->
					<ul class="wp-block-list is-style-checkmark-list"><!-- wp:list-item -->
                    <li><?php esc_html_e('Ušetřete čas při dalším nákupu', 'vlna-a-laska');?></li>
                    <!-- /wp:list-item -->
                    <!-- wp:list-item -->
                    <li><?php esc_html_e('Bezpečně uložit platební údaje', 'vlna-a-laska');?></li>
                    <!-- /wp:list-item -->
                    <!-- wp:list-item -->
                    <li><?php esc_html_e('Sleduj objednávky &amp; zobraz historii nákupů', 'vlna-a-laska');?></li>
                    <!-- /wp:list-item --></ul>
                    <!-- /wp:list -->
                    </div><!-- /wp:woocommerce/order-confirmation-create-account -->

	<!-- wp:woocommerce/order-confirmation-totals-wrapper {"align":"wide"} -->
	<!-- wp:pattern {"slug":"woocommerce/order-confirmation-totals-heading"} /-->

	<!-- wp:woocommerce/order-confirmation-totals {"lock":{"remove":true}} /-->
	<!-- /wp:woocommerce/order-confirmation-totals-wrapper -->

	<!-- wp:woocommerce/order-confirmation-downloads-wrapper {"align":"wide"} -->
	<!-- wp:pattern {"slug":"woocommerce/order-confirmation-downloads-heading"} /-->

	<!-- wp:woocommerce/order-confirmation-downloads {"lock":{"remove":true}} /-->
	<!-- /wp:woocommerce/order-confirmation-downloads-wrapper -->

	<!-- wp:columns {"align":"wide","className":"wc-block-order-confirmation-address-wrapper"} -->
	<div class="wp-block-columns alignwide wc-block-order-confirmation-address-wrapper">
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:woocommerce/order-confirmation-shipping-wrapper {"align":"wide"} -->
			<!-- wp:pattern {"slug":"woocommerce/order-confirmation-shipping-heading"} /-->

			<!-- wp:woocommerce/order-confirmation-shipping-address {"lock":{"remove":true}} /-->
			<!-- /wp:woocommerce/order-confirmation-shipping-wrapper -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:woocommerce/order-confirmation-billing-wrapper {"align":"wide"} -->
			<!-- wp:pattern {"slug":"woocommerce/order-confirmation-billing-heading"} /-->

			<!-- wp:woocommerce/order-confirmation-billing-address {"lock":{"remove":true}} /-->
			<!-- /wp:woocommerce/order-confirmation-billing-wrapper -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->

	<!-- wp:woocommerce/order-confirmation-additional-fields-wrapper {"align":"wide"} -->
	<!-- wp:pattern {"slug":"woocommerce/order-confirmation-additional-fields-heading"} /-->
	<!-- wp:woocommerce/order-confirmation-additional-fields /-->
	<!-- /wp:woocommerce/order-confirmation-additional-fields-wrapper -->

	<!-- wp:woocommerce/order-confirmation-additional-information /-->
</main>
<!-- /wp:group -->

<!-- wp:template-part {"slug":"footer"} /-->