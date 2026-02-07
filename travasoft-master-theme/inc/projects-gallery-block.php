<?php
/**
 * Projects Gallery Block
 *
 * Dynamic Gutenberg block for displaying plumber projects with
 * isotope-style filtering and load more functionality.
 *
 * @package Travasoft_Master
 */

// Exit if accessed directly.
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Note: Gallery uses shortcode only. Block registration removed.
 * Usage: [plumber_projects_gallery per_page="9"]
 */

/**
 * Enqueue gallery assets.
 */
function travasoft_enqueue_gallery_assets()
{
    // Check if CSS file exists.
    $css_path = get_theme_file_path('assets/css/projects-gallery.css');
    if (file_exists($css_path)) {
        wp_enqueue_style(
            'travasoft-projects-gallery',
            get_theme_file_uri('assets/css/projects-gallery.css'),
            array(),
            filemtime($css_path)
        );
    }

    // Check if JS file exists.
    $js_path = get_theme_file_path('assets/js/projects-gallery.js');
    if (file_exists($js_path)) {
        wp_enqueue_script(
            'travasoft-projects-gallery',
            get_theme_file_uri('assets/js/projects-gallery.js'),
            array(),
            filemtime($js_path),
            true
        );

        wp_localize_script('travasoft-projects-gallery', 'travasoftGallery', array(
            'ajaxUrl' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('travasoft_gallery_nonce'),
        ));
    }
}
add_action('wp_enqueue_scripts', 'travasoft_enqueue_gallery_assets');

/**
 * Render the gallery block.
 */
function travasoft_render_projects_gallery_block($attributes)
{
    $per_page = isset($attributes['perPage']) ? intval($attributes['perPage']) : 9;

    // Get categories for tabs.
    $categories = get_terms(array(
        'taxonomy' => 'project_category',
        'hide_empty' => false,
    ));

    // Initial query - all projects.
    $args = array(
        'post_type' => 'plumber_project',
        'posts_per_page' => $per_page,
        'post_status' => 'publish',
        'orderby' => 'date',
        'order' => 'DESC',
    );

    $query = new WP_Query($args);

    // Get total count for "All".
    $total_count = wp_count_posts('plumber_project')->publish;
    $has_more = $total_count > $per_page;

    ob_start();
?>
	<div class="ts-projects-gallery" data-per-page="<?php echo esc_attr($per_page); ?>">
		
		<!-- Header -->
		<div class="ts-gallery-header">
			<h2 class="ts-gallery-title">Our Work Gallery</h2>
			<p class="ts-gallery-intro">From emergency repairs to complete bathroom transformations, explore our portfolio of successful plumbing projects across London. Every job showcases our commitment to quality workmanship and customer satisfaction.</p>
		</div>

		<!-- Category Tabs -->
		<div class="ts-gallery-tabs">
			<button class="ts-tab active" data-category="all">All Projects</button>
			<?php if (!empty($categories) && !is_wp_error($categories)): ?>
				<?php foreach ($categories as $cat): ?>
					<button class="ts-tab" data-category="<?php echo esc_attr($cat->slug); ?>">
						<?php echo esc_html($cat->name); ?>
					</button>
				<?php
        endforeach; ?>
			<?php
    endif; ?>
		</div>

		<!-- Projects Grid -->
		<div class="ts-gallery-grid" data-page="1" data-category="all">
			<?php
    if ($query->have_posts()):
        while ($query->have_posts()):
            $query->the_post();
            echo travasoft_render_project_card(get_the_ID());
        endwhile;
        wp_reset_postdata();
    else:
?>
				<p class="ts-no-projects"><?php esc_html_e('No projects found.', 'travasoft-master'); ?></p>
			<?php
    endif; ?>
		</div>

		<!-- Load More -->
		<div class="ts-gallery-footer">
			<button class="ts-load-more" <?php echo !$has_more ? 'style="display:none;"' : ''; ?>>
				Load more Projects
			</button>
			<div class="ts-loading" style="display:none;">
				<span class="ts-spinner"></span> Loading...
			</div>
		</div>

	</div>
	<?php
    return ob_get_clean();
}

/**
 * Render a single project card.
 *
 * @param int $post_id Post ID.
 * @return string HTML markup.
 */
