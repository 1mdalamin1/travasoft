<?php
/**
 * Title: My blog
 * Slug: /my-blog
 * Categories: Section
 */
?>
<!-- wp:group {"metadata":{"categories":["Section"],"patternName":"/my-block-3-clumen-section","name":"My Block 3 clumen section"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group" style="margin-top:var(--wp--preset--spacing--50);margin-bottom:var(--wp--preset--spacing--50)"><!-- wp:group {"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|40"}}},"layout":{"type":"constrained","contentSize":"733px"}} -->
<div class="wp-block-group" style="margin-bottom:var(--wp--preset--spacing--40)"><!-- wp:heading {"textAlign":"center","fontSize":"x-large"} -->
<h2 class="wp-block-heading has-text-align-center has-x-large-font-size"><?php /* Translators: 1. is the start of a 'mark' HTML element, 2. is the end of a 'mark' HTML element */ 
echo sprintf( esc_html__( 'Latest News Form %1$sBlog%2$s', '' ), '<mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-accent-4-color">', '</mark>' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","fontSize":"medium"} -->
<p class="has-text-align-center has-medium-font-size"><?php esc_html_e('Our blog aims to help you gain a clear understanding of your&nbsp;plumbing system&nbsp;and offers valuable tips to ensure it operates efficiently and without issues.', '');?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:query {"queryId":9,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"exclude","inherit":false},"metadata":{"categories":["posts"],"patternName":"core/query-grid-posts","name":"Grid"},"layout":{"type":"default"}} -->
<div class="wp-block-query"><!-- wp:post-template {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"grid","columnCount":3}} -->
<!-- wp:group {"style":{"spacing":{"padding":{"top":"0","right":"0","bottom":"0","left":"0"}}},"layout":{"inherit":false}} -->
<div class="wp-block-group" style="padding-top:0;padding-right:0;padding-bottom:0;padding-left:0"><!-- wp:post-featured-image {"sizeSlug":"thumbnail","style":{"border":{"radius":{"topLeft":"16px","topRight":"16px","bottomLeft":"0px","bottomRight":"0px"}}}} /-->

<!-- wp:group {"style":{"border":{"width":"1px","color":"#e5e7eb","radius":{"bottomLeft":"16px","bottomRight":"16px"}},"spacing":{"padding":{"right":"var:preset|spacing|20","left":"var:preset|spacing|20"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group has-border-color" style="border-color:#e5e7eb;border-width:1px;border-bottom-left-radius:16px;border-bottom-right-radius:16px;padding-right:var(--wp--preset--spacing--20);padding-left:var(--wp--preset--spacing--20)"><!-- wp:group {"className":"tsoft-post-meta","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"left"}} -->
<div class="wp-block-group tsoft-post-meta"><!-- wp:post-date {"format":"j M Y","metadata":{"bindings":{"datetime":{"source":"core/post-data","args":{"field":"date"}}}},"style":{"spacing":{"padding":{"top":"var:preset|spacing|20"}},"elements":{"link":{"color":{"text":"var:preset|color|contrast"}}}},"textColor":"contrast","fontSize":"small"} /-->

<!-- wp:post-terms {"term":"category","prefix":" \u003cstrong\u003e .\u003c/strong\u003e  ","fontSize":"small"} /--></div>
<!-- /wp:group -->

<!-- wp:post-title {"level":4,"isLink":true,"style":{"spacing":{"padding":{"top":"var:preset|spacing|20","bottom":"var:preset|spacing|20"}},"elements":{"link":{"color":{"text":"var:preset|color|accent-2"}}}},"textColor":"accent-2"} /-->

<!-- wp:post-excerpt {"moreText":"<?php esc_attr_e('→ Read More', '');?>","excerptLength":12,"className":"virza-read-more","fontSize":"small"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query -->

<!-- wp:buttons {"style":{"spacing":{"blockGap":{"top":"0"},"margin":{"top":"var:preset|spacing|40","bottom":"0"}}},"layout":{"type":"flex","justifyContent":"center","flexWrap":"nowrap"}} -->
<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--40);margin-bottom:0"><!-- wp:button {"textAlign":"center","backgroundColor":"base","textColor":"accent-2","className":"my_service_btn","style":{"elements":{"link":{"color":{"text":"var:preset|color|accent-2"}}}},"fontSize":"small"} -->
<div class="wp-block-button my_service_btn"><a class="wp-block-button__link has-accent-2-color has-base-background-color has-text-color has-background has-link-color has-small-font-size has-text-align-center has-custom-font-size wp-element-button" href="/news"><?php /* Translators: 1. is the start of a 'svg' HTML element, 2. is the start of a 'path' HTML element, 3. is the end of a 'path' HTML element, 4. is the end of a 'svg' HTML element */ 
echo sprintf( esc_html__( 'See All Articles %1$s%2$s%3$s %4$s', '' ), '<svg width="24" height="24" viewbox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">', '<path d="M9 18L15 12L9 6" stroke="#171717" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">', '</path>', '</svg>' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->