<?php
/**
 * Title: Project Gallery
 * Slug: travasoft/project-gallery
 * Categories: section
 */

// Ensure function exists.
if (!function_exists('travasoft_get_project_images')) {
    return;
}

$post_id = get_the_ID();
$images = travasoft_get_project_images($post_id);

// Only show if more than 1 image (featured + gallery images).
if (count($images) <= 1) {
    return;
}

// Remove featured image from gallery display (it's in hero).
$gallery_images = array_slice($images, 1);
$images_json = esc_attr(wp_json_encode(array_values($images)));
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|50","right":"var:preset|spacing|50"}}},"backgroundColor":"base","layout":{"type":"constrained","contentSize":"1200px"}} -->
<div class="wp-block-group alignfull has-base-background-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--50)">

<!-- wp:heading {"level":2,"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|40"}}},"fontSize":"x-large"} -->
<h2 class="wp-block-heading has-x-large-font-size" style="margin-bottom:var(--wp--preset--spacing--40)">Project Gallery</h2>
<!-- /wp:heading -->

<div class="ts-project-gallery-grid" data-all-images='<?php echo $images_json; ?>'>
	<?php foreach ($gallery_images as $index => $image_url): ?>
		<div class="ts-project-gallery-item" data-index="<?php echo $index + 1; ?>" role="button" tabindex="0">
			<img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr(get_the_title() . ' - Image ' . ($index + 2)); ?>" loading="lazy">
			<div class="ts-gallery-item-overlay">
				<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
					<circle cx="11" cy="11" r="8"></circle>
					<path d="m21 21-4.35-4.35"></path>
					<path d="M11 8v6"></path>
					<path d="M8 11h6"></path>
				</svg>
			</div>
		</div>
	<?php
endforeach; ?>
</div>

</div>
<!-- /wp:group -->
