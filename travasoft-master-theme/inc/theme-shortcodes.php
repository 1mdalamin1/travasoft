<?php
/**
 * Travasoft Theme Shortcodes
 *
 * Shortcodes that pull from theme settings.
 *
 * @package Travasoft_Master
 */

// Exit if accessed directly.
if (!defined('ABSPATH')) {
    exit;
}

// =============================================================================
// CONTACT SHORTCODES
// =============================================================================

/**
 * Phone number text.
 * Usage: [ts_phone]
 */
function travasoft_phone_shortcode($atts)
{
    $phone = travasoft_get_setting('phone_number');
    return $phone ? esc_html($phone) : '';
}
add_shortcode('ts_phone', 'travasoft_phone_shortcode');

/**
 * Phone number as clickable link.
 * Usage: [ts_phone_link text="Call Us"]
 */
function travasoft_phone_link_shortcode($atts)
{
    $atts = shortcode_atts(array(
        'text' => '',
        'class' => '',
    ), $atts);

    $phone = travasoft_get_setting('phone_number');
    if (empty($phone))
        return '';

    $text = !empty($atts['text']) ? $atts['text'] : $phone;
    $class = !empty($atts['class']) ? ' class="' . esc_attr($atts['class']) . '"' : '';
    $tel = preg_replace('/[^0-9+]/', '', $phone);

    return sprintf('<a href="tel:%s"%s>%s</a>', esc_attr($tel), $class, esc_html($text));
}
add_shortcode('ts_phone_link', 'travasoft_phone_link_shortcode');

/**
 * Email address text.
 * Usage: [ts_email]
 */
function travasoft_email_shortcode($atts)
{
    $email = travasoft_get_setting('email_address');
    return $email ? esc_html($email) : '';
}
add_shortcode('ts_email', 'travasoft_email_shortcode');

/**
 * Email as clickable link.
 * Usage: [ts_email_link text="Email Us"]
 */
function travasoft_email_link_shortcode($atts)
{
    $atts = shortcode_atts(array(
        'text' => '',
        'class' => '',
    ), $atts);

    $email = travasoft_get_setting('email_address');
    if (empty($email))
        return '';

    $text = !empty($atts['text']) ? $atts['text'] : $email;
    $class = !empty($atts['class']) ? ' class="' . esc_attr($atts['class']) . '"' : '';

    return sprintf('<a href="mailto:%s"%s>%s</a>', esc_attr($email), $class, esc_html($text));
}
add_shortcode('ts_email_link', 'travasoft_email_link_shortcode');

/**
 * Address text.
 * Usage: [ts_address]
 */
function travasoft_address_shortcode($atts)
{
    $address = travasoft_get_setting('address');
    return $address ? nl2br(esc_html($address)) : '';
}
add_shortcode('ts_address', 'travasoft_address_shortcode');

// =============================================================================
// BUTTON SHORTCODES
// =============================================================================

/**
 * Helper function to render a button.
 */
function travasoft_render_button($text, $link, $color, $icon = '', $extra_class = '')
{
    if (empty($text) || empty($link)) {
        return '';
    }

    $style = sprintf(
        'background:%s;padding:12px 20px;border-radius:12px;font-size:16px;color:#ffffff;display:inline-flex;align-items:center;text-decoration:none;gap:8px;',
        esc_attr($color)
    );

    return sprintf(
        '<a href="%s" class="ts-button %s" style="%s">%s<span>%s</span></a>',
        esc_url($link),
        esc_attr($extra_class),
        $style,
        $icon,
        esc_html($text)
    );
}

/**
 * Phone icon SVG.
 */
function travasoft_icon_phone()
{
    return '<svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
		<path d="M11.527 13.8067C11.6991 13.8857 11.893 13.9038 12.0767 13.8579C12.2605 13.812 12.4231 13.7048 12.5378 13.5542L12.8337 13.1667C12.9889 12.9597 13.1902 12.7917 13.4216 12.6759C13.6531 12.5602 13.9083 12.5 14.167 12.5H16.667C17.109 12.5 17.5329 12.6756 17.8455 12.9881C18.1581 13.3007 18.3337 13.7246 18.3337 14.1667V16.6667C18.3337 17.1087 18.1581 17.5326 17.8455 17.8452C17.5329 18.1577 17.109 18.3333 16.667 18.3333C12.6887 18.3333 8.87344 16.753 6.06039 13.9399C3.24734 11.1269 1.66699 7.31157 1.66699 3.33332C1.66699 2.8913 1.84259 2.46737 2.15515 2.15481C2.46771 1.84225 2.89163 1.66666 3.33366 1.66666H5.83366C6.27569 1.66666 6.69961 1.84225 7.01217 2.15481C7.32473 2.46737 7.50033 2.8913 7.50033 3.33332V5.83332C7.50033 6.09206 7.44008 6.34725 7.32437 6.57868C7.20866 6.8101 7.04065 7.01141 6.83366 7.16666L6.44366 7.45916C6.29067 7.57597 6.18284 7.74214 6.13848 7.92945C6.09413 8.11675 6.11598 8.31364 6.20033 8.48666C7.33923 10.7999 9.21235 12.6707 11.527 13.8067Z" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
	</svg>';
}

/**
 * WhatsApp icon SVG.
 */
function travasoft_icon_whatsapp()
{
    return '<svg width="20" height="20" viewBox="0 0 24 24" fill="white">
		<path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
	</svg>';
}

/**
 * Button 1: Call Now (Primary)
 * Usage: [ts_button_call]
 */
