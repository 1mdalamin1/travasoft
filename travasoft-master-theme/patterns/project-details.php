<?php
/**
 * Title: Project Details
 * Slug: travasoft/project-details
 * Categories: section
 * Block Types: core/template-part/content
 */

// Get current post data.
$post_id = get_the_ID();
$content = get_the_content(null, false, $post_id);
$excerpt = get_the_excerpt($post_id);

// Filter content to remove gallery/image blocks.
$filtered_content = '';
if (function_exists('travasoft_filter_content_blocks')) {
    $filtered_content = travasoft_filter_content_blocks($content);
}
else {
    $filtered_content = $content;
}

// Check if we have real content after filtering.
$has_content = !empty(trim(wp_strip_all_tags($filtered_content)));
$has_excerpt = !empty(trim($excerpt));

if (!$has_content && !$has_excerpt) {
    return;
}
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|50","right":"var:preset|spacing|50"}}},"backgroundColor":"base","layout":{"type":"constrained","contentSize":"900px"}} -->
<div class="wp-block-group alignfull has-base-background-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--50)">

<!-- wp:heading {"level":2,"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|40"}}},"fontSize":"x-large"} -->
<h2 class="wp-block-heading has-x-large-font-size" style="margin-bottom:var(--wp--preset--spacing--40)">Project Details</h2>
<!-- /wp:heading -->

<?php if ($has_content): ?>
<div class="ts-project-content">
	<?php echo apply_filters('the_content', $filtered_content); ?>
</div>
<?php
elseif ($has_excerpt): ?>
<!-- wp:paragraph {"style":{"typography":{"lineHeight":"1.8"}},"fontSize":"medium"} -->
<p class="has-medium-font-size" style="line-height:1.8"><?php echo esc_html($excerpt); ?></p>
<!-- /wp:paragraph -->
<?php
endif; ?>

</div>
<!-- /wp:group -->
