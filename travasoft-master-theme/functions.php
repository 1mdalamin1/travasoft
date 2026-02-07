<?php
/**
 * Travasoft Master Theme functions.
 *
 * @package Travasoft_Master
 */

// Exit if accessed directly.
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Include theme settings and shortcodes.
 */
require_once get_theme_file_path('inc/theme-settings.php');
require_once get_theme_file_path('inc/theme-shortcodes.php');

/**
 * Include CPT and blocks.
 */
require_once get_theme_file_path('inc/cpt-plumber-projects.php');
require_once get_theme_file_path('inc/projects-gallery-block.php');

/**
 * Enqueue theme styles.
 */
function travasoft_master_enqueue_styles()
{
    wp_enqueue_style(
        'travasoft-master-style',
        get_stylesheet_uri(),
        array(),
        wp_get_theme()->get('Version')
    );
}
add_action('wp_enqueue_scripts', 'travasoft_master_enqueue_styles');

/**
 * Enqueues editor styles.
 */
function travasoft_master_editor_styles()
{
    add_editor_style('style.css');
    if (file_exists(get_theme_file_path('assets/css/editor-style.css'))) {
        add_editor_style('assets/css/editor-style.css');
    }
}
add_action('after_setup_theme', 'travasoft_master_editor_styles');

/**
 * Register pattern categories.
 */
add_action('init', function () {
    register_block_pattern_category(
        'component',
        array('label' => __('Component', 'travasoft-master'))
    );
    register_block_pattern_category(
        'section',
        array('label' => __('Section', 'travasoft-master'))
    );
});

/**
 * Admin styles.
 */
function travasoft_admin_styles()
{
?>
	<style>
	.tblock-callnow-wrap a {
		text-decoration: none;
		font-size: 14px;
	}
	</style>
	<?php
}
add_action('admin_head', 'travasoft_admin_styles');

/**
 * Legacy shortcode [h_call] - now uses theme settings.
 * Kept for backward compatibility with existing patterns.
 */
add_shortcode('h_call', 'travasoft_legacy_h_call');
function travasoft_legacy_h_call($atts)
{
    $atts = shortcode_atts(array(
        'exclass' => '',
    ), $atts);

    // Use theme settings, fall back to old plugin option, then default
    $phone = travasoft_get_setting('phone_number');
    if (empty($phone)) {
        $phone = get_option('tblock_phone_number', '+44 7404 035156');
    }
    $phone_clean = preg_replace('/[^0-9+]/', '', $phone);

    ob_start();
?>
	<a href="tel:<?php echo esc_attr($phone_clean); ?>" class="h-callnow-btn <?php echo esc_attr($atts['exclass']); ?>">
		<svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
			<g clip-path="url(#clip0_334_2098)">
			<path d="M11.667 5H18.3337" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
			<path d="M15 1.66666L18.3333 4.99999L15 8.33332" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
			<path d="M11.527 13.8067C11.6991 13.8857 11.893 13.9038 12.0767 13.8579C12.2605 13.812 12.4231 13.7048 12.5378 13.5542L12.8337 13.1667C12.9889 12.9597 13.1902 12.7917 13.4216 12.6759C13.6531 12.5602 13.9083 12.5 14.167 12.5H16.667C17.109 12.5 17.5329 12.6756 17.8455 12.9881C18.1581 13.3007 18.3337 13.7246 18.3337 14.1667V16.6667C18.3337 17.1087 18.1581 17.5326 17.8455 17.8452C17.5329 18.1577 17.109 18.3333 16.667 18.3333C12.6887 18.3333 8.87344 16.753 6.06039 13.9399C3.24734 11.1269 1.66699 7.31157 1.66699 3.33332C1.66699 2.8913 1.84259 2.46737 2.15515 2.15481C2.46771 1.84225 2.89163 1.66666 3.33366 1.66666H5.83366C6.27569 1.66666 6.69961 1.84225 7.01217 2.15481C7.32473 2.46737 7.50033 2.8913 7.50033 3.33332V5.83332C7.50033 6.09206 7.44008 6.34725 7.32437 6.57868C7.20866 6.8101 7.04065 7.01141 6.83366 7.16666L6.44366 7.45916C6.29067 7.57597 6.18284 7.74214 6.13848 7.92945C6.09413 8.11675 6.11598 8.31364 6.20033 8.48666C7.33923 10.7999 9.21235 12.6707 11.527 13.8067Z" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
			</g>
			<defs>
			<clipPath id="clip0_334_2098">
			<rect width="20" height="20" fill="white"/>
			</clipPath>
			</defs>
		</svg>
		<span>Call<span class="tsoft-h-now"> Now</span>: <?php echo esc_html($phone); ?></span>
	</a>
	<?php
    return ob_get_clean();
}

