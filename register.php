<?php
// Include database configuration
require_once 'config.php';

// Initialize response array
$response = array(
    'status' => false,
    'message' => ''
);

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data and sanitize
    $name = trim(htmlspecialchars($_POST['regName']));
    $email = trim(htmlspecialchars($_POST['regEmail']));
    $password = $_POST['regPassword'];
    $confirmPassword = $_POST['regConfirmPassword'];
    
    // Validate input
    if (empty($name) || empty($email) || empty($password) || empty($confirmPassword)) {
        $response['message'] = "All fields are required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $response['message'] = "Invalid email format";
    } elseif (strlen($password) < 6) {
        $response['message'] = "Password must be at least 6 characters long";
    } elseif ($password !== $confirmPassword) {
        $response['message'] = "Passwords do not match";
    } else {
        // Check if email already exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $response['message'] = "Email already exists. Please use a different email or login.";
        } else {
            // Hash password
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            
            // Insert user into database
            $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $name, $email, $hashedPassword);
            
            if ($stmt->execute()) {
                $response['status'] = true;
                $response['message'] = "Registration successful! Please login.";
            } else {
                $response['message'] = "Error: " . $stmt->error;
            }
            
            $stmt->close();
        }
    }
    
    // Return JSON response for AJAX requests
    if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
        header('Content-Type: application/json');
        echo json_encode($response);
        exit;
    }
    
    // For non-AJAX requests, redirect with message
    if ($response['status']) {
        header("Location: index.php?register_success=1");
    } else {
        header("Location: index.php?register_error=" . urlencode($response['message']));
    }
    exit;
}
?>