function travasoft_button_call_shortcode($atts)
{
    $atts = shortcode_atts(array('icon' => 'yes'), $atts);

    $text = travasoft_get_setting('btn1_text', 'Call Now');
    $link = travasoft_get_setting('btn1_link');
    $color = travasoft_get_setting('btn1_color', '#FF0030');

    // If no link set but phone exists, use phone
    if (empty($link)) {
        $phone = travasoft_get_setting('phone_number');
        if ($phone) {
            $link = 'tel:' . preg_replace('/[^0-9+]/', '', $phone);
        }
    }

    $icon = ('yes' === $atts['icon']) ? travasoft_icon_phone() : '';
    return travasoft_render_button($text, $link, $color, $icon, 'ts-button-call');
}
add_shortcode('ts_button_call', 'travasoft_button_call_shortcode');

/**
 * Button 2: Get Quote (Secondary)
 * Usage: [ts_button_quote]
 */
function travasoft_button_quote_shortcode($atts)
{
    $text = travasoft_get_setting('btn2_text');
    $link = travasoft_get_setting('btn2_link');
    $color = travasoft_get_setting('btn2_color', '#1E40AF');

    return travasoft_render_button($text, $link, $color, '', 'ts-button-quote');
}
add_shortcode('ts_button_quote', 'travasoft_button_quote_shortcode');

/**
 * Button 3: WhatsApp
 * Usage: [ts_button_whatsapp]
 */
function travasoft_button_whatsapp_shortcode($atts)
{
    $atts = shortcode_atts(array('icon' => 'yes'), $atts);

    $text = travasoft_get_setting('btn3_text');
    $message = travasoft_get_setting('btn3_message');
    $color = travasoft_get_setting('btn3_color', '#25D366');
    $number = travasoft_get_setting('whatsapp_number');

    if (empty($text) || empty($number))
        return '';

    // Build WhatsApp URL
    $number_clean = preg_replace('/[^0-9]/', '', $number);
    $link = 'https://wa.me/' . $number_clean;
    if (!empty($message)) {
        $link .= '?text=' . rawurlencode($message);
    }

    $icon = ('yes' === $atts['icon']) ? travasoft_icon_whatsapp() : '';
    return travasoft_render_button($text, $link, $color, $icon, 'ts-button-whatsapp');
}
add_shortcode('ts_button_whatsapp', 'travasoft_button_whatsapp_shortcode');

/**
 * Button 4: Book Now
 * Usage: [ts_button_book]
 */
function travasoft_button_book_shortcode($atts)
{
    $text = travasoft_get_setting('btn4_text');
    $link = travasoft_get_setting('btn4_link');
    $color = travasoft_get_setting('btn4_color', '#059669');

    return travasoft_render_button($text, $link, $color, '', 'ts-button-book');
}
add_shortcode('ts_button_book', 'travasoft_button_book_shortcode');

/**
 * Button 5: Emergency
 * Usage: [ts_button_emergency]
 */
function travasoft_button_emergency_shortcode($atts)
{
    $atts = shortcode_atts(array('icon' => 'yes'), $atts);

    $text = travasoft_get_setting('btn5_text');
    $link = travasoft_get_setting('btn5_link');
    $color = travasoft_get_setting('btn5_color', '#DC2626');

    $icon = ('yes' === $atts['icon']) ? travasoft_icon_phone() : '';
    return travasoft_render_button($text, $link, $color, $icon, 'ts-button-emergency');
}
add_shortcode('ts_button_emergency', 'travasoft_button_emergency_shortcode');

/**
 * Legacy: Call Now button (maps to Button 1)
 * Usage: [ts_callnow]
 */
function travasoft_callnow_shortcode($atts)
{
    return do_shortcode('[ts_button_call]');
}
add_shortcode('ts_callnow', 'travasoft_callnow_shortcode');

// =============================================================================
// SOCIAL SHORTCODES
// =============================================================================

/**
 * Social media links.
 * Usage: [ts_social style="icons"] or [ts_social style="text"]
 */
function travasoft_social_shortcode($atts)
{
    $atts = shortcode_atts(array(
        'style' => 'icons',
    ), $atts);

    $socials = array(
        'facebook' => array(
            'url' => travasoft_get_setting('facebook_url'),
            'name' => 'Facebook',
            'icon' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>',
        ),
        'instagram' => array(
            'url' => travasoft_get_setting('instagram_url'),
            'name' => 'Instagram',
            'icon' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>',
        ),
        'twitter' => array(
            'url' => travasoft_get_setting('twitter_url'),
            'name' => 'Twitter',
            'icon' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>',
        ),
        'linkedin' => array(
            'url' => travasoft_get_setting('linkedin_url'),
            'name' => 'LinkedIn',
            'icon' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>',
        ),
        'youtube' => array(
            'url' => travasoft_get_setting('youtube_url'),
            'name' => 'YouTube',
            'icon' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>',
        ),
        'tiktok' => array(
            'url' => travasoft_get_setting('tiktok_url'),
            'name' => 'TikTok',
            'icon' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.15 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z"/></svg>',
        ),
    );

    $output = '<div class="ts-social-links" style="display:flex;gap:12px;align-items:center;">';
    foreach ($socials as $key => $social) {
        if (!empty($social['url'])) {
            if ('icons' === $atts['style']) {
                $output .= sprintf(
                    '<a href="%s" target="_blank" rel="noopener noreferrer" aria-label="%s" style="display:inline-flex;color:inherit;">%s</a>',
                    esc_url($social['url']),
                    esc_attr($social['name']),
                    $social['icon']
                );
            }
            else {
                $output .= sprintf(
                    '<a href="%s" target="_blank" rel="noopener noreferrer">%s</a>',
                    esc_url($social['url']),
                    esc_html($social['name'])
                );
            }
        }
    }
    $output .= '</div>';

    return $output;
}
add_shortcode('ts_social', 'travasoft_social_shortcode');
