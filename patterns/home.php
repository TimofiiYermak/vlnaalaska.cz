<?php

/**
 * Title: home
 * Slug: vlna-a-laska/home
 * Inserter: no
 */
?>
<!-- wp:template-part {"slug":"header","tagName":"header"} /-->

<!-- wp:group {"tagName":"main","layout":{"type":"constrained"}} -->
<main class="wp-block-group"><!-- wp:columns -->
    <div class="wp-block-columns"><!-- wp:column {"width":"75%"} -->
        <div class="wp-block-column" style="flex-basis:75%"><!-- wp:group {"layout":{"type":"constrained"}} -->
            <div class="wp-block-group"><!-- wp:heading {"level":6} -->
                <h6 class="wp-block-heading"><?php /* Translators: 1. is the start of a 'mark' HTML element, 2. is the end of a 'mark' HTML element */
                                                echo sprintf(esc_html__('Všechny %1$sprodukty%2$s', 'vlna-a-laska'), '<mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-primary-color">', '</mark>'); ?></h6>
                <!-- /wp:heading -->

                <!-- wp:woocommerce/store-notices /-->

                <!-- wp:woocommerce/product-collection {"queryId":0,"query":{"perPage":20,"pages":0,"offset":0,"postType":"product","order":"asc","orderBy":"title","search":"","exclude":[],"inherit":false,"taxQuery":[],"isProductCollectionBlock":true,"featured":false,"woocommerceOnSale":false,"woocommerceStockStatus":["instock","outofstock","onbackorder"],"woocommerceAttributes":[],"woocommerceHandPickedProducts":[],"filterable":true,"relatedBy":{"categories":true,"tags":true}},"tagName":"div","displayLayout":{"type":"flex","columns":5,"shrinkColumns":true},"dimensions":{"widthType":"fill"},"queryContextIncludes":["collection"],"__privatePreviewState":{"isPreview":false,"previewMessage":"Skutečné produkty se budou lišit v závislosti na prohlížené stránce."},"layout":{"type":"default"}} -->
                <div class="wp-block-woocommerce-product-collection"><!-- wp:woocommerce/product-template -->
                    <!-- wp:woocommerce/product-image {"showSaleBadge":false,"imageSizing":"thumbnail","isDescendentOfQueryLoop":true} -->
                    <!-- wp:woocommerce/product-sale-badge {"align":"right"} /-->
                    <!-- /wp:woocommerce/product-image -->

                    <!-- wp:post-title {"textAlign":"center","isLink":true,"style":{"spacing":{"margin":{"bottom":"0.75rem","top":"0"}},"typography":{"lineHeight":"1.4"}},"fontSize":"medium","__woocommerceNamespace":"woocommerce/product-collection/product-title"} /-->

                    <!-- wp:woocommerce/product-price {"isDescendentOfQueryLoop":true,"textAlign":"center","fontSize":"small"} /-->

                    <!-- wp:woocommerce/product-button {"textAlign":"center","isDescendentOfQueryLoop":true,"fontSize":"small"} /-->
                    <!-- /wp:woocommerce/product-template -->

                    <!-- wp:query-pagination {"layout":{"type":"flex","justifyContent":"center"}} -->
                    <!-- wp:query-pagination-previous /-->

                    <!-- wp:query-pagination-numbers /-->

                    <!-- wp:query-pagination-next /-->
                    <!-- /wp:query-pagination -->
                </div>
                <!-- /wp:woocommerce/product-collection -->
            </div>
            <!-- /wp:group -->
        </div>
        <!-- /wp:column -->

        <!-- wp:column {"width":"25%"} -->
        <div class="wp-block-column" style="flex-basis:25%"><!-- wp:group {"metadata":{"categories":["all"],"patternName":"vlna-a-laska/sidebar-shop","name":"Sidebar Shop"},"layout":{"type":"constrained","justifyContent":"center"}} -->
            <div class="wp-block-group"><!-- wp:group {"style":{"spacing":{"padding":{"top":"0px","right":"0px","bottom":"40px","left":"0px"}}},"backgroundColor":"background-secondary"} -->
                <div class="wp-block-group has-background-secondary-background-color has-background" style="padding-top:0px;padding-right:0px;padding-bottom:40px;padding-left:0px"><!-- wp:heading {"textAlign":"left","level":3,"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|small"}}},"textColor":"body","fontSize":"large"} -->
                    <h3 class="wp-block-heading has-text-align-left has-body-color has-text-color has-large-font-size" style="margin-bottom:var(--wp--preset--spacing--small)"><?php esc_html_e('Product Search', 'vlna-a-laska'); ?></h3>
                    <!-- /wp:heading -->

                    <!-- wp:search {"label":"","placeholder":"Search products…","buttonText":"Search","query":{"post_type":"product"}} /-->
                </div>
                <!-- /wp:group -->

                <!-- wp:group {"style":{"spacing":{"padding":{"top":"0","bottom":"10px","left":"0","right":"0"}}},"backgroundColor":"background-secondary"} -->
                <div class="wp-block-group has-background-secondary-background-color has-background" style="padding-top:0;padding-right:0;padding-bottom:10px;padding-left:0"><!-- wp:heading {"textAlign":"left","level":3,"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|small"}}},"textColor":"body","fontSize":"large"} -->
                    <h3 class="wp-block-heading has-text-align-left has-body-color has-text-color has-large-font-size" style="margin-bottom:var(--wp--preset--spacing--small)"><?php esc_html_e('Product Categories', 'vlna-a-laska'); ?></h3>
                    <!-- /wp:heading -->

                    <!-- wp:woocommerce/product-categories {"hasEmpty":true} /-->
                </div>
                <!-- /wp:group -->

                <!-- wp:group {"style":{"spacing":{"padding":{"top":"0","bottom":"10px","left":"0","right":"0"}}},"backgroundColor":"background-secondary"} -->
                <div class="wp-block-group has-background-secondary-background-color has-background" style="padding-top:0;padding-right:0;padding-bottom:10px;padding-left:0"><!-- wp:woocommerce/filter-wrapper {"filterType":"price-filter","heading":"Filter by price"} -->
                    <div class="wp-block-woocommerce-filter-wrapper"><!-- wp:heading {"level":3,"fontSize":"large"} -->
                        <h3 class="wp-block-heading has-large-font-size"><?php esc_html_e('Filter by price', 'vlna-a-laska'); ?></h3>
                        <!-- /wp:heading -->

                        <!-- wp:woocommerce/price-filter {"heading":"","lock":{"remove":true}} -->
                        <div class="wp-block-woocommerce-price-filter is-loading"><span aria-hidden="true" class="wc-block-product-categories__placeholder"></span></div>
                        <!-- /wp:woocommerce/price-filter -->
                    </div>
                    <!-- /wp:woocommerce/filter-wrapper -->
                </div>
                <!-- /wp:group -->

                <!-- wp:group {"style":{"spacing":{"padding":{"top":"0","bottom":"10px","left":"0","right":"0"}}},"backgroundColor":"background-secondary"} -->
                <div class="wp-block-group has-background-secondary-background-color has-background" style="padding-top:0;padding-right:0;padding-bottom:10px;padding-left:0"><!-- wp:heading {"textAlign":"left","level":3,"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|small"}}},"textColor":"body","fontSize":"large"} -->
                    <h3 class="wp-block-heading has-text-align-left has-body-color has-text-color has-large-font-size" style="margin-bottom:var(--wp--preset--spacing--small)"><?php esc_html_e('Recent Products', 'vlna-a-laska'); ?></h3>
                    <!-- /wp:heading -->

                    <!-- wp:query {"queryId":0,"query":{"perPage":"5","pages":0,"offset":0,"postType":"product","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false,"__woocommerceStockStatus":["instock","outofstock","onbackorder"]},"namespace":"woocommerce/product-query"} -->
                    <div class="wp-block-query"><!-- wp:post-template {"fontSize":"x-small","layout":{"type":"default","columnCount":2}} -->
                        <!-- wp:columns {"isStackedOnMobile":false} -->
                        <div class="wp-block-columns is-not-stacked-on-mobile"><!-- wp:column {"width":"33.33%"} -->
                            <div class="wp-block-column" style="flex-basis:33.33%"><!-- wp:woocommerce/product-image {"showSaleBadge":false,"saleBadgeAlign":"left","isDescendentOfQueryLoop":true,"width":"80px","height":"80px"} /--></div>
                            <!-- /wp:column -->

                            <!-- wp:column {"width":"66.66%","layout":{"type":"default"}} -->
                            <div class="wp-block-column" style="flex-basis:66.66%"><!-- wp:post-title {"level":3,"isLink":true,"style":{"spacing":{"margin":{"bottom":"0.75rem","top":"0"}}},"fontSize":"small","__woocommerceNamespace":"woocommerce/product-query/product-title"} /-->

                                <!-- wp:post-date {"metadata":{"bindings":{"datetime":{"source":"core/post-data","args":{"field":"date"}}}}} /-->
                            </div>
                            <!-- /wp:column -->
                        </div>
                        <!-- /wp:columns -->
                        <!-- /wp:post-template -->
                    </div>
                    <!-- /wp:query -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:group -->
        </div>
        <!-- /wp:column -->
    </div>
    <!-- /wp:columns -->

    <!-- wp:group {"metadata":{"categories":["all","brands"],"patternName":"vlna-a-laska/brands","name":"Brands"},"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|large"}}},"layout":{"type":"constrained"}} -->
    <div class="wp-block-group" style="margin-bottom:var(--wp--preset--spacing--large)"><!-- wp:heading {"level":6,"className":"wp-block-heading has-text-align-left"} -->
        <h6 class="wp-block-heading has-text-align-left"><?php /* Translators: 1. is the start of a 'mark' HTML element, 2. is the end of a 'mark' HTML element */
                                                            echo sprintf(esc_html__('BESTSELLER %1$sBRANDS%2$s', 'vlna-a-laska'), '<mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-primary-color">', '</mark>'); ?></h6>
        <!-- /wp:heading -->

        <!-- wp:group {"className":"has-border-color has-outline-border-color is-style-default","style":{"spacing":{"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"}} -->
        <div class="wp-block-group has-border-color has-outline-border-color is-style-default" style="margin-top:0;margin-bottom:0"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|x-small"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
            <div class="wp-block-group"><!-- wp:image {"lightbox":{"enabled":false},"sizeSlug":"full","linkDestination":"custom","align":"center"} -->
                <figure class="wp-block-image aligncenter size-full"><a href="https://vlnaalaska.cz/prize/podle-znacky/alize/"><img src="<?php echo esc_url(vlna_theme_uri('assets/images/brand_alize-yarn.webp')); ?>" alt="" /></a></figure>
                <!-- /wp:image -->

                <!-- wp:image {"sizeSlug":"full","linkDestination":"none","align":"center"} -->
                <figure class="wp-block-image aligncenter size-full"><img src="<?php echo esc_url(vlna_theme_uri('assets/images/brand_rozetti.webp')); ?>" alt="" /></figure>
                <!-- /wp:image -->

                <!-- wp:image {"sizeSlug":"full","linkDestination":"none","align":"center"} -->
                <figure class="wp-block-image aligncenter size-full"><img src="<?php echo esc_url(vlna_theme_uri('assets/images/brand_himalaya.webp')); ?>" alt="" /></figure>
                <!-- /wp:image -->

                <!-- wp:image {"sizeSlug":"full","linkDestination":"none","align":"center"} -->
                <figure class="wp-block-image aligncenter size-full"><img src="<?php echo esc_url(vlna_theme_uri('assets/images/brand_vlnap.webp')); ?>" alt="" /></figure>
                <!-- /wp:image -->

                <!-- wp:image {"sizeSlug":"full","linkDestination":"none","align":"center"} -->
                <figure class="wp-block-image aligncenter size-full"><img src="<?php echo esc_url(vlna_theme_uri('assets/images/brand_nitarna.webp')); ?>" alt="" /></figure>
                <!-- /wp:image -->
            </div>
            <!-- /wp:group -->
        </div>
        <!-- /wp:group -->
    </div>
    <!-- /wp:group -->
</main>
<!-- /wp:group -->

<!-- wp:template-part {"slug":"footer","tagName":"footer"} /-->