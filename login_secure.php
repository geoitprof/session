<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if (isValidCredentials($username, $password)) {
        // Reset login attempts on successful login
        resetLoginAttempts($username);
        
        // Generate a new session ID and invalidate the old session
        session_regenerate_id(true);
        
        // Store the logged-in user's information in the session
        $_SESSION['username'] = $username;
        $_SESSION['secure'] = true;
        $_SESSION['login_time'] = time();

        // Redirect to the dashboard
        header("Location: dashboard_secure.php");
        exit();
    } else {
        // Increment failed login attempts
        incrementFailedLogin($username);
        
        // Check if account is locked
        $lockoutInfo = getLockoutInfo($username);
        if ($lockoutInfo['is_locked']) {
            $errorMessage = "Account is locked. Try again in " . $lockoutInfo['remaining_time'] . " seconds.";
        } else {
            $errorMessage = "Incorrect username or password";
        }
    }
}

function isValidCredentials($username, $password)
{
    require 'db.php';
    
    // Check if account is locked first
    $lockoutInfo = getLockoutInfo($username);
    if ($lockoutInfo['is_locked']) {
        return false;
    }
    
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

function incrementFailedLogin($username)
{
    require 'db.php';
    
    // Get current login attempts
    $stmt = $conn->prepare("SELECT login_attempts FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->bind_result($attempts);
    $stmt->fetch();
    $stmt->close();
    
    $attempts++;
    $lockoutDuration = 30; // Base lockout duration in seconds
    
    // Calculate lockout duration (30 seconds + 30 seconds per additional attempt)
    if ($attempts >= 3) {
        $lockoutDuration = 30 + (($attempts - 2) * 30);
    }
    
    // Update login attempts and lockout time
    $stmt = $conn->prepare("UPDATE users SET login_attempts = ?, locked_until = DATE_ADD(NOW(), INTERVAL ? SECOND), last_failed_login = NOW() WHERE username = ?");
    $stmt->bind_param("iis", $attempts, $lockoutDuration, $username);
    $stmt->execute();
    $stmt->close();
    
    $conn->close();
}

function resetLoginAttempts($username)
{
    require 'db.php';
    
    $stmt = $conn->prepare("UPDATE users SET login_attempts = 0, locked_until = NULL WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->close();
    
    $conn->close();
}

function getLockoutInfo($username)
{
    require 'db.php';
    
    $stmt = $conn->prepare("SELECT login_attempts, locked_until FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->bind_result($attempts, $locked_until);
    $stmt->fetch();
    $stmt->close();
    $conn->close();
    
    if ($locked_until && strtotime($locked_until) > time()) {
        $remaining = strtotime($locked_until) - time();
        return [
            'is_locked' => true,
            'remaining_time' => $remaining,
            'attempts' => $attempts
        ];
    }
    
    return [
        'is_locked' => false,
        'remaining_time' => 0,
        'attempts' => $attempts
    ];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure Login</title>
    <style>
        /* Reset and Base Styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            background: #000000;
            color: #ffffff;
            line-height: 1.6;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
        }

        /* Container */
        .login-container {
            background: #ffffff;
            border-radius: 24px;
            padding: 3rem;
            width: 100%;
            max-width: 480px;
            box-shadow: 0 20px 60px rgba(255, 255, 255, 0.1);
            border: 2px solid #e5e5e5;
        }

        /* Header */
        .login-header {
            text-align: center;
            margin-bottom: 2.5rem;
        }

        .logo {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
            margin-bottom: 1rem;
        }

        .logo-icon {
            font-size: 2.5rem;
            color: #000000;
            filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.1));
        }

        .login-header h1 {
            font-size: 2rem;
            font-weight: 700;
            color: #000000;
            margin-bottom: 0.5rem;
            letter-spacing: -0.025em;
        }

        .subtitle {
            color: #666666;
            font-size: 1rem;
            font-weight: 500;
        }

        /* Messages */
        .message {
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
            padding: 1rem 1.25rem;
            border-radius: 12px;
            margin-bottom: 1.5rem;
            font-size: 0.95rem;
            font-weight: 500;
        }

        .message-icon {
            font-size: 1.25rem;
            flex-shrink: 0;
            margin-top: 0.125rem;
        }

        .message.success {
            background: #f8f8f8;
            color: #000000;
            border: 2px solid #d4d4d4;
        }

        .message.error {
            background: #f8f8f8;
            color: #000000;
            border: 2px solid #a3a3a3;
        }

        /* Form */
        .login-form {
            margin-bottom: 2rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: #000000;
            font-size: 0.95rem;
        }

        .form-group input {
            width: 100%;
            padding: 1rem 1.25rem;
            border: 2px solid #e5e5e5;
            border-radius: 12px;
            font-size: 1rem;
            background: #ffffff;
            color: #000000;
            transition: all 0.2s ease;
            outline: none;
        }

        .form-group input:focus {
            border-color: #000000;
            box-shadow: 0 0 0 3px rgba(0, 0, 0, 0.1);
            background: #ffffff;
        }

        .form-group input::placeholder {
            color: #999999;
        }

        .submit-btn {
            width: 100%;
            padding: 1rem 1.5rem;
            background: #000000;
            color: #ffffff;
            border: none;
            border-radius: 12px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .submit-btn:hover {
            background: #333333;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
        }

        .submit-btn:active {
            transform: translateY(0);
        }

        .btn-icon {
            font-size: 1.2rem;
        }

        /* Footer Links */
        .login-footer {
            text-align: center;
            margin-bottom: 2rem;
        }

        .footer-links {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .footer-links a {
            color: #000000;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.95rem;
            transition: color 0.2s ease;
            border-bottom: 1px solid transparent;
        }

        .footer-links a:hover {
            color: #333333;
            border-bottom-color: #333333;
        }

        .footer-links .secondary {
            color: #666666;
        }

        .footer-links .secondary:hover {
            color: #333333;
        }

        .separator {
            color: #d4d4d4;
            font-weight: bold;
        }

        /* Security Features */
        .security-section {
            background: #f8f8f8;
            border-radius: 16px;
            padding: 1.5rem;
            border: 1px solid #e5e5e5;
        }

        .security-section h3 {
            color: #000000;
            margin-bottom: 1rem;
            text-align: center;
            font-size: 1.1rem;
            font-weight: 600;
        }

        .security-features {
            display: grid;
            gap: 0.75rem;
        }

        .security-feature {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem 1rem;
            background: #ffffff;
            border-radius: 10px;
            border-left: 3px solid #000000;
            font-size: 0.9rem;
            color: #000000;
        }

        .feature-icon {
            font-size: 1rem;
            flex-shrink: 0;
            color: #000000;
        }

        /* Responsive Design */
        @media (max-width: 640px) {
            .login-container {
                padding: 2rem 1.5rem;
                margin: 0.5rem;
            }

            .login-header h1 {
                font-size: 1.75rem;
            }

            .footer-links {
                flex-direction: column;
                gap: 0.5rem;
            }

            .separator {
                display: none;
            }

            .security-features {
                gap: 0.5rem;
            }

            .security-feature {
                padding: 0.6rem 0.8rem;
                font-size: 0.85rem;
            }
        }

        /* Focus States for Better Accessibility */
        .submit-btn:focus-visible,
        .footer-links a:focus-visible {
            outline: 2px solid #000000;
            outline-offset: 2px;
        }

        /* Loading State for Form Submission */
        .submit-btn:disabled {
            opacity: 0.7;
            cursor: not-allowed;
            transform: none;
            background: #666666;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <div class="logo">
                <span class="logo-icon">🔒</span>
                <h1>Secure Login</h1>
            </div>
            <p class="subtitle">Access your account with enterprise-grade security</p>
        </div>
        
        <?php if (isset($_SESSION['registration_success'])): ?>
            <div class="message success">
                <span class="message-icon">✅</span>
                <span><?php echo htmlspecialchars($_SESSION['registration_success']); ?></span>
            </div>
            <?php unset($_SESSION['registration_success']); ?>
        <?php endif; ?>
        
        <?php if (isset($errorMessage)): ?>
            <div class="message error">
                <span class="message-icon">⚠️</span>
                <span><?php echo htmlspecialchars($errorMessage); ?></span>
            </div>
        <?php endif; ?>
        
        <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" class="login-form">
            <div class="form-group">
                <label for="username">Username</label>
                <input 
                    type="text" 
                    id="username" 
                    name="username" 
                    placeholder="Enter your username" 
                    value="<?php echo isset($username) ? htmlspecialchars($username) : ''; ?>"
                    required
                    autocomplete="username"
                >
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <input 
                    type="password" 
                    id="password" 
                    name="password" 
                    placeholder="Enter your password" 
                    required
                    autocomplete="current-password"
                >
            </div>
            
            <button type="submit" class="submit-btn">
                <span class="btn-icon">🔐</span>
                Login Securely
            </button>
        </form>
        
        <div class="login-footer">
            <div class="footer-links">
                <a href="register_secure.php">Create Account</a>
                <span class="separator">•</span>
                <a href="index.php" class="secondary">Back to Home</a>
            </div>
        </div>
        
        <div class="security-section">
            <h3>🛡️ Security Features</h3>
            <div class="security-features">
                <div class="security-feature">
                    <span class="feature-icon">✅</span>
                    <span>Account Lockout Protection</span>
                </div>
                <div class="security-feature">
                    <span class="feature-icon">✅</span>
                    <span>Password Hashing & Encryption</span>
                </div>
                <div class="security-feature">
                    <span class="feature-icon">✅</span>
                    <span>Session Security & Regeneration</span>
                </div>
            </div>
        </div>
    </div>
</body>
</html>