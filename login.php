<?php
// Start session
session_start();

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
    $email = trim(htmlspecialchars($_POST['email']));
    $password = $_POST['password'];
    
    // Validate input
    if (empty($email) || empty($password)) {
        $response['message'] = "Email and password are required";
    } else {
        // Check if user exists
        $stmt = $conn->prepare("SELECT id, name, email, password FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            
            // Verify password
            if (password_verify($password, $user['password'])) {
                // Password is correct, create session
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_email'] = $user['email'];
                
                $response['status'] = true;
                $response['message'] = "Login successful!";
                $response['user_name'] = $user['name'];
            } else {
                $response['message'] = "Invalid password";
            }
        } else {
            $response['message'] = "User not found";
        }
        
        $stmt->close();
    }
    
    // Return JSON response for AJAX requests
    if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
        header('Content-Type: application/json');
        echo json_encode($response);
        exit;
    }
    
    // For non-AJAX requests, redirect with message
    if ($response['status']) {
        header("Location: index.php");
    } else {
        header("Location: index.php?login_error=" . urlencode($response['message']));
    }
    exit;
}
?>