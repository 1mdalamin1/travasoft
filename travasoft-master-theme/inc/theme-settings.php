<?php
/**
 * Travasoft Theme Settings Page
 *
 * Creates a settings page under Appearance → Theme Settings
 * for managing contact info, social links, and multiple CTA buttons.
 *
 * @package Travasoft_Master
 */

// Exit if accessed directly.
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Register the settings page.
 */
function travasoft_register_settings_page()
{
    add_theme_page(
        __('Theme Settings', 'travasoft-master'),
        __('Theme Settings', 'travasoft-master'),
        'manage_options',
        'travasoft-settings',
        'travasoft_render_settings_page'
    );
}
add_action('admin_menu', 'travasoft_register_settings_page');

/**
 * Register settings.
 */
function travasoft_register_settings()
{
    // Register setting group.
    register_setting('travasoft_settings_group', 'travasoft_settings', 'travasoft_sanitize_settings');

    // ─────────────────────────────────────────────────────────────────────────
    // CONTACT INFO SECTION
    // ─────────────────────────────────────────────────────────────────────────
    add_settings_section(
        'travasoft_contact_section',
        __('Contact Information', 'travasoft-master'),
        'travasoft_contact_section_callback',
        'travasoft-settings'
    );

    add_settings_field('phone_number', __('Phone Number', 'travasoft-master'), 'travasoft_text_field_callback', 'travasoft-settings', 'travasoft_contact_section', array('field' => 'phone_number', 'placeholder' => '+44 7404 035156'));
    add_settings_field('email_address', __('Email Address', 'travasoft-master'), 'travasoft_text_field_callback', 'travasoft-settings', 'travasoft_contact_section', array('field' => 'email_address', 'placeholder' => 'info@example.com'));
    add_settings_field('address', __('Address', 'travasoft-master'), 'travasoft_textarea_field_callback', 'travasoft-settings', 'travasoft_contact_section', array('field' => 'address', 'placeholder' => '123 Main Street, City, Postcode'));
    add_settings_field('whatsapp_number', __('WhatsApp Number', 'travasoft-master'), 'travasoft_text_field_callback', 'travasoft-settings', 'travasoft_contact_section', array('field' => 'whatsapp_number', 'placeholder' => '+447404035156 (no spaces)', 'description' => 'Include country code, no spaces'));

    // ─────────────────────────────────────────────────────────────────────────
    // SOCIAL LINKS SECTION
    // ─────────────────────────────────────────────────────────────────────────
    add_settings_section(
        'travasoft_social_section',
        __('Social Links', 'travasoft-master'),
        'travasoft_social_section_callback',
        'travasoft-settings'
    );

    add_settings_field('facebook_url', __('Facebook URL', 'travasoft-master'), 'travasoft_url_field_callback', 'travasoft-settings', 'travasoft_social_section', array('field' => 'facebook_url', 'placeholder' => 'https://facebook.com/yourpage'));
    add_settings_field('instagram_url', __('Instagram URL', 'travasoft-master'), 'travasoft_url_field_callback', 'travasoft-settings', 'travasoft_social_section', array('field' => 'instagram_url', 'placeholder' => 'https://instagram.com/yourpage'));
    add_settings_field('twitter_url', __('Twitter / X URL', 'travasoft-master'), 'travasoft_url_field_callback', 'travasoft-settings', 'travasoft_social_section', array('field' => 'twitter_url', 'placeholder' => 'https://twitter.com/yourpage'));
    add_settings_field('linkedin_url', __('LinkedIn URL', 'travasoft-master'), 'travasoft_url_field_callback', 'travasoft-settings', 'travasoft_social_section', array('field' => 'linkedin_url', 'placeholder' => 'https://linkedin.com/company/yourpage'));
    add_settings_field('youtube_url', __('YouTube URL', 'travasoft-master'), 'travasoft_url_field_callback', 'travasoft-settings', 'travasoft_social_section', array('field' => 'youtube_url', 'placeholder' => 'https://youtube.com/@yourchannel'));
    add_settings_field('tiktok_url', __('TikTok URL', 'travasoft-master'), 'travasoft_url_field_callback', 'travasoft-settings', 'travasoft_social_section', array('field' => 'tiktok_url', 'placeholder' => 'https://tiktok.com/@yourpage'));

    // ─────────────────────────────────────────────────────────────────────────
    // BUTTON 1: CALL NOW (Primary)
    // ─────────────────────────────────────────────────────────────────────────
    add_settings_section(
        'travasoft_btn1_section',
        __('Button 1: Call Now (Primary)', 'travasoft-master'),
        function () {
        echo '<p>' . esc_html__('Primary call-to-action button. Used in header. Shortcode: [ts_button_call]', 'travasoft-master') . '</p>'; },
        'travasoft-settings'
    );
    add_settings_field('btn1_text', __('Button Text', 'travasoft-master'), 'travasoft_text_field_callback', 'travasoft-settings', 'travasoft_btn1_section', array('field' => 'btn1_text', 'placeholder' => 'Call Now'));
    add_settings_field('btn1_link', __('Button Link', 'travasoft-master'), 'travasoft_text_field_callback', 'travasoft-settings', 'travasoft_btn1_section', array('field' => 'btn1_link', 'placeholder' => 'tel:+447404035156'));
    add_settings_field('btn1_color', __('Button Color', 'travasoft-master'), 'travasoft_color_field_callback', 'travasoft-settings', 'travasoft_btn1_section', array('field' => 'btn1_color', 'default' => '#FF0030'));

    // ─────────────────────────────────────────────────────────────────────────
    // BUTTON 2: GET QUOTE (Secondary)
    // ─────────────────────────────────────────────────────────────────────────
    add_settings_section(
        'travasoft_btn2_section',
        __('Button 2: Get Quote (Secondary)', 'travasoft-master'),
        function () {
        echo '<p>' . esc_html__('Secondary button. Shortcode: [ts_button_quote]', 'travasoft-master') . '</p>'; },
        'travasoft-settings'
    );
    add_settings_field('btn2_text', __('Button Text', 'travasoft-master'), 'travasoft_text_field_callback', 'travasoft-settings', 'travasoft_btn2_section', array('field' => 'btn2_text', 'placeholder' => 'Get a Quote'));
    add_settings_field('btn2_link', __('Button Link', 'travasoft-master'), 'travasoft_text_field_callback', 'travasoft-settings', 'travasoft_btn2_section', array('field' => 'btn2_link', 'placeholder' => '/contact'));
    add_settings_field('btn2_color', __('Button Color', 'travasoft-master'), 'travasoft_color_field_callback', 'travasoft-settings', 'travasoft_btn2_section', array('field' => 'btn2_color', 'default' => '#1E40AF'));

    // ─────────────────────────────────────────────────────────────────────────
    // BUTTON 3: WHATSAPP
    // ─────────────────────────────────────────────────────────────────────────
    add_settings_section(
        'travasoft_btn3_section',
        __('Button 3: WhatsApp', 'travasoft-master'),
        function () {
        echo '<p>' . esc_html__('WhatsApp chat button. Shortcode: [ts_button_whatsapp]', 'travasoft-master') . '</p>'; },
        'travasoft-settings'
    );
    add_settings_field('btn3_text', __('Button Text', 'travasoft-master'), 'travasoft_text_field_callback', 'travasoft-settings', 'travasoft_btn3_section', array('field' => 'btn3_text', 'placeholder' => 'Chat on WhatsApp'));
    add_settings_field('btn3_message', __('Default Message', 'travasoft-master'), 'travasoft_text_field_callback', 'travasoft-settings', 'travasoft_btn3_section', array('field' => 'btn3_message', 'placeholder' => 'Hi, I need a quote for...'));
    add_settings_field('btn3_color', __('Button Color', 'travasoft-master'), 'travasoft_color_field_callback', 'travasoft-settings', 'travasoft_btn3_section', array('field' => 'btn3_color', 'default' => '#25D366'));

    // ─────────────────────────────────────────────────────────────────────────
    // BUTTON 4: BOOK NOW
    // ─────────────────────────────────────────────────────────────────────────
    add_settings_section(
        'travasoft_btn4_section',
        __('Button 4: Book Now', 'travasoft-master'),
        function () {
        echo '<p>' . esc_html__('Booking button. Shortcode: [ts_button_book]', 'travasoft-master') . '</p>'; },
        'travasoft-settings'
    );
    add_settings_field('btn4_text', __('Button Text', 'travasoft-master'), 'travasoft_text_field_callback', 'travasoft-settings', 'travasoft_btn4_section', array('field' => 'btn4_text', 'placeholder' => 'Book Now'));
    add_settings_field('btn4_link', __('Button Link', 'travasoft-master'), 'travasoft_text_field_callback', 'travasoft-settings', 'travasoft_btn4_section', array('field' => 'btn4_link', 'placeholder' => '/book'));
    add_settings_field('btn4_color', __('Button Color', 'travasoft-master'), 'travasoft_color_field_callback', 'travasoft-settings', 'travasoft_btn4_section', array('field' => 'btn4_color', 'default' => '#059669'));

    // ─────────────────────────────────────────────────────────────────────────
    // BUTTON 5: EMERGENCY
    // ─────────────────────────────────────────────────────────────────────────
    add_settings_section(
        'travasoft_btn5_section',
        __('Button 5: Emergency', 'travasoft-master'),
        function () {
        echo '<p>' . esc_html__('Emergency/urgent call button. Shortcode: [ts_button_emergency]', 'travasoft-master') . '</p>'; },
        'travasoft-settings'
    );
    add_settings_field('btn5_text', __('Button Text', 'travasoft-master'), 'travasoft_text_field_callback', 'travasoft-settings', 'travasoft_btn5_section', array('field' => 'btn5_text', 'placeholder' => '24/7 Emergency'));
    add_settings_field('btn5_link', __('Button Link', 'travasoft-master'), 'travasoft_text_field_callback', 'travasoft-settings', 'travasoft_btn5_section', array('field' => 'btn5_link', 'placeholder' => 'tel:+447404035156'));
    add_settings_field('btn5_color', __('Button Color', 'travasoft-master'), 'travasoft_color_field_callback', 'travasoft-settings', 'travasoft_btn5_section', array('field' => 'btn5_color', 'default' => '#DC2626'));
}
add_action('admin_init', 'travasoft_register_settings');

