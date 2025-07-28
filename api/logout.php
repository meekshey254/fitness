<?php
header('Content-Type: application/json');
session_start();
require_once __DIR__ . '/../includes/Auth.php';

// Destroy the session
Auth::logout();

echo json_encode(['success' => true, 'message' => 'Logout successful']);
?>
