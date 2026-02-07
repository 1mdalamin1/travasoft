<?php
/**
 * Title: Project Hero
 * Slug: travasoft/project-hero
 * Categories: section
 * Block Types: core/template-part/content
 */

// Get current post data.
$post_id = get_the_ID();
$title = get_the_title();
$location = get_post_meta($post_id, 'project_location', true);
$cats = get_the_terms($post_id, 'project_category');
$image = get_the_post_thumbnail($post_id, 'large', array('class' => 'ts-project-hero-image'));
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|50","right":"var:preset|spacing|50"}}},"backgroundColor":"surface-alt","layout":{"type":"constrained","contentSize":"1200px"}} -->
<div class="wp-block-group alignfull has-surface-alt-background-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--50)">

<?php if (!empty($cats) && !is_wp_error($cats)): ?>
<!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"left"}} -->
<div class="wp-block-group">
<?php foreach ($cats as $cat): ?>
<!-- wp:paragraph {"style":{"color":{"background":"#1e40af","text":"#ffffff"},"spacing":{"padding":{"top":"6px","bottom":"6px","left":"16px","right":"16px"}},"border":{"radius":"20px"}},"fontSize":"x-small"} -->
<p class="has-text-color has-background has-x-small-font-size" style="border-radius:20px;background-color:#1e40af;color:#ffffff;padding-top:6px;padding-right:16px;padding-bottom:6px;padding-left:16px"><?php echo esc_html($cat->name); ?></p>
<!-- /wp:paragraph -->
<?php
	endforeach; ?>
</div>
<!-- /wp:group -->
<?php
endif; ?>

<!-- wp:heading {"level":1,"style":{"spacing":{"margin":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|30"}}},"fontSize":"xx-large"} -->
<h1 class="wp-block-heading has-xx-large-font-size" style="margin-top:var(--wp--preset--spacing--30);margin-bottom:var(--wp--preset--spacing--30)"><?php echo esc_html($title); ?></h1>
<!-- /wp:heading -->

<?php if (!empty(trim($location))): ?>
<p class="ts-project-location" style="display:flex;align-items:center;gap:8px;color:#4a5565;">
	<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
		<path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
		<circle cx="12" cy="10" r="3"></circle>
	</svg>
	<?php echo esc_html($location); ?>
</p>
<?php
endif; ?>

<?php if (!empty($image)): ?>
<div class="ts-project-hero-image-wrap" style="margin-top:var(--wp--preset--spacing--50);border-radius:12px;overflow:hidden">
<?php echo $image; ?>
</div>
<?php
endif; ?>

</div>
<!-- /wp:group -->
