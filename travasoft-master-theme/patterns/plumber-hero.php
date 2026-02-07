<?php
/**
 * Title: Plumber Hero Section
 * Slug: travasoft/plumber-hero
 * Categories: travasoft-hero, travasoft-plumber
 * Description: Full-width hero section for plumber homepage with headline, subtext, and CTA.
 * Keywords: hero, plumber, emergency, header
 */
?>
<!-- wp:group {"metadata":{"name":"Hero Section"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"backgroundColor":"surface-alt","layout":{"type":"constrained","contentSize":"1400px"}} -->
<div class="wp-block-group alignfull has-surface-alt-background-color has-background" style="padding-top:var(--wp--preset--spacing--70);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--70);padding-left:var(--wp--preset--spacing--40)">

<!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns are-vertically-aligned-center">
<!-- wp:column {"verticalAlignment":"center","width":"55%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:55%">
<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"style":{"border":{"radius":"var:custom|border-radius|pill"},"spacing":{"padding":{"top":"8px","bottom":"8px","left":"16px","right":"16px"}}},"backgroundColor":"primary","textColor":"base","fontSize":"small"} -->
<p class="has-base-color has-primary-background-color has-text-color has-background has-small-font-size" style="border-radius:var(--wp--custom--border-radius--pill);padding-top:8px;padding-right:16px;padding-bottom:8px;padding-left:16px">24/7 Available</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"style":{"border":{"radius":"var:custom|border-radius|pill"},"spacing":{"padding":{"top":"8px","bottom":"8px","left":"16px","right":"16px"}}},"backgroundColor":"primary","textColor":"base","fontSize":"small"} -->
<p class="has-base-color has-primary-background-color has-text-color has-background has-small-font-size" style="border-radius:var(--wp--custom--border-radius--pill);padding-top:8px;padding-right:16px;padding-bottom:8px;padding-left:16px">Gas Safe Registered</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:heading {"level":1,"textColor":"secondary","fontSize":"hero"} -->
<h1 class="wp-block-heading has-secondary-color has-text-color has-hero-font-size"><mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-accent-color">Emergency</mark> Plumbing Services Across <mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-accent-color">London</mark></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"contrast","fontSize":"large"} -->
<p class="has-contrast-color has-text-color has-large-font-size">Fast Response • Fully Insured • No Call-Out Fee</p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}}}} -->
<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--40)">
<!-- wp:button {"backgroundColor":"accent","fontSize":"medium"} -->
<div class="wp-block-button has-custom-font-size has-medium-font-size"><a class="wp-block-button__link has-accent-background-color has-background wp-element-button" href="tel:+4407404035156">Call Now: +44 07404 035156</a></div>
<!-- /wp:button -->
<!-- wp:button {"backgroundColor":"primary","fontSize":"medium"} -->
<div class="wp-block-button has-custom-font-size has-medium-font-size"><a class="wp-block-button__link has-primary-background-color has-background wp-element-button" href="#services">View Services</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"45%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:45%">
<!-- wp:image {"sizeSlug":"large","style":{"border":{"radius":"var:custom|border-radius|large"}}} -->
<figure class="wp-block-image size-large" style="border-radius:var(--wp--custom--border-radius--large)"><img src="<?php echo esc_url(get_theme_file_uri('assets/plumber/images/hero-plumber.jpg')); ?>" alt="Professional plumber at work"/></figure>
<!-- /wp:image -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->

</div>
<!-- /wp:group -->
