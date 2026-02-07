<?php
/**
 * Title: My Service hero
 * Slug: /my-service-hero
 * Categories: Section
 */
?>
<!-- wp:group {"align":"full","style":{"color":{"background":"#f1f5f9"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-background" style="background-color:#f1f5f9"><!-- wp:columns {"style":{"spacing":{"padding":{"top":"80px","bottom":"80px"}}}} -->
<div class="wp-block-columns" style="padding-top:80px;padding-bottom:80px"><!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:group {"style":{"spacing":{"padding":{"right":"25px"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group" style="padding-right:25px"><!-- wp:heading {"textAlign":"center","style":{"elements":{"link":{"color":{"text":"var:preset|color|accent-1"}}}},"textColor":"accent-1","fontSize":"x-large"} -->
<h2 class="wp-block-heading has-text-align-center has-accent-1-color has-text-color has-link-color has-x-large-font-size"><?php esc_html_e('Our Services', '');?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"left","className":"virza-t-center-m","style":{"spacing":{"padding":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|30","right":"var:preset|spacing|40"}},"elements":{"link":{"color":{"text":"#364153"}}},"color":{"text":"#364153"}},"fontSize":"small"} -->
<p class="has-text-align-left virza-t-center-m has-text-color has-link-color has-small-font-size" style="color:#364153;padding-top:var(--wp--preset--spacing--30);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--30)"><?php esc_html_e('Comprehensive plumbing solutions delivered by experienced professionals. From emergency repairs to complete installations, we handle all your plumbing needs.', '');?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/our-services.webp" alt="" class=""/></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->