function travasoft_render_project_card($post_id)
{
    $title = get_the_title($post_id);
    $excerpt = get_the_excerpt($post_id);
    $location = get_post_meta($post_id, 'project_location', true);
    $has_details = travasoft_project_has_details($post_id);
    $permalink = get_permalink($post_id);
    $images = travasoft_get_project_images($post_id);
    $image_html = get_the_post_thumbnail($post_id, 'medium_large', array('class' => 'ts-card-image', 'loading' => 'lazy'));

    // Fallback image.
    if (empty($image_html)) {
        $image_html = '<div class="ts-card-placeholder"></div>';
    }

    // Get categories.
    $cats = get_the_terms($post_id, 'project_category');
    $cat_names = array();
    if (!empty($cats) && !is_wp_error($cats)) {
        foreach ($cats as $cat) {
            $cat_names[] = esc_html($cat->name);
        }
    }

    // Prepare data attributes for lightbox.
    $images_json = esc_attr(wp_json_encode(array_values($images)));
    $image_count = count($images);

    ob_start();
?>
	<div class="ts-project-card <?php echo $has_details ? 'has-details' : 'no-details'; ?>"
		 data-images='<?php echo $images_json; ?>'
		 data-has-details="<?php echo $has_details ? '1' : '0'; ?>"
		 data-permalink="<?php echo esc_url($permalink); ?>">
		
		<div class="ts-card-image-wrap" role="button" tabindex="0" aria-label="<?php esc_attr_e('View images', 'travasoft-master'); ?>">
			<?php echo $image_html; ?>
			<div class="ts-card-overlay">
				<span class="ts-card-zoom-icon">
					<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
						<circle cx="11" cy="11" r="8"></circle>
						<path d="m21 21-4.35-4.35"></path>
						<path d="M11 8v6"></path>
						<path d="M8 11h6"></path>
					</svg>
				</span>
				<?php if ($image_count > 1): ?>
					<span class="ts-card-image-count"><?php echo esc_html($image_count); ?> photos</span>
				<?php
    endif; ?>
			</div>
		</div>
		
		<div class="ts-card-content">
			<h3 class="ts-card-title"><?php echo esc_html($title); ?></h3>
			
			<p class="ts-card-excerpt"><?php echo !empty(trim($excerpt)) ? esc_html(wp_trim_words($excerpt, 12)) : '&nbsp;'; ?></p>
			
			<div class="ts-card-meta">
				<?php if (!empty(trim($location))): ?>
					<p class="ts-card-location">
						<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
							<path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
							<circle cx="12" cy="10" r="3"></circle>
						</svg>
						<?php echo esc_html($location); ?>
					</p>
				<?php
    else: ?>
					<p class="ts-card-location">&nbsp;</p>
				<?php
    endif; ?>
			</div>
			
			<div class="ts-card-actions">
				<?php if ($has_details): ?>
					<a href="<?php echo esc_url($permalink); ?>" class="ts-view-details-btn">
						View Details
						<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
							<path d="M5 12h14"></path>
							<path d="m12 5 7 7-7 7"></path>
						</svg>
					</a>
				<?php
    else: ?>
					<span class="ts-view-details-placeholder">&nbsp;</span>
				<?php
    endif; ?>
			</div>
		</div>
	</div>
	<?php
    return ob_get_clean();
}

/**
 * AJAX handler for loading projects.
 */
function travasoft_ajax_load_projects()
{
    // Verify nonce.
    if (!check_ajax_referer('travasoft_gallery_nonce', 'nonce', false)) {
        wp_send_json_error(array('message' => 'Invalid nonce'));
    }

    $category = isset($_POST['category']) ? sanitize_text_field($_POST['category']) : 'all';
    $page = isset($_POST['page']) ? intval($_POST['page']) : 1;
    $per_page = isset($_POST['per_page']) ? intval($_POST['per_page']) : 9;

    $args = array(
        'post_type' => 'plumber_project',
        'posts_per_page' => $per_page,
        'paged' => $page,
        'post_status' => 'publish',
        'orderby' => 'date',
        'order' => 'DESC',
    );

    // Filter by category.
    if ('all' !== $category) {
        $args['tax_query'] = array(
                array(
                'taxonomy' => 'project_category',
                'field' => 'slug',
                'terms' => $category,
            ),
        );
    }

    $query = new WP_Query($args);

    // Get total for this category.
    $count_args = array(
        'post_type' => 'plumber_project',
        'posts_per_page' => -1,
        'post_status' => 'publish',
        'fields' => 'ids',
    );

    if ('all' !== $category) {
        $count_args['tax_query'] = array(
                array(
                'taxonomy' => 'project_category',
                'field' => 'slug',
                'terms' => $category,
            ),
        );
    }

    $count_query = new WP_Query($count_args);
    $total = $count_query->found_posts;
    $has_more = ($page * $per_page) < $total;

    // Render cards.
    $html = '';
    if ($query->have_posts()) {
        while ($query->have_posts()) {
            $query->the_post();
            $html .= travasoft_render_project_card(get_the_ID());
        }
        wp_reset_postdata();
    }

    wp_send_json_success(array(
        'html' => $html,
        'has_more' => $has_more,
        'total' => $total,
        'page' => $page,
    ));
}
add_action('wp_ajax_travasoft_load_projects', 'travasoft_ajax_load_projects');
add_action('wp_ajax_nopriv_travasoft_load_projects', 'travasoft_ajax_load_projects');

/**
 * Register shortcode for the gallery.
 * Usage: [plumber_projects_gallery per_page="9"]
 */
function travasoft_projects_gallery_shortcode($atts)
{
    $atts = shortcode_atts(array(
        'per_page' => 9,
    ), $atts);

    return travasoft_render_projects_gallery_block(array(
        'perPage' => intval($atts['per_page']),
    ));
}
add_shortcode('plumber_projects_gallery', 'travasoft_projects_gallery_shortcode');
