<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $email = trim($_POST['email']);
    
    $errors = [];
    
    // Validation
    if (empty($username)) {
        $errors[] = "Username is required";
    } elseif (strlen($username) < 3 || strlen($username) > 20) {
        $errors[] = "Username must be between 3 and 20 characters";
    } elseif (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
        $errors[] = "Username can only contain letters, numbers, and underscores";
    }
    
    if (empty($password)) {
        $errors[] = "Password is required";
    } elseif (strlen($password) < 8) {
        $errors[] = "Password must be at least 8 characters long";
    } elseif (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]/', $password)) {
        $errors[] = "Password must contain at least one uppercase letter, one lowercase letter, one number, and one special character";
    }
    
    if ($password !== $confirm_password) {
        $errors[] = "Passwords do not match";
    }
    
    if (empty($email)) {
        $errors[] = "Email is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format";
    }
    
    // Check if username already exists
    if (empty($errors)) {
        require 'db.php';
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();
        
        if ($stmt->num_rows > 0) {
            $errors[] = "Username already exists";
        }
        $stmt->close();
        
        // Check if email already exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        
        if ($stmt->num_rows > 0) {
            $errors[] = "Email already exists";
        }
        $stmt->close();
        $conn->close();
    }
    
    // If no errors, create the user
    if (empty($errors)) {
        require 'db.php';
        
        // Hash the password
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        
        // Insert new user
        $stmt = $conn->prepare("INSERT INTO users (username, password_hash, email, created_at) VALUES (?, ?, ?, NOW())");
        $stmt->bind_param("sss", $username, $password_hash, $email);
        
        if ($stmt->execute()) {
            // Set success message and redirect to login
            $_SESSION['registration_success'] = "Registration successful! You can now login with your new account.";
            header("Location: login_secure.php");
            exit();
        } else {
            $errors[] = "Registration failed. Please try again.";
        }
        
        $stmt->close();
        $conn->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Secure Registration</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="form-container">
        <div class="form-header">
            <div class="form-logo">
                <span class="logo-icon">👤</span>
                <h1>Create Account</h1>
            </div>
            <p class="form-subtitle">Join with enterprise-grade security protection</p>
        </div>
        
        <?php if (!empty($errors)) : ?>
            <div class="message error">
                <span class="message-icon">❌</span>
                <div class="error-list">
                    <strong>Registration Errors:</strong>
                    <?php foreach ($errors as $error) : ?>
                        <div class="error-item">• <?php echo htmlspecialchars($error); ?></div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
        
        <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" class="registration-form">
            <div class="form-row">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" placeholder="Choose a username" value="<?php echo isset($username) ? htmlspecialchars($username) : ''; ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" placeholder="Enter your email" value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>" required>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Create a strong password" required>
                </div>
                
                <div class="form-group">
                    <label for="confirm_password">Confirm Password</label>
                    <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirm your password" required>
                </div>
            </div>
            
            <button type="submit" class="form-submit">
                <span class="btn-icon">✅</span>
                Create Account
            </button>
        </form>
        
        <div class="form-footer">
            <div class="form-links">
                <a href="login_secure.php" class="link-primary">Already have an account? Login</a>
                <span class="separator">•</span>
                <a href="index.php" class="link-secondary">Back to Home</a>
            </div>
        </div>
        
        <div class="security-info">
            <h3>🔒 Security Standards</h3>
            <div class="security-features">
                <div class="security-feature">
                    <span class="feature-icon">✅</span>
                    <span>Strong Password Requirements</span>
                </div>
                <div class="security-feature">
                    <span class="feature-icon">✅</span>
                    <span>Email Validation</span>
                </div>
                <div class="security-feature">
                    <span class="feature-icon">✅</span>
                    <span>Input Sanitization</span>
                </div>
                <div class="security-feature">
                    <span class="feature-icon">✅</span>
                    <span>Secure Password Storage</span>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
