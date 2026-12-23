<?php
if (! defined('ABSPATH')) exit; // Exit if accessed directly

/*
 * [meethour_webinar room="MH1234567890"] embeds a webinar (Webinar plan) for site visitors.
 *
 * Attributes:
 *   room   - the webinar's meeting ID (required).
 *   role   - visitor (default, watch only), participant, presenter or panelist. moderator is never issued here:
 *            the site owner joins as moderator from the meeting page.
 *   style  - CSS for the iframe.
 *
 * Signed-in WordPress users join with their name and email; others join as "Guest". The join link is made per page
 * view with the API's webinar token endpoint, so the site's API credentials never reach the browser.
 */
add_shortcode('meethour_webinar', 'mhvconf_meethour_webinar_shortcode');

function mhvconf_meethour_webinar_shortcode($atts)
{
    $atts = shortcode_atts(array(
        'room'  => '',
        'role'  => 'visitor',
        'style' => 'width: 100%; height: 80vh; border: 0;',
    ), $atts, 'meethour_webinar');

    $room = sanitize_text_field($atts['room']);
    if ($room === '') {
        return '';
    }
    $role = in_array($atts['role'], array('visitor', 'participant', 'presenter', 'panelist'), true) ? $atts['role'] : 'visitor';

    $params = array('room' => $room, 'role' => $role, 'name' => 'Guest');
    $user = wp_get_current_user();
    if ($user && $user->exists()) {
        $params['name'] = $user->display_name;
        $params['email'] = $user->user_email;
        $params['user_id'] = 'wp-' . $user->ID;
    }

    $response = mhvconf_meethour_api(function ($client) use ($params) {
        return $client->webinars->webinarToken($params);
    });
    // The admin notice that mhvconf_meethour_api() saves is not shown on the front end.
    delete_transient('meethour_error_message');

    $join_url = is_array($response) && ! empty($response['joinURL']) ? $response['joinURL'] : '';
    if ($join_url === '') {
        return current_user_can('manage_options')
            ? '<p>' . esc_html__('Meet Hour: this webinar could not be loaded. Check the room ID, that the account has the Webinar plan, and the access token on the Meet Hour page.', 'meethour') . '</p>'
            : '';
    }

    return '<iframe allow="camera; microphone; display-capture; autoplay; clipboard-write; fullscreen" src="' . esc_url($join_url) . '" style="' . esc_attr($atts['style']) . '" allowfullscreen="true"></iframe>';
}
