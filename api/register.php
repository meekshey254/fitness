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
if (!isset($data['username']) || !isset($data['email']) || !isset($data['password'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Missing required fields']);
    exit();
}

// Sanitize input
$username = sanitize_input($data['username']);
$email = sanitize_input($data['email']);
$password = $data['password']; // Password will be hashed in the Auth class

// Register user
$result = $auth->register($username, $email, $password);

if ($result['success']) {
    // Auto-login after registration
    $loginResult = $auth->login($email, $password);
    if ($loginResult['success']) {
        echo json_encode([
            'success' => true, 
            'message' => 'Registration and login successful',
            'user_type' => $loginResult['user_type']
        ]);
    } else {
        echo json_encode([
            'success' => true, 
            'message' => 'Registration successful. Please log in.'
        ]);
    }
} else {
    http_response_code(400);
    echo json_encode($result);
}
?>
