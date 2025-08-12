<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if (isValidCredentials($username, $password)) {
        // Store the logged-in user's information in the session
        $_SESSION['username'] = $username;
        $_SESSION['secure'] = false;
        $_SESSION['login_time'] = time();

        // Redirect to the dashboard or home page upon successful login
        header("Location: not_secure_dashboard.php");
        exit();
    } else {
        $errorMessage = "Incorrect username or password";
    }
}

function isValidCredentials($username, $password)
{
    require 'db.php';
    $stmt = $conn->prepare("SELECT password_hash FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->bind_result($hash);
    if ($stmt->fetch() && password_verify($password, $hash)) {
        $stmt->close();
        $conn->close();
        return true;
    }
    $stmt->close();
    $conn->close();
    return false;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Insecure Login</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <div class="page-container">
        <div class="header">
            <h1><i class="fas fa-exclamation-triangle"></i> Insecure Login System</h1>
            <p>This system demonstrates common security vulnerabilities</p>
        </div>
        
        <div class="main-content">
            <div class="login-container">
                <div class="login-box insecure-login-box">
                    <div class="box-header">
                        <i class="fas fa-unlock"></i>
                        <h2>Insecure Login</h2>
                    </div>
                    
                    <?php if (isset($_SESSION['registration_success'])) : ?>
                        <div class="success-message">
                            <i class="fas fa-check-circle"></i>
                            <?php echo htmlspecialchars($_SESSION['registration_success']); ?>
                        </div>
                        <?php unset($_SESSION['registration_success']); ?>
                    <?php endif; ?>
                    
                    <div class="warning-banner">
                        <i class="fas fa-exclamation-triangle"></i>
                        <strong>⚠️ WARNING: This is an intentionally vulnerable login form!</strong><br>
                        • No account lockout protection<br>
                        • Vulnerable to brute force attacks<br>
                        • Weak session management<br>
                        • No rate limiting
                    </div>
                    
                    <?php if (isset($errorMessage)) : ?>
                        <div class="error-message">
                            <i class="fas fa-exclamation-triangle"></i>
                            <?php echo $errorMessage; ?>
                        </div>
                    <?php endif; ?>
                    
                    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" class="login-form">
                        <div class="form-row">
                            <label for="username">Username:</label>
                            <input type="text" id="username" name="username" required>
                        </div>
                        
                        <div class="form-row">
                            <label for="password">Password:</label>
                            <input type="password" id="password" name="password" required>
                        </div>
                        
                        <div class="form-row">
                            <button type="submit" class="btn-login insecure-btn">
                                <i class="fas fa-sign-in-alt"></i>
                                Login (Vulnerable)
                            </button>
                        </div>
                    </form>
                    
                    <div class="form-links">
                        <a href="register_not_secure.php" class="link-register">Create Account</a>
                        <a href="index.php" class="link-home">Back to Home</a>
                    </div>
                </div>
                
                <div class="info-box insecure-info">
                    <h3><i class="fas fa-bug"></i> Known Vulnerabilities</h3>
                    <ul>
                        <li><i class="fas fa-times"></i> No account lockout</li>
                        <li><i class="fas fa-times"></i> Weak password policies</li>
                        <li><i class="fas fa-times"></i> Session fixation</li>
                        <li><i class="fas fa-times"></i> No brute force protection</li>
                        <li><i class="fas fa-times"></i> Vulnerable to attacks</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
