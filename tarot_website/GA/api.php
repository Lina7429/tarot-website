<?php
header('Content-Type: application/json; charset=utf-8');
require_once 'db.php';

// Configuration
$anythingllm_host = 'http://127.0.0.1:3001';
$workspace_slug   = 'tarot';
$api_key          = '82WA3JE-N91MAY5-QQHARDZ-KCAK8ER'; // Ensure this matches test_conn.php

$anythingllm_url  = "{$anythingllm_host}/api/v1/workspace/{$workspace_slug}/chat";

// Parse front-end input
$raw_input = file_get_contents('php://input');
$input     = json_decode($raw_input, true);
$message   = trim($input['message'] ?? '');
$user_id   = $input['user_id'] ?? '';

if (empty($message)) {
    echo json_encode(['error' => 'Message is empty.']);
    exit;
}

// Prepare POST payload
$payload = json_encode([
    'message'      => $message,
    'mode'         => 'query',
    'sessionId' => 'user_session_' . $user_id // Unique ID per user/conversation
]);

$ch = curl_init($anythingllm_url);
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST           => true,
    CURLOPT_POSTFIELDS     => $payload,
    CURLOPT_TIMEOUT        => 30,
    CURLOPT_HTTPHEADER     => [
        'Content-Type: application/json',
        'Authorization: Bearer ' . trim($api_key)
    ]
]);

$response  = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curl_err  = curl_error($ch);
curl_close($ch);

// Return full response debugging
if ($http_code !== 200 || $curl_err) {
    http_response_code(500);
    echo json_encode([
        'error'       => 'Failed to reach AnythingLLM backend.',
        'target_url'  => $anythingllm_url,
        'http_code'   => $http_code,
        'curl_error'  => $curl_err,
        'raw_response'=> json_decode($response, true) ?: $response
    ]);
    exit;
}

$res_data     = json_decode($response, true);
$bot_response = $res_data['textResponse'] ?? 'No text response returned.';
$sources      = $res_data['sources'] ?? []; // Extract array of reference documents

// Save to MariaDB
if (isset($pdo)) {
    try {
        $stmt = $pdo->prepare("INSERT INTO chat_logs (user_id, user_message, bot_response) VALUES (?, ?, ?)");
        $stmt->execute([$user_id, $message, $bot_response]);
    } catch (\PDOException $e) {
        // Suppress DB logging failure to serve LLM response
    }
}

echo json_encode([
    'response' => $bot_response,
    'sources'  => $sources
]);
?>