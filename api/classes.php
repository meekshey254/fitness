<?php
header('Content-Type: application/json');
session_start();
require_once __DIR__ . '/../includes/Auth.php';
require_once __DIR__ . '/../includes/FitnessClass.php';
require_once __DIR__ . '/../config/database.php';

$fitnessClass = new FitnessClass($conn);

// Set default response
$response = [];
$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        // Get all classes or a specific class by ID
        if (isset($_GET['id'])) {
            $class = $fitnessClass->getClassById($_GET['id']);
            if ($class) {
                $response = ['success' => true, 'data' => $class];
            } else {
                http_response_code(404);
                $response = ['success' => false, 'message' => 'Class not found'];
            }
        } else {
            $classes = $fitnessClass->getAllClasses();
            $response = ['success' => true, 'data' => $classes];
        }
        break;
        
    case 'POST':
        // Add a new class (admin only)
        if (!Auth::isLoggedIn() || $_SESSION['user_type'] !== 'admin') {
            http_response_code(403);
            $response = ['success' => false, 'message' => 'Unauthorized'];
            break;
        }
        
        $data = json_decode(file_get_contents('php://input'), true);
        $required = ['name', 'description', 'instructor', 'schedule', 'capacity'];
        
        // Check for required fields
        $missing = array_diff($required, array_keys($data));
        if (!empty($missing)) {
            http_response_code(400);
            $response = ['success' => false, 'message' => 'Missing required fields', 'missing' => array_values($missing)];
            break;
        }
        
        $result = $fitnessClass->addClass(
            $data['name'],
            $data['description'],
            $data['instructor'],
            $data['schedule'],
            $data['capacity']
        );
        
        if ($result['success']) {
            $response = ['success' => true, 'message' => 'Class added successfully'];
        } else {
            http_response_code(400);
            $response = $result;
        }
        break;
        
    case 'PUT':
        // Update a class (admin only)
        if (!Auth::isLoggedIn() || $_SESSION['user_type'] !== 'admin') {
            http_response_code(403);
            $response = ['success' => false, 'message' => 'Unauthorized'];
            break;
        }
        
        $data = json_decode(file_get_contents('php://input'), true);
        if (!isset($_GET['id'])) {
            http_response_code(400);
            $response = ['success' => false, 'message' => 'Class ID is required'];
            break;
        }
        
        $result = $fitnessClass->updateClass(
            $_GET['id'],
            $data['name'] ?? '',
            $data['description'] ?? '',
            $data['instructor'] ?? '',
            $data['schedule'] ?? '',
            $data['capacity'] ?? 0
        );
        
        if ($result['success']) {
            $response = ['success' => true, 'message' => 'Class updated successfully'];
        } else {
            http_response_code(400);
            $response = $result;
        }
        break;
        
    case 'DELETE':
        // Delete a class (admin only)
        if (!Auth::isLoggedIn() || $_SESSION['user_type'] !== 'admin') {
            http_response_code(403);
            $response = ['success' => false, 'message' => 'Unauthorized'];
            break;
        }
        
        if (!isset($_GET['id'])) {
            http_response_code(400);
            $response = ['success' => false, 'message' => 'Class ID is required'];
            break;
        }
        
        $result = $fitnessClass->deleteClass($_GET['id']);
        if ($result['success']) {
            $response = ['success' => true, 'message' => 'Class deleted successfully'];
        } else {
            http_response_code(400);
            $response = $result;
        }
        break;
        
    default:
        http_response_code(405);
        $response = ['success' => false, 'message' => 'Method not allowed'];
        break;
}

echo json_encode($response);
?>
