<?php
/**
 * Test which Claude models are available with your API key
 *
 * Run this via browser: yoursite.com/wp-content/plugins/wp-ai-assistant/test-models.php
 */

// Load WordPress
define('WP_USE_THEMES', false);
require_once(__DIR__ . '/../../../wp-load.php');

$api_key = get_option('wpai_claude_api_key');

if (empty($api_key)) {
    die('API key not set. Please add it in WP AI Assistant settings.');
}

$models_to_test = array(
    'claude-3-5-sonnet-20241022',
    'claude-3-5-sonnet-20240620',
    'claude-3-opus-20240229',
    'claude-3-sonnet-20240229',
    'claude-3-haiku-20240307',
);

echo "<h1>Testing Claude Models</h1>";
echo "<p>Testing which models work with your API key...</p>";

foreach ($models_to_test as $model) {
    echo "<h3>Testing: $model</h3>";

    $response = wp_remote_post('https://api.anthropic.com/v1/messages', array(
        'headers' => array(
            'x-api-key'          => $api_key,
            'content-type'       => 'application/json',
            'anthropic-version'  => '2023-06-01'
        ),
        'body'    => wp_json_encode(array(
            'model'      => $model,
            'max_tokens' => 50,
            'messages'   => array(
                array(
                    'role'    => 'user',
                    'content' => 'Say hello'
                )
            )
        )),
        'timeout' => 30
    ));

    $code = wp_remote_retrieve_response_code($response);
    $body = wp_remote_retrieve_body($response);
    $data = json_decode($body, true);

    if ($code === 200) {
        echo "<p style='color: green;'>✓ <strong>WORKS!</strong> Response: " . esc_html($data['content'][0]['text']) . "</p>";
    } else {
        $error = isset($data['error']['message']) ? $data['error']['message'] : 'Unknown error';
        echo "<p style='color: red;'>✗ Failed (Code $code): " . esc_html($error) . "</p>";
    }

    echo "<hr>";
}

echo "<h3>Recommendation</h3>";
echo "<p>Use the first model that shows '✓ WORKS!' above in your plugin settings.</p>";
