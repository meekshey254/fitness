<?php
header('Content-Type: application/json');
session_start();
require_once __DIR__ . '/../includes/Auth.php';
require_once __DIR__ . '/../config/database.php';

$auth = new Auth($conn);

// Only handle POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit();
}

// Get JSON input
$data = json_decode(file_get_contents('php://input'), true);

// Validate input
if (!isset($data['email']) || !isset($data['password'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Email and password are required']);
    exit();
}

$email = $data['email'];
$password = $data['password'];

// Attempt to log in
$result = $auth->login($email, $password);

if ($result['success']) {
    echo json_encode([
        'success' => true, 
        'message' => 'Login successful',
        'user_type' => $result['user_type']
    ]);
} else {
    http_response_code(401);
    echo json_encode($result);
}
?>
