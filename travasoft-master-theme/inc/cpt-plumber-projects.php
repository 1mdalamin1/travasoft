<?php
/**
 * Plumber Projects Custom Post Type
 *
 * Registers CPT, taxonomy, and meta for plumber projects.
 *
 * @package Travasoft_Master
 */

// Exit if accessed directly.
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Register Plumber Projects CPT.
 */
function travasoft_register_plumber_projects_cpt()
{
    $labels = array(
        'name' => _x('Plumber Projects', 'Post type general name', 'travasoft-master'),
        'singular_name' => _x('Plumber Project', 'Post type singular name', 'travasoft-master'),
        'menu_name' => _x('Plumber Projects', 'Admin Menu text', 'travasoft-master'),
        'name_admin_bar' => _x('Plumber Project', 'Add New on Toolbar', 'travasoft-master'),
        'add_new' => __('Add New', 'travasoft-master'),
        'add_new_item' => __('Add New Project', 'travasoft-master'),
        'new_item' => __('New Project', 'travasoft-master'),
        'edit_item' => __('Edit Project', 'travasoft-master'),
        'view_item' => __('View Project', 'travasoft-master'),
        'all_items' => __('All Projects', 'travasoft-master'),
        'search_items' => __('Search Projects', 'travasoft-master'),
        'parent_item_colon' => __('Parent Projects:', 'travasoft-master'),
        'not_found' => __('No projects found.', 'travasoft-master'),
        'not_found_in_trash' => __('No projects found in Trash.', 'travasoft-master'),
        'featured_image' => _x('Project Image', 'Overrides the "Featured Image" phrase', 'travasoft-master'),
        'set_featured_image' => _x('Set project image', 'Overrides the "Set featured image" phrase', 'travasoft-master'),
        'remove_featured_image' => _x('Remove project image', 'Overrides the "Remove featured image" phrase', 'travasoft-master'),
        'use_featured_image' => _x('Use as project image', 'Overrides the "Use as featured image" phrase', 'travasoft-master'),
    );

    $args = array(
        'labels' => $labels,
        'public' => true,
        'publicly_queryable' => true,
        'show_ui' => true,
        'show_in_menu' => true,
        'query_var' => true,
        'rewrite' => array('slug' => 'plumber-project'),
        'capability_type' => 'post',
        'has_archive' => true,
        'hierarchical' => false,
        'menu_position' => 20,
        'menu_icon' => 'dashicons-hammer',
        'supports' => array('title', 'editor', 'thumbnail', 'excerpt'),
        'show_in_rest' => true,
    );

    register_post_type('plumber_project', $args);
}
add_action('init', 'travasoft_register_plumber_projects_cpt');

/**
 * Register Project Category Taxonomy.
 */
function travasoft_register_project_category_taxonomy()
{
    $labels = array(
        'name' => _x('Project Categories', 'taxonomy general name', 'travasoft-master'),
        'singular_name' => _x('Project Category', 'taxonomy singular name', 'travasoft-master'),
        'search_items' => __('Search Categories', 'travasoft-master'),
        'all_items' => __('All Categories', 'travasoft-master'),
        'parent_item' => __('Parent Category', 'travasoft-master'),
        'parent_item_colon' => __('Parent Category:', 'travasoft-master'),
        'edit_item' => __('Edit Category', 'travasoft-master'),
        'update_item' => __('Update Category', 'travasoft-master'),
        'add_new_item' => __('Add New Category', 'travasoft-master'),
        'new_item_name' => __('New Category Name', 'travasoft-master'),
        'menu_name' => __('Categories', 'travasoft-master'),
    );

    $args = array(
        'hierarchical' => true,
        'labels' => $labels,
        'show_ui' => true,
        'show_admin_column' => true,
        'query_var' => true,
        'rewrite' => array('slug' => 'project-category'),
        'show_in_rest' => true,
    );

    register_taxonomy('project_category', array('plumber_project'), $args);
}
add_action('init', 'travasoft_register_project_category_taxonomy');

/**
 * Register project_location meta.
 */
function travasoft_register_project_meta()
{
    register_post_meta('plumber_project', 'project_location', array(
        'show_in_rest' => true,
        'single' => true,
        'type' => 'string',
        'auth_callback' => function () {
        return current_user_can('edit_posts');
    },
    ));
}
add_action('init', 'travasoft_register_project_meta');

/**
 * Add meta box for project location.
 */
function travasoft_add_project_meta_boxes()
{
    add_meta_box(
        'travasoft_project_location',
        __('Project Details', 'travasoft-master'),
        'travasoft_project_location_meta_box_callback',
        'plumber_project',
        'side',
        'default'
    );
}
add_action('add_meta_boxes', 'travasoft_add_project_meta_boxes');

/**
 * Render project location meta box.
 */
function travasoft_project_location_meta_box_callback($post)
{
    wp_nonce_field('travasoft_save_project_location', 'travasoft_project_location_nonce');
    $location = get_post_meta($post->ID, 'project_location', true);
?>
	<p>
		<label for="project_location"><strong><?php esc_html_e('Location:', 'travasoft-master'); ?></strong></label>
		<input type="text" id="project_location" name="project_location" value="<?php echo esc_attr($location); ?>" class="widefat" placeholder="<?php esc_attr_e('e.g., London, UK', 'travasoft-master'); ?>" />
	</p>
	<p class="description"><?php esc_html_e('Enter the project location. Leave empty to hide on frontend.', 'travasoft-master'); ?></p>
	<?php
}

/**
 * Save project location meta.
 */
