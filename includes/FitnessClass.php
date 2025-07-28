<?php
require_once __DIR__ . '/../config/database.php';

class FitnessClass {
    private $conn;
    
    public function __construct($conn) {
        $this->conn = $conn;
    }
    
    // Get all classes
    public function getAllClasses() {
        $sql = "SELECT * FROM classes WHERE is_active = 1";
        $result = $this->conn->query($sql);
        
        $classes = [];
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                $classes[] = $row;
            }
        }
        
        return $classes;
    }
    
    // Get class by ID
    public function getClassById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM classes WHERE id = ? AND is_active = 1");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 1) {
            return $result->fetch_assoc();
        }
        
        return null;
    }
    
    // Add a new class (admin only)
    public function addClass($name, $description, $instructor, $schedule, $capacity) {
        if (!Auth::isLoggedIn() || $_SESSION['user_type'] !== 'admin') {
            return ['success' => false, 'message' => 'Unauthorized'];
        }
        
        $stmt = $this->conn->prepare("INSERT INTO classes (name, description, instructor, schedule, capacity) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssi", $name, $description, $instructor, $schedule, $capacity);
        
        if ($stmt->execute()) {
            return ['success' => true, 'message' => 'Class added successfully'];
        } else {
            return ['success' => false, 'message' => 'Failed to add class'];
        }
    }
    
    // Update a class (admin only)
    public function updateClass($id, $name, $description, $instructor, $schedule, $capacity) {
        if (!Auth::isLoggedIn() || $_SESSION['user_type'] !== 'admin') {
            return ['success' => false, 'message' => 'Unauthorized'];
        }
        
        $stmt = $this->conn->prepare("UPDATE classes SET name = ?, description = ?, instructor = ?, schedule = ?, capacity = ? WHERE id = ?");
        $stmt->bind_param("ssssii", $name, $description, $instructor, $schedule, $capacity, $id);
        
        if ($stmt->execute()) {
            return ['success' => true, 'message' => 'Class updated successfully'];
        } else {
            return ['success' => false, 'message' => 'Failed to update class'];
        }
    }
    
    // Delete a class (admin only)
    public function deleteClass($id) {
        if (!Auth::isLoggedIn() || $_SESSION['user_type'] !== 'admin') {
            return ['success' => false, 'message' => 'Unauthorized'];
        }
        
        // Soft delete by setting is_active to 0
        $stmt = $this->conn->prepare("UPDATE classes SET is_active = 0 WHERE id = ?");
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            return ['success' => true, 'message' => 'Class deleted successfully'];
        } else {
            return ['success' => false, 'message' => 'Failed to delete class'];
        }
    }
    
    // Register user for a class
    public function registerForClass($userId, $classId) {
        if (!Auth::isLoggedIn()) {
            return ['success' => false, 'message' => 'Please log in to register for classes'];
        }
        
        // Check if class exists and has available spots
        $class = $this->getClassById($classId);
        if (!$class) {
            return ['success' => false, 'message' => 'Class not found'];
        }
        
        // Check if already registered
        $stmt = $this->conn->prepare("SELECT id FROM class_registrations WHERE user_id = ? AND class_id = ?");
        $stmt->bind_param("ii", $userId, $classId);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) {
            return ['success' => false, 'message' => 'Already registered for this class'];
        }
        
        // Register for class
        $stmt = $this->conn->prepare("INSERT INTO class_registrations (user_id, class_id, registration_date) VALUES (?, ?, NOW())");
        $stmt->bind_param("ii", $userId, $classId);
        
        if ($stmt->execute()) {
            return ['success' => true, 'message' => 'Successfully registered for class'];
        } else {
            return ['success' => false, 'message' => 'Failed to register for class'];
        }
    }
}
?>
