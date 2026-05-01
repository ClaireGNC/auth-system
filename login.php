<?php
session_start();

// Connects to the config.php
require_once 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Captures and sanitizes inputs
    $username = htmlspecialchars(trim($_POST['username']));
    $password = $_POST['password']; 
    
    $errors = [];

    // Validate fields
    if (empty($username) || empty($password)) {
        $errors[] = "Please fill in all fields.";
    }

    // Check database if there are no initial validation errors
    if (empty($errors)) {
        
        // Prepare a SQL query using Prepared Statements to prevent SQL Injection
        $sql = "SELECT id, username, password FROM users WHERE username = ? OR email = ?";
        $stmt = $conn->prepare($sql);
        
        $stmt->bind_param("ss", $username, $username);
        $stmt->execute();
        $result = $stmt->get_result();

        // Fetches user record if it already exists
        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();

            // Passowrd Verification
            if (password_verify($password, $user['password'])) {
                
                // If the password is correct it proceeds to the next location
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                
                // Redirect to welcome.php
                header("Location: welcome.php");
                exit();
            } else {
                $errors[] = "Invalid username or password.";
            }
        } else {
            $errors[] = "Invalid username or password.";
        }
        
        $stmt->close();
    }

    // If we reach here, there was an error. Store errors in session and redirect back to index.php
    $_SESSION['login_errors'] = $errors;
    header("Location: index.php");
    exit();
}
?>