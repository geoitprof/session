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
                header("Location: login_insecure.php");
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
</head>
<body>
    <div class="form-container">
        <div class="form-header">
            <div class="form-logo">
                <span class="logo-icon">🚨</span>
                <h1>Vulnerable Registration</h1>
            </div>
            <p class="form-subtitle">This form has intentionally vulnerable features</p>
        </div>
        
        <div class="message error">
            <span class="message-icon">⚠️</span>
            <div class="error-list">
                <strong>⚠️ WARNING: This is an intentionally vulnerable registration form!</strong>
                <div class="error-item">• Passwords are stored in plain text</div>
                <div class="error-item">• No input validation or sanitization</div>
                <div class="error-item">• Vulnerable to SQL injection</div>
                <div class="error-item">• No CSRF protection</div>
                <div class="error-item">• Weak password requirements</div>
            </div>
        </div>
        
        <?php if (!empty($errors)) : ?>
            <div class="message error">
                <span class="message-icon">❌</span>
                <div class="error-list">
                    <strong>Registration Errors:</strong>
                    <?php foreach ($errors as $error) : ?>
                        <div class="error-item">• <?php echo $error; ?></div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
        
        <form method="post" action="<?php echo $_SERVER["PHP_SELF"]; ?>" class="registration-form">
            <div class="form-row">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" placeholder="Choose a username" value="<?php echo isset($username) ? $username : ''; ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" placeholder="Enter your email" value="<?php echo isset($email) ? $email : ''; ?>" required>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Create a password (any password)" required>
                </div>
                
                <div class="form-group">
                    <label for="confirm_password">Confirm Password</label>
                    <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirm your password" required>
                </div>
            </div>
            
            <button type="submit" class="form-submit">
                <span class="btn-icon">🚨</span>
                Create Account (Vulnerable)
            </button>
        </form>
        
        <div class="form-footer">
            <div class="form-links">
                <a href="login_insecure.php" class="link-primary">Already have an account? Login</a>
                <span class="separator">•</span>
                <a href="index.php" class="link-secondary">Back to Home</a>
            </div>
        </div>
        
        <div class="security-info">
            <h3>🚨 Vulnerability Details</h3>
            <div class="security-features">
                <div class="security-feature">
                    <span class="feature-icon">❌</span>
                    <span>Plain Text Password Storage</span>
                </div>
                <div class="security-feature">
                    <span class="feature-icon">❌</span>
                    <span>SQL Injection Vulnerable</span>
                </div>
                <div class="security-feature">
                    <span class="feature-icon">❌</span>
                    <span>No Input Sanitization</span>
                </div>
                <div class="security-feature">
                    <span class="feature-icon">❌</span>
                    <span>No CSRF Protection</span>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
