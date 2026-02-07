<?php
/**
 * Title: Plumber CTA Section
 * Slug: travasoft/shared-cta-plumber
 * Categories: section
 */

// Get buttons from shortcodes.
$call_btn = do_shortcode('[ts_button_call]');
$whatsapp_btn = do_shortcode('[ts_button_whatsapp]');
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70","left":"var:preset|spacing|50","right":"var:preset|spacing|50"}},"color":{"gradient":"linear-gradient(135deg,rgb(2,11,34) 0%,rgb(30,64,175) 100%)"}},"layout":{"type":"constrained","contentSize":"800px"}} -->
<div class="wp-block-group alignfull has-background" style="background:linear-gradient(135deg,rgb(2,11,34) 0%,rgb(30,64,175) 100%);padding-top:var(--wp--preset--spacing--70);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--70);padding-left:var(--wp--preset--spacing--50)">

<!-- wp:heading {"textAlign":"center","level":2,"style":{"elements":{"link":{"color":{"text":"var:preset|color|base"}}}},"textColor":"base","fontSize":"x-large"} -->
<h2 class="wp-block-heading has-text-align-center has-base-color has-text-color has-link-color has-x-large-font-size">Ready to Solve Your Plumbing Emergency?</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","style":{"elements":{"link":{"color":{"text":"#e5e7eb"}}}},"textColor":"custom-white-1"} -->
<p class="has-text-align-center has-custom-white-1-color has-text-color has-link-color">Our expert plumbers are available 24/7 for all your plumbing needs. Fast response, quality work, no call-out fee.</p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"center"}} -->
<div class="wp-block-group" style="margin-top:var(--wp--preset--spacing--40)">
<?php echo $call_btn; ?>
<?php echo $whatsapp_btn; ?>
</div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->
