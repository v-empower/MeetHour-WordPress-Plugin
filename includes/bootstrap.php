<?php
if (! defined('ABSPATH')) exit; // Exit if accessed directly

/*
 * Loads the Meet Hour PHP SDK once for the whole plugin and keeps the API access token fresh.
 */

if (! is_readable(MEETHOUR_PLUGIN_FILE . 'vendor/autoload.php')) {
    add_action('admin_notices', function () {
        echo '<div class="notice notice-error"><p>' . esc_html__('Meet Hour: the plugin\'s vendor folder is missing. Reinstall the plugin, or run "composer install" in its folder.', 'meethour') . '</p></div>';
    });
    return;
}
require_once MEETHOUR_PLUGIN_FILE . 'vendor/autoload.php';
define('MEETHOUR_SDK_LOADED', true);

use MeetHourApp\Client\MeetHourClient;
use MeetHourApp\Exceptions\MeetHourException;

/**
 * Saves the tokens of a login or refresh response. expires_in is turned into an absolute time, so expiry can be
 * checked without another call.
 *
 * @param array|object $response
 */
function mhvconf_meethour_store_tokens($response)
{
    $response = (array) $response;
    if (empty($response['access_token'])) {
        return;
    }
    update_option('meethour_access_token', $response['access_token']);
    if (! empty($response['refresh_token'])) {
        update_option('meethour_refresh_token', $response['refresh_token']);
    }
    if (! empty($response['expires_in'])) {
        update_option('meethour_access_token_expirey', $response['expires_in']);
        update_option('meethour_access_token_expires_at', time() + (int) $response['expires_in']);
    }
}

/**
 * The Meet Hour API address. https://api.meethour.io unless the site sets the MEETHOUR_BASE_URL constant in
 * wp-config.php (for a staging or self-hosted API) or changes it with the 'mhvconf_meethour_base_url' filter.
 */
function mhvconf_meethour_base_url(): string
{
    $base_url = defined('MEETHOUR_BASE_URL') && MEETHOUR_BASE_URL ? (string) MEETHOUR_BASE_URL : 'https://api.meethour.io';

    return rtrim((string) apply_filters('mhvconf_meethour_base_url', $base_url), '/');
}

/**
 * A MeetHourClient with the saved credentials and tokens.
 */
function mhvconf_meethour_client(): MeetHourClient
{
    return new MeetHourClient(array_filter([
        'client_id' => get_option('meethour_client_id', ''),
        'client_secret' => get_option('meethour_client_secret', ''),
        'access_token' => get_option('meethour_access_token', ''),
        'refresh_token' => get_option('meethour_refresh_token', ''),
        'user_agent' => 'meethour-wordpress/' . MEETHOUR_PLUGIN_VERSION,
        'base_url' => mhvconf_meethour_base_url(),
    ], function ($value) {
        return $value !== '' && $value !== null;
    }));
}

/**
 * The access token for API calls. When the saved token expires within five minutes it is refreshed first with the
 * refresh token, so meetings keep syncing after the first token expires.
 */
function mhvconf_meethour_access_token(): string
{
    $token = (string) get_option('meethour_access_token', '');
    $expires_at = (int) get_option('meethour_access_token_expires_at', 0);
    $refresh_token = (string) get_option('meethour_refresh_token', '');

    if ($token !== '' && $refresh_token !== '' && $expires_at > 0 && $expires_at - 300 < time()) {
        try {
            mhvconf_meethour_store_tokens(mhvconf_meethour_client()->refreshToken(['refresh_token' => $refresh_token]));
            $token = (string) get_option('meethour_access_token', '');
        } catch (MeetHourException $e) {
            set_transient('meethour_error_message', 'Meet Hour: the access token could not be refreshed (' . $e->getMessage() . '). Generate a new one on the Meet Hour page.', 30);
        }
    }

    return $token;
}

/**
 * Runs an API call with a fresh client. Returns the response, or null after saving the error for the admin notice.
 *
 * @param callable $call function (MeetHourClient $client): array
 * @return array|null
 */
function mhvconf_meethour_api(callable $call)
{
    try {
        $client = mhvconf_meethour_client()->setAccessToken(mhvconf_meethour_access_token());
        $response = $call($client);
        if ($client->getAccessToken() !== get_option('meethour_access_token', '')) {
            // The client refreshed the token after a 401: keep the new pair.
            mhvconf_meethour_store_tokens(['access_token' => $client->getAccessToken(), 'refresh_token' => $client->getRefreshToken()]);
        }

        return $response;
    } catch (MeetHourException $e) {
        set_transient('meethour_error_message', 'Meet Hour: ' . $e->getMessage(), 30);

        return null;
    }
}

/**
 * The 1.x MHApiService, for the screens that still use it. Since PHP SDK 1.2 a request that cannot reach the API
 * throws MHApiException instead of returning null. This wrapper catches it, saves the error for the admin notice and
 * returns a failed response object ({success: false, message}), the shape those screens already check.
 */
final class MHVConf_Legacy_Api
{
    /** @var \MeetHourApp\Services\MHApiService */
    private $service;

    public function __construct(string $base_url)
    {
        $this->service = new \MeetHourApp\Services\MHApiService($base_url);
    }

    public function __call(string $name, array $arguments)
    {
        try {
            return $this->service->$name(...$arguments);
        } catch (MeetHourException $e) {
            set_transient('meethour_error_message', 'Meet Hour: ' . $e->getMessage(), 30);

            return (object) ['success' => false, 'message' => $e->getMessage()];
        }
    }
}

/**
 * The 1.x API service, wrapped so that a network failure shows an admin notice instead of a fatal error.
 */
function mhvconf_meethour_legacy_api(): MHVConf_Legacy_Api
{
    return new MHVConf_Legacy_Api(mhvconf_meethour_base_url());
}

/**
 * Stops an admin AJAX request that comes without the capability or a valid nonce.
 */
function mhvconf_meethour_check_ajax(string $nonce_action)
{
    if (! current_user_can('manage_options')) {
        wp_send_json_error('Not allowed.', 403);
    }
    check_ajax_referer($nonce_action, 'nonce');
}