/**
 * Sanitize settings.
 */
function travasoft_sanitize_settings($input)
{
    $sanitized = array();

    // Text fields.
    $text_fields = array(
        'phone_number', 'email_address', 'whatsapp_number',
        'btn1_text', 'btn1_link',
        'btn2_text', 'btn2_link',
        'btn3_text', 'btn3_message',
        'btn4_text', 'btn4_link',
        'btn5_text', 'btn5_link',
    );
    foreach ($text_fields as $field) {
        $sanitized[$field] = isset($input[$field]) ? sanitize_text_field($input[$field]) : '';
    }

    // Textarea.
    $sanitized['address'] = isset($input['address']) ? sanitize_textarea_field($input['address']) : '';

    // URL fields.
    $url_fields = array('facebook_url', 'instagram_url', 'twitter_url', 'linkedin_url', 'youtube_url', 'tiktok_url');
    foreach ($url_fields as $field) {
        $sanitized[$field] = isset($input[$field]) ? esc_url_raw($input[$field]) : '';
    }

    // Color fields.
    $color_fields = array('btn1_color', 'btn2_color', 'btn3_color', 'btn4_color', 'btn5_color');
    $color_defaults = array('#FF0030', '#1E40AF', '#25D366', '#059669', '#DC2626');
    foreach ($color_fields as $i => $field) {
        $sanitized[$field] = isset($input[$field]) ? sanitize_hex_color($input[$field]) : $color_defaults[$i];
    }

    return $sanitized;
}

