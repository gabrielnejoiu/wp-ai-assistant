<?php
/**
 * Quick API Test Script
 *
 * Access via: yoursite.com/wp-content/plugins/wp-ai-assistant/test-api.php?key=YOUR_API_KEY
 */

$api_key = isset($_GET['key']) ? $_GET['key'] : '';

if (empty($api_key)) {
    die('Please provide API key: ?key=YOUR_KEY');
}

$data = array(
    'model' => 'claude-3-5-sonnet-20241022',
    'max_tokens' => 100,
    'messages' => array(
        array(
            'role' => 'user',
            'content' => 'Say hello in 5 words or less'
        )
    )
);

$ch = curl_init('https://api.anthropic.com/v1/messages');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, array(
    'x-api-key: ' . $api_key,
    'content-type: application/json',
    'anthropic-version: 2023-06-01'
));
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

$response = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

header('Content-Type: application/json');
echo json_encode(array(
    'http_code' => $http_code,
    'response' => json_decode($response, true)
), JSON_PRETTY_PRINT);
?>
