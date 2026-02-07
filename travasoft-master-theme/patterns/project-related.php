<?php
/**
 * Title: Project Related
 * Slug: travasoft/project-related
 * Categories: travasoft-projects
 * Description: Shows related projects on single project page.
 * Keywords: projects, related, grid
 * Inserter: false
 */

// Ensure function exists.
if (!function_exists('travasoft_render_project_card')) {
    return;
}

// Get current post data.
$post_id = get_the_ID();
$cats = get_the_terms($post_id, 'project_category');

// Get category slugs for query.
$cat_slugs = array();
if (!empty($cats) && !is_wp_error($cats)) {
    foreach ($cats as $cat) {
        $cat_slugs[] = $cat->slug;
    }
}

// Query related projects.
$args = array(
    'post_type' => 'plumber_project',
    'posts_per_page' => 3,
    'post_status' => 'publish',
    'post__not_in' => array($post_id),
    'orderby' => 'rand',
);

if (!empty($cat_slugs)) {
    $args['tax_query'] = array(
            array(
            'taxonomy' => 'project_category',
            'field' => 'slug',
            'terms' => $cat_slugs,
        ),
    );
}

$related = new WP_Query($args);

// Only show if we have related projects.
if (!$related->have_posts()) {
    wp_reset_postdata();
    return;
}
?>
<section class="ts-projects-gallery ts-related-projects">
	<div class="ts-gallery-header">
		<h2 class="ts-gallery-title">Related Projects</h2>
	</div>
	<div class="ts-gallery-grid">
		<?php
while ($related->have_posts()):
    $related->the_post();
    echo travasoft_render_project_card(get_the_ID());
endwhile;
wp_reset_postdata();
?>
	</div>
</section>