/**
 * Legacy shortcode [callnow] - now uses theme settings.
 * Kept for backward compatibility with existing patterns.
 */
add_shortcode('callnow', 'travasoft_legacy_callnow');
function travasoft_legacy_callnow($atts)
{
    $atts = shortcode_atts(array(
        'wapp' => 'no',
    ), $atts);

    // If wapp=yes, show WhatsApp button instead
    if ('yes' === $atts['wapp']) {
        $whatsapp = do_shortcode('[ts_button_whatsapp]');
        if (!empty($whatsapp)) {
            return do_shortcode('[ts_button_call]') . ' ' . $whatsapp;
        }
    }

    return do_shortcode('[ts_button_call]');
}

/**
 * Legacy shortcode [callnowbtn] - compact call button.
 * Kept for backward compatibility with service cards.
 */
add_shortcode('callnowbtn', 'travasoft_legacy_callnowbtn');
function travasoft_legacy_callnowbtn($atts)
{
    $phone = travasoft_get_setting('phone_number');
    if (empty($phone)) {
        $phone = get_option('tblock_phone_number', '+44 7404 035156');
    }
    $phone_clean = preg_replace('/[^0-9+]/', '', $phone);
    $color = travasoft_get_setting('btn1_color', '#FF0030');

    return sprintf(
        '<a href="tel:%s" class="ts-callnow-btn" style="background:%s;color:#fff;padding:8px 12px;border-radius:8px;font-size:14px;text-decoration:none;display:inline-flex;align-items:center;gap:6px;">
			<svg width="16" height="16" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
				<path d="M11.527 13.8067C11.6991 13.8857 11.893 13.9038 12.0767 13.8579C12.2605 13.812 12.4231 13.7048 12.5378 13.5542L12.8337 13.1667C12.9889 12.9597 13.1902 12.7917 13.4216 12.6759C13.6531 12.5602 13.9083 12.5 14.167 12.5H16.667C17.109 12.5 17.5329 12.6756 17.8455 12.9881C18.1581 13.3007 18.3337 13.7246 18.3337 14.1667V16.6667C18.3337 17.1087 18.1581 17.5326 17.8455 17.8452C17.5329 18.1577 17.109 18.3333 16.667 18.3333C12.6887 18.3333 8.87344 16.753 6.06039 13.9399C3.24734 11.1269 1.66699 7.31157 1.66699 3.33332C1.66699 2.8913 1.84259 2.46737 2.15515 2.15481C2.46771 1.84225 2.89163 1.66666 3.33366 1.66666H5.83366C6.27569 1.66666 6.69961 1.84225 7.01217 2.15481C7.32473 2.46737 7.50033 2.8913 7.50033 3.33332V5.83332C7.50033 6.09206 7.44008 6.34725 7.32437 6.57868C7.20866 6.8101 7.04065 7.01141 6.83366 7.16666L6.44366 7.45916C6.29067 7.57597 6.18284 7.74214 6.13848 7.92945C6.09413 8.11675 6.11598 8.31364 6.20033 8.48666C7.33923 10.7999 9.21235 12.6707 11.527 13.8067Z" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
			</svg>
			Call
		</a>',
        esc_attr($phone_clean),
        esc_attr($color)
    );
}