/**
 * Section callbacks.
 */
function travasoft_contact_section_callback()
{
    echo '<p>' . esc_html__('Enter your contact information. These can be displayed using shortcodes.', 'travasoft-master') . '</p>';
}

function travasoft_social_section_callback()
{
    echo '<p>' . esc_html__('Enter your social media profile URLs. Leave blank to hide.', 'travasoft-master') . '</p>';
}

/**
 * Field callbacks.
 */
function travasoft_text_field_callback($args)
{
    $options = get_option('travasoft_settings', array());
    $value = isset($options[$args['field']]) ? $options[$args['field']] : '';
    $desc = isset($args['description']) ? '<p class="description">' . esc_html($args['description']) . '</p>' : '';
    printf(
        '<input type="text" name="travasoft_settings[%s]" value="%s" placeholder="%s" class="regular-text" />%s',
        esc_attr($args['field']),
        esc_attr($value),
        esc_attr($args['placeholder']),
        $desc
    );
}

function travasoft_textarea_field_callback($args)
{
    $options = get_option('travasoft_settings', array());
    $value = isset($options[$args['field']]) ? $options[$args['field']] : '';
    printf(
        '<textarea name="travasoft_settings[%s]" placeholder="%s" class="large-text" rows="3">%s</textarea>',
        esc_attr($args['field']),
        esc_attr($args['placeholder']),
        esc_textarea($value)
    );
}

