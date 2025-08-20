<?php
include 'connect.php';
session_start();


$_errors = [];

if (isset($_POST['reg_submit'])) {
    // Store form data in session for repopulating the form
    $_SESSION['form_data'] = [
        'username' => $_POST['username'] ?? '',
        'email' => $_POST['email'] ?? ''
    ];
    
    // Input validation
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if (empty($username) || empty($email) || empty($password) || empty($confirm_password)) {
        $_errors[] = "Fill in all information !";
    }
    
    // Validate password match
    if ($confirm_password !== $password) {
        $_errors[] = "Passwords do not match";
    }
    
    if (count($_errors) === 0) {
        try {
            // Check if username or email already exists
            $user_check_query = "SELECT * FROM users WHERE username = ? OR email = ? LIMIT 1";
            $stmt = $conn->prepare($user_check_query);
            $stmt->bind_param("ss", $username, $email);
            $stmt->execute();
            $result = $stmt->get_result();
            $user = $result->fetch_assoc();

            if ($user['username'] === $username || $user['email'] === $email) {
                $_errors[] = "Username or email already exists";
            }
            
            if (count($_errors) === 0) {
                // Hash password
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);

                // Insert new user
                $sql = "INSERT INTO users (username, email, password) VALUES (?, ?, ?)";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("sss", $username, $email, $hashed_password);

                if ($stmt->execute()) {
                    // Clear form data from session
                    unset($_SESSION['form_data']);
                    
                    // Set success message
                    $_SESSION['success'] = "Registration successful! You can now login.";
                    
                    // Redirect to login page
                    header("Location: ../login.php");
                    exit();
                } else {
                    $_errors[] = "Error creating user. Please try again.";
                }
            }
        } catch (Exception $e) {
            $_errors[] = "An error occurred during registration. Please try again.";
            error_log("Registration error: " . $e->getMessage());
        }
    }
    
    // If we got here, there were errors
    $_SESSION['errors'] = $_errors;
    header("Location: ../register.php");
    exit();
}
