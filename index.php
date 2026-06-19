<?php
/**
 * SHA256 Hash Webservice
 * 
 * Receives POST parameters:
 * - value: The string to hash
 * - salt: The salt to append before hashing
 * 
 * Returns JSON response with the SHA256 hash
 */

header('Content-Type: application/json; charset=utf-8');

// Check if request method is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'error' => 'Method Not Allowed',
        'message' => 'This endpoint only accepts POST requests'
    ]);
    exit;
}

// Get POST parameters
$value = $_POST['value'] ?? null;
$salt = $_POST['salt'] ?? null;

// Validate parameters
if ($value === null || $value === '') {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'error' => 'Bad Request',
        'message' => 'The "value" parameter is required and cannot be empty'
    ]);
    exit;
}

if ($salt === null) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'error' => 'Bad Request',
        'message' => 'The "salt" parameter is required'
    ]);
    exit;
}

// Generate hash with salt
$hashInput = $value . $salt;
$hash = hash('sha256', $hashInput);

// Return success response
http_response_code(200);
echo json_encode([
    'success' => true,
    'hash' => $hash,
    'algorithm' => 'SHA256',
    'input_length' => strlen($hashInput),
    'value_length' => strlen($value),
    'salt_length' => strlen($salt)
]);
?>