function travasoft_url_field_callback($args)
{
    $options = get_option('travasoft_settings', array());
    $value = isset($options[$args['field']]) ? $options[$args['field']] : '';
    printf(
        '<input type="url" name="travasoft_settings[%s]" value="%s" placeholder="%s" class="regular-text" />',
        esc_attr($args['field']),
        esc_url($value),
        esc_attr($args['placeholder'])
    );
}

function travasoft_color_field_callback($args)
{
    $options = get_option('travasoft_settings', array());
    $value = isset($options[$args['field']]) ? $options[$args['field']] : $args['default'];
    printf(
        '<input type="color" name="travasoft_settings[%s]" value="%s" />',
        esc_attr($args['field']),
        esc_attr($value)
    );
}

/**
 * Render the settings page.
 */
function travasoft_render_settings_page()
{
    if (!current_user_can('manage_options')) {
        return;
    }

    // Show save message.
    if (isset($_GET['settings-updated'])) {
        add_settings_error('travasoft_messages', 'travasoft_message', __('Settings Saved', 'travasoft-master'), 'updated');
    }
    settings_errors('travasoft_messages');
?>
	<div class="wrap">
		<h1><?php echo esc_html(get_admin_page_title()); ?></h1>
		
		<div style="background:#fff;padding:20px;margin:20px 0;border:1px solid #ccd0d4;border-radius:4px;">
			<h3 style="margin-top:0;"><?php esc_html_e('Available Shortcodes', 'travasoft-master'); ?></h3>
			<table class="widefat" style="max-width:700px;">
				<thead>
					<tr>
						<th><?php esc_html_e('Shortcode', 'travasoft-master'); ?></th>
						<th><?php esc_html_e('Description', 'travasoft-master'); ?></th>
					</tr>
				</thead>
				<tbody>
					<tr><td><code>[ts_phone]</code></td><td><?php esc_html_e('Phone number text', 'travasoft-master'); ?></td></tr>
					<tr><td><code>[ts_phone_link]</code></td><td><?php esc_html_e('Clickable phone link', 'travasoft-master'); ?></td></tr>
					<tr><td><code>[ts_email]</code></td><td><?php esc_html_e('Email address text', 'travasoft-master'); ?></td></tr>
					<tr><td><code>[ts_email_link]</code></td><td><?php esc_html_e('Clickable email link', 'travasoft-master'); ?></td></tr>
					<tr><td><code>[ts_address]</code></td><td><?php esc_html_e('Address text', 'travasoft-master'); ?></td></tr>
					<tr><td><code>[ts_social]</code></td><td><?php esc_html_e('Social media icons', 'travasoft-master'); ?></td></tr>
					<tr style="background:#f0f6fc;"><td><code>[ts_button_call]</code></td><td><?php esc_html_e('Button 1: Call Now', 'travasoft-master'); ?></td></tr>
					<tr style="background:#f0f6fc;"><td><code>[ts_button_quote]</code></td><td><?php esc_html_e('Button 2: Get Quote', 'travasoft-master'); ?></td></tr>
					<tr style="background:#f0f6fc;"><td><code>[ts_button_whatsapp]</code></td><td><?php esc_html_e('Button 3: WhatsApp', 'travasoft-master'); ?></td></tr>
					<tr style="background:#f0f6fc;"><td><code>[ts_button_book]</code></td><td><?php esc_html_e('Button 4: Book Now', 'travasoft-master'); ?></td></tr>
					<tr style="background:#f0f6fc;"><td><code>[ts_button_emergency]</code></td><td><?php esc_html_e('Button 5: Emergency', 'travasoft-master'); ?></td></tr>
					<tr><td><code>[ts_callnow]</code></td><td><?php esc_html_e('Legacy: Same as Button 1', 'travasoft-master'); ?></td></tr>
				</tbody>
			</table>
			<p style="margin-top:10px;color:#666;"><em><?php esc_html_e('Leave button fields blank to hide that button.', 'travasoft-master'); ?></em></p>
		</div>
		
		<form action="options.php" method="post">
			<?php
    settings_fields('travasoft_settings_group');
    do_settings_sections('travasoft-settings');
    submit_button(__('Save Settings', 'travasoft-master'));
?>
		</form>
	</div>
	<?php
}

/**
 * Helper function to get a setting.
 */
function travasoft_get_setting($key, $default = '')
{
    $options = get_option('travasoft_settings', array());
    return isset($options[$key]) && !empty($options[$key]) ? $options[$key] : $default;
}
