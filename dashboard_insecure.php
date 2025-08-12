<?php
session_start();

// Check if user is logged in and using insecure session
if (!isset($_SESSION['username']) || !isset($_SESSION['secure']) || $_SESSION['secure']) {
    header("Location: login_insecure.php");
    exit();
}

$username = $_SESSION['username'];
$login_time = $_SESSION['login_time'];
$session_id = session_id();
$current_time = time();
$session_duration = $current_time - $login_time;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Insecure Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <style>
      /* Minimalist Reset */
      * { box-sizing: border-box; margin: 0; padding: 0; }
      body {
        font-family: ui-sans-serif, -apple-system, Segoe UI, Roboto, Helvetica, Arial, sans-serif;
        background: #f6f7f9;
        color: #1f2937;
        line-height: 1.55;
      }
      .dashboard { max-width: 1040px; margin: 0 auto; padding: 24px; }

      /* Header */
      .dashboard-header { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 24px; }
      .header-content { display: flex; align-items: center; gap: 16px; }
      .header-logo { display: flex; align-items: center; gap: 10px; }
      .logo-icon { font-size: 22px; }
      .header-logo h1 { font-size: 22px; font-weight: 700; color: #111827; }
      .header-user { color: #6b7280; font-size: 14px; }
      .header-user .username { color: #111827; font-weight: 700; }
      .header-actions { display: flex; gap: 8px; }
      .logout-btn { display: inline-flex; align-items: center; gap: 8px; text-decoration: none; background: #ef4444; color: #fff; padding: 8px 14px; border-radius: 8px; font-weight: 600; font-size: 14px; }
      .btn-icon { font-size: 14px; }

      /* Cards - flat, no blur, minimal elevation */
      .status-card, .info-card, .features-section, .actions-section {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        padding: 16px 18px;
      }
      .status-card { margin-bottom: 18px; }
      .status-card.secure { border-left: 4px solid #16a34a; }
      .status-card.insecure { border-left: 4px solid #dc2626; }
      .status-header { display: flex; align-items: center; gap: 12px; }
      .status-icon { font-size: 20px; }
      .status-info h2 { font-size: 16px; font-weight: 700; color: #0f172a; margin-bottom: 2px; }
      .status-info p { color: #6b7280; font-size: 14px; }

      /* Grid */
      .dashboard-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 16px; margin-bottom: 18px; }
      .card-header { display: flex; align-items: center; gap: 8px; margin-bottom: 12px; padding-bottom: 8px; border-bottom: 1px solid #f3f4f6; }
      .card-icon { font-size: 16px; }
      .card-header h3 { font-size: 15px; font-weight: 700; color: #111827; }
      .card-content { display: flex; flex-direction: column; gap: 8px; }
      .info-item { display: flex; justify-content: space-between; align-items: center; padding: 8px 0; }
      .info-label { color: #6b7280; font-size: 13px; text-transform: none; letter-spacing: 0; }
      .info-value { color: #111827; font-weight: 600; font-size: 14px; text-align: right; }
      .session-id { font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace; font-size: 12px; background: #f9fafb; padding: 2px 6px; border-radius: 6px; border: 1px solid #e5e7eb; }
      .security-badge { background: #fee2e2; color: #991b1b; padding: 2px 8px; border-radius: 999px; border: 1px solid #fecaca; font-size: 12px; font-weight: 700; }

      /* Features */
      .features-section h3 { font-size: 15px; font-weight: 700; color: #111827; margin-bottom: 12px; text-align: left; }
      .features-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 12px; }
      .feature-card { background: #fff; border: 1px solid #e5e7eb; border-radius: 10px; padding: 12px; }
      .feature-icon { font-size: 18px; margin-bottom: 6px; }
      .feature-card h4 { margin: 0 0 4px; font-size: 14px; color: #111827; }
      .feature-card p { margin: 0; color: #6b7280; font-size: 13px; }

      /* Actions */
      .actions-section h3 { font-size: 15px; font-weight: 700; color: #111827; margin-bottom: 10px; }
      .action-buttons { display: flex; gap: 8px; flex-wrap: wrap; }
      .action-btn { display: inline-flex; align-items: center; gap: 8px; text-decoration: none; background: #111827; color: #fff; padding: 10px 14px; border-radius: 8px; font-weight: 600; font-size: 14px; }
      .action-btn.secondary { background: #6b7280; }

      /* Responsive */
      @media (max-width: 768px) {
        .dashboard { padding: 16px; }
        .dashboard-header { flex-direction: column; align-items: flex-start; }
        .action-buttons { flex-direction: column; }
        .info-value { text-align: left; }
      }
    </style>
</head>
<body>
    <div class="dashboard">
        <!-- Header Section -->
        <div class="dashboard-header">
            <div class="header-content">
                <div class="header-logo">
                    <span class="logo-icon">⚠️</span>
                    <h1>Insecure Dashboard</h1>
                </div>
                <div class="header-user">
                    <span class="user-greeting">Welcome,</span>
                    <span class="username"><?php echo htmlspecialchars($username); ?></span>
                </div>
            </div>
            <div class="header-actions">
                <a href="logout.php" class="logout-btn">
                    <span class="btn-icon">🚪</span>
                    Logout
                </a>
            </div>
        </div>

        <!-- Security Status Card -->
        <div class="status-card insecure">
            <div class="status-header">
                <div class="status-icon">❌</div>
                <div class="status-info">
                    <h2>Security Status: INSECURE</h2>
                    <p>This environment is intentionally vulnerable for learning purposes.</p>
                </div>
            </div>
        </div>

        <!-- Main Content Grid -->
        <div class="dashboard-grid">
            <!-- User Information Card -->
            <div class="info-card">
                <div class="card-header">
                    <span class="card-icon">👤</span>
                    <h3>User Information</h3>
                </div>
                <div class="card-content">
                    <div class="info-item">
                        <span class="info-label">Username</span>
                        <span class="info-value"><?php echo htmlspecialchars($username); ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Login Time</span>
                        <span class="info-value"><?php echo date('M j, Y g:i A', $login_time); ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Session Duration</span>
                        <span class="info-value"><?php echo gmdate('H:i:s', $session_duration); ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Security Level</span>
                        <span class="info-value security-badge">Vulnerable</span>
                    </div>
                </div>
            </div>

            <!-- Session Details Card -->
            <div class="info-card">
                <div class="card-header">
                    <span class="card-icon">🔐</span>
                    <h3>Session Details</h3>
                </div>
                <div class="card-content">
                    <div class="info-item">
                        <span class="info-label">Session ID</span>
                        <span class="info-value session-id"><?php echo htmlspecialchars($session_id); ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Session Name</span>
                        <span class="info-value"><?php echo htmlspecialchars(session_name()); ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Cookie Path</span>
                        <span class="info-value"><?php echo htmlspecialchars(session_get_cookie_params()['path']); ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Secure Flag</span>
                        <span class="info-value security-badge">Disabled</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Vulnerabilities Section -->
        <div class="features-section">
            <h3>🚨 Known Vulnerabilities</h3>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">🔓</div>
                    <h4>No Account Lockout</h4>
                    <p>Repeated failed logins are not throttled or blocked.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">🧾</div>
                    <h4>Plain Text Passwords</h4>
                    <p>Passwords may be stored or handled without hashing.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">🪪</div>
                    <h4>Session Fixation</h4>
                    <p>Session IDs are not regenerated on authentication.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">🐞</div>
                    <h4>SQL Injection Risk</h4>
                    <p>User input may not be parameterized before queries.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">⚠️</div>
                    <h4>No Input Validation</h4>
                    <p>Insufficient sanitization allows malformed input.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">🔁</div>
                    <h4>Weak Session Management</h4>
                    <p>Cookies lack secure attributes; hijacking is easier.</p>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="actions-section">
            <h3>Quick Actions</h3>
            <div class="action-buttons">
                <a href="index.php" class="action-btn">
                    <span class="btn-icon">🏠</span>
                    Back to Home
                </a>
                <a href="logout.php" class="action-btn secondary">
                    <span class="btn-icon">🚪</span>
                    End Session
                </a>
            </div>
        </div>
    </div>
</body>
</html>
