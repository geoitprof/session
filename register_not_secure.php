<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $email = $_POST['email'];
    
    $errors = [];
    
    // Basic validation (minimal)
    if (empty($username)) {
        $errors[] = "Username is required";
    }
    
    if (empty($password)) {
        $errors[] = "Password is required";
    }
    
    if ($password !== $confirm_password) {
        $errors[] = "Passwords do not match";
    }
    
    if (empty($email)) {
        $errors[] = "Email is required";
    }
    
    // If no errors, create the user (VULNERABLE CODE)
    if (empty($errors)) {
        require 'db.php';
        
        // VULNERABILITY: No password hashing - storing plain text passwords
        // VULNERABILITY: No input sanitization
        // VULNERABILITY: SQL injection possible if not using prepared statements
        
        // Check if username already exists (vulnerable way)
        $check_query = "SELECT id FROM users WHERE username = '$username'";
        $result = $conn->query($check_query);
        
        if ($result->num_rows > 0) {
            $errors[] = "Username already exists";
        } else {
            // Insert new user (vulnerable way)
            $insert_query = "INSERT INTO users (username, password_hash, email, created_at) VALUES ('$username', '$password', '$email', NOW())";
            
            if ($conn->query($insert_query)) {
                // Set success message and redirect to login
                $_SESSION['registration_success'] = "Registration successful! You can now login with your new account.";
                header("Location: session_not_secure.php");
                exit();
            } else {
                $errors[] = "Registration failed. Please try again.";
            }
        }
        
        $conn->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Insecure Registration</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <div class="page-container">
        <div class="header">
            <h1><i class="fas fa-user-plus"></i> Insecure Registration</h1>
            <p>This form demonstrates common security vulnerabilities</p>
        </div>
        
        <div class="main-content">
            <div class="login-container">
                <div class="login-box insecure-login-box">
                    <div class="box-header">
                        <i class="fas fa-user-plus"></i>
                        <h2>Create Account (Vulnerable)</h2>
                    </div>
                    
                    <div class="warning-banner">
                        <i class="fas fa-exclamation-triangle"></i>
                        <strong>⚠️ WARNING: This is an intentionally vulnerable registration form!</strong><br>
                        • Passwords are stored in plain text<br>
                        • No input validation or sanitization<br>
                        • Vulnerable to SQL injection<br>
                        • No CSRF protection
                    </div>
                    
                    <?php if (!empty($errors)) : ?>
                        <div class="error-message">
                            <i class="fas fa-exclamation-triangle"></i>
                            <strong>Registration Errors:</strong><br>
                            <?php foreach ($errors as $error) : ?>
                                • <?php echo $error; ?><br>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (isset($successMessage)) : ?>
                        <div class="success-message">
                            <i class="fas fa-check-circle"></i>
                            <?php echo $successMessage; ?>
                        </div>
                    <?php endif; ?>
                    
                    <form method="post" action="<?php echo $_SERVER["PHP_SELF"]; ?>" class="login-form">
                        <div class="form-row">
                            <label for="username">Username:</label>
                            <input type="text" id="username" name="username" value="<?php echo isset($username) ? $username : ''; ?>" required>
                        </div>
                        
                        <div class="form-row">
                            <label for="email">Email:</label>
                            <input type="email" id="email" name="email" value="<?php echo isset($email) ? $email : ''; ?>" required>
                        </div>
                        
                        <div class="form-row">
                            <label for="password">Password:</label>
                            <input type="password" id="password" name="password" required>
                        </div>
                        
                        <div class="form-row">
                            <label for="confirm_password">Confirm Password:</label>
                            <input type="password" id="confirm_password" name="confirm_password" required>
                        </div>
                        
                        <div class="form-row">
                            <button type="submit" class="btn-login insecure-btn">
                                <i class="fas fa-user-plus"></i>
                                Create Account (Vulnerable)
                            </button>
                        </div>
                    </form>
                    
                    <div class="form-links">
                        <a href="session_not_secure.php" class="link-login">Already have an account? Login</a>
                        <a href="index.php" class="link-home">Back to Home</a>
                    </div>
                </div>
                
                <div class="info-box insecure-info">
                    <h3><i class="fas fa-bug"></i> Security Vulnerabilities</h3>
                    <ul>
                        <li><i class="fas fa-times"></i> Plain text password storage</li>
                        <li><i class="fas fa-times"></i> No input validation</li>
                        <li><i class="fas fa-times"></i> SQL injection vulnerable</li>
                        <li><i class="fas fa-times"></i> No CSRF protection</li>
                        <li><i class="fas fa-times"></i> Weak security measures</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
