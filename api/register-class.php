<?php
header('Content-Type: application/json');
session_start();
require_once __DIR__ . '/../includes/Auth.php';
require_once __DIR__ . '/../includes/FitnessClass.php';
require_once __DIR__ . '/../config/database.php';

// Check if user is logged in
if (!Auth::isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Please log in to register for classes']);
    exit();
}

$fitnessClass = new FitnessClass($conn);
$userId = $_SESSION['user_id'];

// Only handle POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit();
}

// Get JSON input
$data = json_decode(file_get_contents('php://input'), true);

// Validate input
if (!isset($data['class_id'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Class ID is required']);
    exit();
}

$classId = (int)$data['class_id'];

// Register user for the class
$result = $fitnessClass->registerForClass($userId, $classId);

if (!$result['success']) {
    http_response_code(400);
}

echo json_encode($result);
?>