function travasoft_save_project_location($post_id)
{
    // Check nonce.
    if (!isset($_POST['travasoft_project_location_nonce'])) {
        return;
    }
    if (!wp_verify_nonce($_POST['travasoft_project_location_nonce'], 'travasoft_save_project_location')) {
        return;
    }

    // Check autosave.
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    // Check permissions.
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    // Save location.
    if (isset($_POST['project_location'])) {
        update_post_meta($post_id, 'project_location', sanitize_text_field($_POST['project_location']));
    }
}
add_action('save_post_plumber_project', 'travasoft_save_project_location');

/**
 * Check if a project has meaningful details (for View Details button).
 *
 * A project has details if:
 * - post_content has real text (not just gallery blocks)
 * - OR excerpt length >= 30 characters
 * - OR project_location is not empty
 *
 * @param int $post_id Post ID.
 * @return bool
 */
function travasoft_project_has_details($post_id)
{
    $content = get_post_field('post_content', $post_id);
    $excerpt = get_post_field('post_excerpt', $post_id);
    $location = get_post_meta($post_id, 'project_location', true);

    // Check if content has real text (not just gallery/image blocks).
    $has_text_content = travasoft_content_has_text($content);

    return $has_text_content
        || strlen(trim($excerpt)) >= 30
        || !empty(trim($location));
}

/**
 * Check if content has real text (not just gallery/image blocks).
 *
 * @param string $content Post content.
 * @return bool
 */
function travasoft_content_has_text($content)
{
    if (empty($content)) {
        return false;
    }

    // Strip all block comments.
    $stripped = preg_replace('/<!--.*?-->/s', '', $content);
    // Strip HTML tags.
    $stripped = wp_strip_all_tags($stripped);
    // Remove whitespace.
    $stripped = trim($stripped);

    return strlen($stripped) > 0;
}

/**
 * Get all gallery images for a project (featured + gallery block images).
 *
 * @param int $post_id Post ID.
 * @return array Array of image URLs.
 */
function travasoft_get_project_images($post_id)
{
    $images = array();

    // 1. Add featured image first.
    if (has_post_thumbnail($post_id)) {
        $images[] = get_the_post_thumbnail_url($post_id, 'large');
    }

    // 2. Parse content for gallery block images.
    $content = get_post_field('post_content', $post_id);
    if (!empty($content)) {
        $blocks = parse_blocks($content);
        $images = array_merge($images, travasoft_extract_gallery_images($blocks));
    }

    return array_unique($images);
}

/**
 * Recursively extract images from blocks (handles nested blocks).
 *
 * @param array $blocks Parsed blocks.
 * @return array Image URLs.
 */
function travasoft_extract_gallery_images($blocks)
{
    $images = array();

    foreach ($blocks as $block) {
        // core/gallery block.
        if ('core/gallery' === $block['blockName']) {
            // Gallery block stores images in innerBlocks as core/image.
            if (!empty($block['innerBlocks'])) {
                foreach ($block['innerBlocks'] as $inner) {
                    if ('core/image' === $inner['blockName'] && !empty($inner['attrs']['id'])) {
                        $url = wp_get_attachment_image_url($inner['attrs']['id'], 'large');
                        if ($url) {
                            $images[] = $url;
                        }
                    }
                }
            }
        }

        // core/image block (standalone).
        if ('core/image' === $block['blockName'] && !empty($block['attrs']['id'])) {
            $url = wp_get_attachment_image_url($block['attrs']['id'], 'large');
            if ($url) {
                $images[] = $url;
            }
        }

        // Recursively check innerBlocks.
        if (!empty($block['innerBlocks'])) {
            $images = array_merge($images, travasoft_extract_gallery_images($block['innerBlocks']));
        }
    }

    return $images;
}

/**
 * Filter content to remove gallery/image blocks.
 * Returns only text-based content.
 *
 * @param string $content Post content.
 * @return string Filtered content without gallery/image blocks.
 */
function travasoft_filter_content_blocks($content)
{
    if (empty($content)) {
        return '';
    }

    $blocks = parse_blocks($content);
    $filtered = array();

    // Blocks to exclude.
    $exclude_blocks = array(
        'core/gallery',
        'core/image',
    );

    foreach ($blocks as $block) {
        // Skip excluded blocks.
        if (in_array($block['blockName'], $exclude_blocks, true)) {
            continue;
        }

        // Include other blocks.
        $filtered[] = render_block($block);
    }

    return implode('', $filtered);
}

/**
 * Create default project categories on theme activation.
 */
function travasoft_create_default_project_categories()
{
    $categories = array(
        'boilers-heating' => 'Boilers & Heating',
        'emergency-repairs' => 'Emergency Repairs',
        'bathroom-installs' => 'Bathroom Installs',
        'drainage' => 'Drainage',
        'gas-safety' => 'Gas Safety',
    );

    foreach ($categories as $slug => $name) {
        if (!term_exists($slug, 'project_category')) {
            wp_insert_term($name, 'project_category', array('slug' => $slug));
        }
    }
}
add_action('after_switch_theme', 'travasoft_create_default_project_categories');

// Also run on init for existing installs (runs once).
add_action('init', function () {
    if (get_option('travasoft_project_categories_created')) {
        return;
    }
    // Wait for taxonomy to be registered.
    if (!taxonomy_exists('project_category')) {
        return;
    }
    travasoft_create_default_project_categories();
    update_option('travasoft_project_categories_created', true);
}, 20);

/**
 * Flush rewrite rules on theme activation.
 */
function travasoft_flush_rewrite_rules()
{
    travasoft_register_plumber_projects_cpt();
    travasoft_register_project_category_taxonomy();
    flush_rewrite_rules();
}
add_action('after_switch_theme', 'travasoft_flush_rewrite_rules');
