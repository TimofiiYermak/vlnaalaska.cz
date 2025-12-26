<?php

/**
 * Title: Brands
 * Slug: vlna-a-laska/brands
 * Categories: all, brands
 * Keywords: brands
 */

$vlna_a_laska_images = array(
    VLNA_THEME_URI . 'assets/images/brand_alize-yarn.webp',
    VLNA_THEME_URI . 'assets/images/brand_himalaya.webp',
    VLNA_THEME_URI . 'assets/images/brand_rozetti.webp',
    VLNA_THEME_URI . 'assets/images/brand_vlnap.webp',
    VLNA_THEME_URI . 'assets/images/brand_nitarna.webp'
);
?>

<!-- wp:group {"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|large"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group" style="margin-bottom:var(--wp--preset--spacing--large)"><!-- wp:columns -->
    <div class="wp-block-columns"><!-- wp:column {"width":"92%"} -->
        <div class="wp-block-column" style="flex-basis:92%"><!-- wp:heading {"textAlign":"left","level":6,"style":{"typography":{"fontStyle":"normal","fontWeight":"600"}}} -->
            <h6 class="wp-block-heading has-text-align-left"><?php echo esc_html__('BESTSELLER', 'vlna-a-laska'); ?> <mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-primary-color"><?php echo esc_html__('BRANDS', 'vlna-a-laska'); ?></mark></h6>
            <!-- /wp:heading -->
        </div>
        <!-- /wp:column -->

        <!-- wp:column {"verticalAlignment":"bottom","width":"8%"} -->
        <div class="wp-block-column is-vertically-aligned-bottom" style="flex-basis:8%"><!-- wp:buttons {"layout":{"type":"flex","justifyContent":"left"}} -->
            <div class="wp-block-buttons"><!-- wp:button {"style":{"border":{"radius":"0px","bottom":{"color":"var:preset|color|outline","width":"1px"},"top":{"width":"0px","style":"none"},"right":{"width":"0px","style":"none"},"left":{"width":"0px","style":"none"}},"spacing":{"padding":{"left":"0","right":"0","top":"2px","bottom":"2px"}},"typography":{"fontSize":"12px"}},"className":"is-style-outline"} -->
                <div class="wp-block-button has-custom-font-size is-style-outline" style="font-size:12px"><a class="wp-block-button__link wp-element-button" style="border-radius:0px;border-top-style:none;border-top-width:0px;border-right-style:none;border-right-width:0px;border-bottom-color:var(--wp--preset--color--outline);border-bottom-width:1px;border-left-style:none;border-left-width:0px;padding-top:2px;padding-right:0;padding-bottom:2px;padding-left:0"><?php echo esc_html__('EXPLORE SHOP', 'vlna-a-laska'); ?></a></div>
                <!-- /wp:button -->
            </div>
            <!-- /wp:buttons -->
        </div>
        <!-- /wp:column -->
    </div>
    <!-- /wp:columns -->

    <!-- wp:group {"layout":{"type":"constrained"}} -->
    <div class="wp-block-group has-border-color has-outline-border-color"><!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|small","left":"var:preset|spacing|x-large"},"padding":{"right":"var:preset|spacing|x-small","left":"var:preset|spacing|x-small"}}}} -->
        <div class="wp-block-columns" style="padding-right:var(--wp--preset--spacing--x-small);padding-left:var(--wp--preset--spacing--x-small)"><!-- wp:column {"verticalAlignment":"center","width":"33.33%"} -->
            <div class="wp-block-column is-vertically-aligned-center" style="flex-basis:33.33%"><!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
                <div class="wp-block-group"><!-- wp:image {"align":"center","id":57,"sizeSlug":"full","linkDestination":"none"} -->
                    <figure class="wp-block-image aligncenter size-full"><img src="<?php echo esc_url($vlna_a_laska_images[0]); ?>" alt="" class="wp-image-57" /></figure>
                    <!-- /wp:image -->

                    <!-- wp:image {"align":"center","id":58,"sizeSlug":"full","linkDestination":"none"} -->
                    <figure class="wp-block-image aligncenter size-full"><img src="<?php echo esc_url($vlna_a_laska_images[1]); ?>" alt="" class="wp-image-58" /></figure>
                    <!-- /wp:image -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:column -->

            <!-- wp:column {"verticalAlignment":"center","width":"33.33%"} -->
            <div class="wp-block-column is-vertically-aligned-center" style="flex-basis:33.33%"><!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
                <div class="wp-block-group"><!-- wp:image {"align":"center","id":59,"sizeSlug":"full","linkDestination":"none"} -->
                    <figure class="wp-block-image aligncenter size-full"><img src="<?php echo esc_url($vlna_a_laska_images[2]); ?>" alt="" class="wp-image-59" /></figure>
                    <!-- /wp:image -->

                    <!-- wp:image {"align":"center","id":60,"sizeSlug":"full","linkDestination":"none"} -->
                    <figure class="wp-block-image aligncenter size-full"><img src="<?php echo esc_url($vlna_a_laska_images[3]); ?>" alt="" class="wp-image-60" /></figure>
                    <!-- /wp:image -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:column -->

            <!-- wp:column {"verticalAlignment":"center","width":"33.33%"} -->
            <div class="wp-block-column is-vertically-aligned-center" style="flex-basis:33.33%"><!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
                <div class="wp-block-group"><!-- wp:image {"align":"center","id":61,"sizeSlug":"full","linkDestination":"none"} -->
                    <figure class="wp-block-image aligncenter size-full"><img src="<?php echo esc_url($vlna_a_laska_images[4]); ?>" alt="" class="wp-image-61" /></figure>
                    <!-- /wp:image -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:column -->
        </div>
        <!-- /wp:columns -->
    </div>
    <!-- /wp:group -->
</div>
<!-- /wp:group -->