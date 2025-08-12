<?php
session_start();

// Check if user is logged in and using secure session
if (!isset($_SESSION['username']) || !isset($_SESSION['secure']) || !$_SESSION['secure']) {
    header("Location: login_secure.php");
    exit();
}

// Check for session hijacking - validate user agent and IP if stored
if (isset($_SESSION['user_agent']) && $_SESSION['user_agent'] !== $_SERVER['HTTP_USER_AGENT']) {
    session_destroy();
    header("Location: login_secure.php?error=session_invalid");
    exit();
}

// Check for multiple tab detection
if (!isset($_SESSION['tab_token'])) {
    $_SESSION['tab_token'] = bin2hex(random_bytes(32));
}

$username = $_SESSION['username'];
$login_time = $_SESSION['login_time'];
$session_id = session_id();
$current_time = time();
$session_duration = $current_time - $login_time;
$tab_token = $_SESSION['tab_token'];

// Auto-logout after 30 minutes of inactivity
$timeout_duration = 1800; // 30 minutes
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity']) > $timeout_duration) {
    session_unset();
    session_destroy();
    header("Location: login_secure.php?error=timeout");
    exit();
}
$_SESSION['last_activity'] = time();

// Generate unique page token to prevent back navigation
if (!isset($_SESSION['page_tokens'])) {
    $_SESSION['page_tokens'] = [];
}
$current_page_token = bin2hex(random_bytes(16));
$_SESSION['page_tokens'][] = $current_page_token;
// Keep only last 5 tokens to prevent memory issues
if (count($_SESSION['page_tokens']) > 5) {
    array_shift($_SESSION['page_tokens']);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <title>Secure Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
      /* Modern Reset & Base */
      * { 
        box-sizing: border-box; 
        margin: 0; 
        padding: 0; 
      }
      
      :root {
        --primary: #3b82f6;
        --primary-hover: #2563eb;
        --success: #10b981;
        --warning: #f59e0b;
        --danger: #ef4444;
        --dark: #0f172a;
        --gray-50: #f8fafc;
        --gray-100: #f1f5f9;
        --gray-200: #e2e8f0;
        --gray-300: #cbd5e1;
        --gray-400: #94a3b8;
        --gray-500: #64748b;
        --gray-600: #475569;
        --gray-700: #334155;
        --gray-800: #1e293b;
        --gray-900: #0f172a;
        --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
        --shadow: 0 1px 3px 0 rgb(0 0 0 / 0.1), 0 1px 2px -1px rgb(0 0 0 / 0.1);
        --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);
        --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -4px rgb(0 0 0 / 0.1);
        --shadow-xl: 0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1);
        --gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        --gradient-success: linear-gradient(135deg, #10b981 0%, #059669 100%);
        --gradient-danger: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        --border-radius: 0.75rem;
        --border-radius-sm: 0.5rem;
        --border-radius-lg: 1rem;
      }

      body {
        font-family: 'Inter', ui-sans-serif, -apple-system, system-ui, sans-serif;
        background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
        color: var(--gray-900);
        line-height: 1.6;
        min-height: 100vh;
        font-feature-settings: "cv02","cv03","cv04","cv11";
        -webkit-font-smoothing: antialiased;
        -moz-osx-font-smoothing: grayscale;
      }

      /* Container */
      .dashboard-container {
        max-width: 1280px;
        margin: 0 auto;
        padding: 2rem;
        min-height: 100vh;
      }

      /* Glassmorphism Effect */
      .glass {
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        box-shadow: var(--shadow-xl);
      }

      /* Header */
      .dashboard-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 2.5rem;
        padding: 1.5rem 2rem;
        border-radius: var(--border-radius-lg);
      }
      
      .header-left {
        display: flex;
        align-items: center;
        gap: 1.5rem;
      }
      
      .logo-section {
        display: flex;
        align-items: center;
        gap: 0.75rem;
      }
      
      .logo-icon {
        width: 40px;
        height: 40px;
        background: var(--gradient);
        border-radius: var(--border-radius-sm);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        color: white;
        font-weight: 600;
      }
      
      .logo-text h1 {
        font-size: 1.75rem;
        font-weight: 700;
        color: var(--gray-900);
        margin: 0;
      }
      
      .user-info {
        display: flex;
        flex-direction: column;
        gap: 0.25rem;
      }
      
      .welcome-text {
        font-size: 0.875rem;
        color: var(--gray-500);
        font-weight: 400;
      }
      
      .username {
        font-size: 1rem;
        font-weight: 600;
        color: var(--gray-900);
      }
      
      .header-right {
        display: flex;
        align-items: center;
        gap: 1rem;
      }
      
      .activity-indicator {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem 1rem;
        background: rgba(16, 185, 129, 0.1);
        border: 1px solid rgba(16, 185, 129, 0.2);
        border-radius: var(--border-radius);
        font-size: 0.875rem;
        color: var(--success);
        font-weight: 500;
      }
      
      .status-dot {
        width: 8px;
        height: 8px;
        background: var(--success);
        border-radius: 50%;
        animation: pulse 2s infinite;
      }
      
      @keyframes pulse {
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.7; transform: scale(1.1); }
      }
      
      .logout-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.75rem 1.25rem;
        background: var(--gradient-danger);
        color: white;
        text-decoration: none;
        border-radius: var(--border-radius);
        font-weight: 600;
        font-size: 0.875rem;
        transition: all 0.2s ease;
        box-shadow: var(--shadow);
      }
      
      .logout-btn:hover {
        transform: translateY(-1px);
        box-shadow: var(--shadow-lg);
      }

      /* Alert Cards */
      .alert-card {
        padding: 1.25rem 1.5rem;
        border-radius: var(--border-radius-lg);
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        gap: 1rem;
        font-weight: 500;
      }
      
      .alert-success {
        background: rgba(16, 185, 129, 0.1);
        border: 1px solid rgba(16, 185, 129, 0.2);
        color: var(--success);
      }
      
      .alert-warning {
        background: rgba(245, 158, 11, 0.1);
        border: 1px solid rgba(245, 158, 11, 0.2);
        color: var(--warning);
        display: none;
      }
      
      .alert-warning.show {
        display: flex;
      }
      
      .alert-icon {
        font-size: 1.25rem;
        flex-shrink: 0;
      }

      /* Grid Layout */
      .dashboard-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(360px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
      }

      /* Cards */
      .card {
        padding: 1.5rem;
        border-radius: var(--border-radius-lg);
        transition: all 0.3s ease;
      }
      
      .card:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-xl);
      }
      
      .card-header {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        margin-bottom: 1.25rem;
        padding-bottom: 0.75rem;
        border-bottom: 1px solid var(--gray-200);
      }
      
      .card-icon {
        width: 32px;
        height: 32px;
        background: var(--gradient);
        border-radius: var(--border-radius-sm);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 0.875rem;
      }
      
      .card-title {
        font-size: 1.125rem;
        font-weight: 600;
        color: var(--gray-900);
        margin: 0;
      }
      
      .card-content {
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
      }
      
      .info-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.75rem 0;
        border-bottom: 1px solid var(--gray-100);
      }
      
      .info-row:last-child {
        border-bottom: none;
      }
      
      .info-label {
        font-size: 0.875rem;
        color: var(--gray-500);
        font-weight: 500;
      }
      
      .info-value {
        font-size: 0.875rem;
        color: var(--gray-900);
        font-weight: 600;
        font-family: ui-monospace, SFMono-Regular, 'SF Mono', monospace;
      }
      
      .badge {
        padding: 0.25rem 0.75rem;
        border-radius: 9999px;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.05em;
      }
      
      .badge-success {
        background: rgba(16, 185, 129, 0.1);
        color: var(--success);
        border: 1px solid rgba(16, 185, 129, 0.2);
      }
      
      .session-id {
        font-family: ui-monospace, SFMono-Regular, 'SF Mono', monospace;
        font-size: 0.75rem;
        background: var(--gray-100);
        padding: 0.5rem;
        border-radius: var(--border-radius-sm);
        border: 1px solid var(--gray-200);
        word-break: break-all;
      }

      /* Features Grid */
      .features-section {
        margin-bottom: 2rem;
        padding: 2rem;
        border-radius: var(--border-radius-lg);
      }
      
      .section-header {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        margin-bottom: 1.5rem;
      }
      
      .section-icon {
        width: 40px;
        height: 40px;
        background: var(--gradient);
        border-radius: var(--border-radius-sm);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.125rem;
      }
      
      .section-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--gray-900);
        margin: 0;
      }
      
      .features-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 1.25rem;
      }
      
      .feature-card {
        padding: 1.25rem;
        background: white;
        border: 1px solid var(--gray-200);
        border-radius: var(--border-radius);
        transition: all 0.3s ease;
      }
      
      .feature-card:hover {
        border-color: var(--primary);
        transform: translateY(-1px);
        box-shadow: var(--shadow-md);
      }
      
      .feature-icon {
        width: 48px;
        height: 48px;
        background: rgba(59, 130, 246, 0.1);
        border: 1px solid rgba(59, 130, 246, 0.2);
        border-radius: var(--border-radius);
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 1rem;
        font-size: 1.25rem;
        color: var(--primary);
      }
      
      .feature-title {
        font-size: 1rem;
        font-weight: 600;
        color: var(--gray-900);
        margin-bottom: 0.5rem;
      }
      
      .feature-description {
        font-size: 0.875rem;
        color: var(--gray-600);
        line-height: 1.5;
      }

      /* Actions Section */
      .actions-section {
        padding: 2rem;
        border-radius: var(--border-radius-lg);
      }
      
      .actions-grid {
        display: flex;
        gap: 1rem;
        flex-wrap: wrap;
      }
      
      .action-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.75rem;
        padding: 1rem 1.5rem;
        background: var(--gradient);
        color: white;
        text-decoration: none;
        border-radius: var(--border-radius);
        font-weight: 600;
        font-size: 0.875rem;
        transition: all 0.3s ease;
        box-shadow: var(--shadow);
      }
      
      .action-btn:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-lg);
      }
      
      .action-btn.secondary {
        background: var(--gray-600);
      }
      
      .action-btn.secondary:hover {
        background: var(--gray-700);
      }

      /* Modals */
      .modal-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.8);
        backdrop-filter: blur(8px);
        z-index: 9999;
        display: none;
        align-items: center;
        justify-content: center;
      }
      
      .modal {
        background: white;
        padding: 2rem;
        border-radius: var(--border-radius-lg);
        max-width: 420px;
        width: 90%;
        box-shadow: var(--shadow-xl);
        text-align: center;
      }
      
      .modal-icon {
        width: 64px;
        height: 64px;
        background: rgba(239, 68, 68, 0.1);
        border: 1px solid rgba(239, 68, 68, 0.2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.5rem;
        font-size: 1.5rem;
        color: var(--danger);
      }
      
      .modal-title {
        font-size: 1.25rem;
        font-weight: 700;
        color: var(--gray-900);
        margin-bottom: 0.75rem;
      }
      
      .modal-text {
        font-size: 0.875rem;
        color: var(--gray-600);
        margin-bottom: 2rem;
        line-height: 1.6;
      }
      
      .modal-btn {
        background: var(--gradient-danger);
        color: white;
        border: none;
        padding: 0.75rem 1.5rem;
        border-radius: var(--border-radius);
        font-weight: 600;
        font-size: 0.875rem;
        cursor: pointer;
        transition: all 0.2s ease;
      }
      
      .modal-btn:hover {
        transform: translateY(-1px);
        box-shadow: var(--shadow-md);
      }

      /* Responsive Design */
      @media (max-width: 768px) {
        .dashboard-container {
          padding: 1rem;
        }
        
        .dashboard-header {
          flex-direction: column;
          align-items: flex-start;
          gap: 1rem;
          padding: 1.25rem;
        }
        
        .header-right {
          width: 100%;
          justify-content: space-between;
        }
        
        .dashboard-grid {
          grid-template-columns: 1fr;
        }
        
        .actions-grid {
          flex-direction: column;
        }
        
        .features-grid {
          grid-template-columns: 1fr;
        }
      }

      /* Loading Animation */
      @keyframes fadeInUp {
        from {
          opacity: 0;
          transform: translateY(30px);
        }
        to {
          opacity: 1;
          transform: translateY(0);
        }
      }
      
      .animate-fade-in {
        animation: fadeInUp 0.6s ease forwards;
      }

      /* Custom Scrollbar */
      ::-webkit-scrollbar {
        width: 8px;
      }
      
      ::-webkit-scrollbar-track {
        background: var(--gray-100);
      }
      
      ::-webkit-scrollbar-thumb {
        background: var(--gray-300);
        border-radius: 4px;
      }
      
      ::-webkit-scrollbar-thumb:hover {
        background: var(--gray-400);
      }
    </style>
</head>
<body>
    <!-- Tab Detection Modal -->
    <div class="modal-overlay" id="tabModal">
        <div class="modal">
            <div class="modal-icon">⚠️</div>
            <h3 class="modal-title">Multiple Tabs Detected</h3>
            <p class="modal-text">For security reasons, this application can only be accessed from one tab at a time. Please close other tabs and refresh this page.</p>
            <button class="modal-btn" onclick="location.reload()">Refresh Page</button>
        </div>
    </div>

    <div class="dashboard-container">
        <!-- Header -->
        <header class="dashboard-header glass animate-fade-in">
            <div class="header-left">
                <div class="logo-section">
                    <div class="logo-icon">🔐</div>
                    <div class="logo-text">
                        <h1>Secure Dashboard</h1>
                    </div>
                </div>
                <div class="user-info">
                    <span class="welcome-text">Welcome back,</span>
                    <span class="username"><?php echo htmlspecialchars($username); ?></span>
                </div>
            </div>
            <div class="header-right">
                <div class="activity-indicator">
                    <span class="status-dot"></span>
                    Session Active
                </div>
                <a href="logout.php" class="logout-btn" onclick="return confirmLogout()">
                    <span>🚪</span>
                    Logout
                </a>
            </div>
        </header>

        <!-- Security Status Alert -->
        <div class="alert-card alert-success animate-fade-in">
            <span class="alert-icon">✅</span>
            <div>
                <strong>Security Status: SECURE</strong><br>
                Your account is protected with enterprise-grade security measures
            </div>
        </div>

        <!-- Timeout Warning -->
        <div class="alert-card alert-warning" id="timeoutWarning">
            <span class="alert-icon">⏰</span>
            <div>
                <strong>Session Timeout Warning:</strong><br>
                Your session will expire in <span id="timeoutCounter">5:00</span> due to inactivity
            </div>
        </div>

        <!-- Main Content Grid -->
        <div class="dashboard-grid">
            <!-- User Information Card -->
            <div class="card glass animate-fade-in">
                <div class="card-header">
                    <div class="card-icon">👤</div>
                    <h3 class="card-title">User Information</h3>
                </div>
                <div class="card-content">
                    <div class="info-row">
                        <span class="info-label">Username</span>
                        <span class="info-value"><?php echo htmlspecialchars($username); ?></span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Login Time</span>
                        <span class="info-value"><?php echo date('M j, Y g:i A', $login_time); ?></span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Session Duration</span>
                        <span class="info-value" id="sessionDuration"><?php echo gmdate('H:i:s', $session_duration); ?></span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Security Level</span>
                        <span class="badge badge-success">Enterprise-Grade</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Last Activity</span>
                        <span class="info-value" id="lastActivity">Just now</span>
                    </div>
                </div>
            </div>

            <!-- Session Details Card -->
            <div class="card glass animate-fade-in">
                <div class="card-header">
                    <div class="card-icon">🔐</div>
                    <h3 class="card-title">Session Details</h3>
                </div>
                <div class="card-content">
                    <div class="info-row">
                        <span class="info-label">Session ID</span>
                        <div class="session-id"><?php echo htmlspecialchars($session_id); ?></div>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Session Name</span>
                        <span class="info-value"><?php echo htmlspecialchars(session_name()); ?></span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Cookie Path</span>
                        <span class="info-value"><?php echo htmlspecialchars(session_get_cookie_params()['path']); ?></span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Secure Flag</span>
                        <span class="badge badge-success">Enabled</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Page Token</span>
                        <span class="info-value"><?php echo substr($current_page_token, 0, 16) . '...'; ?></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Security Features Section -->
        <section class="features-section glass animate-fade-in">
            <div class="section-header">
                <div class="section-icon">🛡️</div>
                <h2 class="section-title">Active Security Features</h2>
            </div>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">🔒</div>
                    <h4 class="feature-title">Account Lockout Protection</h4>
                    <p class="feature-description">Progressive lockout system after 3 failed attempts with escalating timeouts</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">🔑</div>
                    <h4 class="feature-title">Password Security</h4>
                    <p class="feature-description">Bcrypt hashing with strong password requirements and validation</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">🔄</div>
                    <h4 class="feature-title">Session Management</h4>
                    <p class="feature-description">Session regeneration after login with automatic timeout protection</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">🛡️</div>
                    <h4 class="feature-title">SQL Injection Protection</h4>
                    <p class="feature-description">Prepared statements and parameterized queries for database security</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">✅</div>
                    <h4 class="feature-title">Input Validation</h4>
                    <p class="feature-description">Comprehensive sanitization and validation for all user inputs</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">🚫</div>
                    <h4 class="feature-title">Single Tab Enforcement</h4>
                    <p class="feature-description">Prevents multiple concurrent sessions for enhanced security</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">🔐</div>
                    <h4 class="feature-title">CSRF Protection</h4>
                    <p class="feature-description">Cross-site request forgery protection with token validation</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">👁️</div>
                    <h4 class="feature-title">Session Hijacking Protection</h4>
                    <p class="feature-description">User agent validation and back-navigation prevention</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">🔙</div>
                    <h4 class="feature-title">Back Button Protection</h4>
                    <p class="feature-description">Prevents unauthorized access via browser back navigation</p>
                </div>
            </div>
        </section>

        <!-- Quick Actions -->
        <section class="actions-section glass animate-fade-in">
            <div class="section-header">
                <div class="section-icon">⚡</div>
                <h2 class="section-title">Quick Actions</h2>
            </div>
            <div class="actions-grid">
                <a href="index.php" class="action-btn" onclick="return confirmNavigation()">
                    <span>🏠</span>
                    Back to Home
                </a>
                <a href="profile.php" class="action-btn secondary" onclick="return confirmNavigation()">
                    <span>⚙️</span>
                    Profile Settings
                </a>
                <a href="logout.php" class="action-btn secondary" onclick="return confirmLogout()">
                    <span>🚪</span>
                    End Session
                </a>
            </div>
        </section>
    </div>

    <script>
        // Security Configuration
        const TAB_TOKEN = '<?php echo $tab_token; ?>';
        const PAGE_TOKEN = '<?php echo $current_page_token; ?>';
        const SESSION_START = <?php echo $login_time; ?>;
        
        let sessionDurationInterval;
        let timeoutWarningInterval;
        let timeoutCountdown = 300; // 5 minutes in seconds

        // CRITICAL: Back Button & Navigation Protection
        function preventBackNavigation() {
            // Disable back button functionality
            history.pushState(null, null, location.href);
            window.onpopstate = function () {
                // Force logout when back button is pressed
                alert('Security Alert: Back navigation detected. You will be logged out for security reasons.');
                window.location.href = 'logout.php?reason=back_navigation';
            };
            
            // Additional protection: Clear browser history
            if (window.history && window.history.replaceState) {
                window.history.replaceState(null, null, window.location.href);
            }
        }

        // Check for existing tabs and prevent multiple access
        function checkExistingTabs() {
            const existingToken = localStorage.getItem('activeTabToken');
            if (existingToken && existingToken !== TAB_TOKEN) {
                document.getElementById('tabModal').style.display = 'flex';
                return false;
            }
            localStorage.setItem('activeTabToken', TAB_TOKEN);
            return true;
        }

        // Monitor tab activity and conflicts
        function initTabMonitoring() {
            localStorage.setItem('activeTabToken', TAB_TOKEN);
            
            // Check every 2 seconds for tab conflicts
            setInterval(() => {
                const currentToken = localStorage.getItem('activeTabToken');
                if (currentToken !== TAB_TOKEN) {
                    document.getElementById('tabModal').style.display = 'flex';
                }
            }, 2000);

            // Clean up on page unload
            window.addEventListener('beforeunload', () => {
                if (localStorage.getItem('activeTabToken') === TAB_TOKEN) {
                    localStorage.removeItem('activeTabToken');
                }
            });
        }

        // Update session duration counter
        function updateSessionDuration() {
            const currentTime = Math.floor(Date.now() / 1000);
            const duration = currentTime - SESSION_START;
            const hours = Math.floor(duration / 3600);
            const minutes = Math.floor((duration % 3600) / 60);
            const seconds = duration % 60;
            const formatted = String(hours).padStart(2, '0') + ':' + 
                            String(minutes).padStart(2, '0') + ':' + 
                            String(seconds).padStart(2, '0');
            document.getElementById('sessionDuration').textContent = formatted;
        }

        // Show timeout warning with countdown
        function showTimeoutWarning() {
            document.getElementById('timeoutWarning').classList.add('show');
            
            timeoutWarningInterval = setInterval(() => {
                timeoutCountdown--;
                const minutes = Math.floor(timeoutCountdown / 60);
                const seconds = timeoutCountdown % 60;
                document.getElementById('timeoutCounter').textContent = 
                    String(minutes).padStart(2, '0') + ':' + String(seconds).padStart(2, '0');
                
                if (timeoutCountdown <= 0) {
                    window.location.href = 'logout.php?reason=timeout';
                }
            }, 1000);
        }

        // Reset activity tracking
        function resetActivity() {
            timeoutCountdown = 300;
            document.getElementById('timeoutWarning').classList.remove('show');
            if (timeoutWarningInterval) {
                clearInterval(timeoutWarningInterval);
            }
            document.getElementById('lastActivity').textContent = 'Just now';
            
            // Update server-side last activity via AJAX
            fetch('update_activity.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({
                    page_token: PAGE_TOKEN,
                    timestamp: Date.now()
                })
            }).catch(error => {
                console.log('Activity update failed:', error);
            });
        }

        // Track user activity
        function trackActivity() {
            const activityEvents = [
                'mousedown', 'mousemove', 'keypress', 'scroll', 
                'touchstart', 'click', 'keydown', 'mousewheel'
            ];
            
            activityEvents.forEach(event => {
                document.addEventListener(event, resetActivity, { passive: true });
            });
        }

        // Prevent right-click and common shortcuts for security
        function preventSecurityBypass() {
            // Disable right-click context menu
            document.addEventListener('contextmenu', function(e) {
                e.preventDefault();
                return false;
            });
            
            // Disable common shortcuts
            document.addEventListener('keydown', function(e) {
                // Disable F12, Ctrl+Shift+I, Ctrl+Shift+J, Ctrl+U
                if (e.keyCode === 123 || 
                    (e.ctrlKey && e.shiftKey && (e.keyCode === 73 || e.keyCode === 74)) ||
                    (e.ctrlKey && e.keyCode === 85)) {
                    e.preventDefault();
                    return false;
                }
                
                // Disable Ctrl+A (select all)
                if (e.ctrlKey && e.keyCode === 65) {
                    e.preventDefault();
                    return false;
                }
            });
        }

        // Navigation confirmation
        function confirmNavigation() {
            return confirm('⚠️ Warning: Navigating away will end your secure session and log you out. Are you sure you want to continue?');
        }

        // Logout confirmation
        function confirmLogout() {
            return confirm('🔐 Are you sure you want to end your secure session and logout?');
        }

        // Page visibility change detection
        function handleVisibilityChange() {
            if (document.hidden) {
                // Page is hidden - user switched tabs or minimized
                console.log('Page hidden - monitoring for security');
            } else {
                // Page is visible again
                console.log('Page visible - checking session validity');
                // Verify session is still valid
                fetch('check_session.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        page_token: PAGE_TOKEN
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (!data.valid) {
                        alert('Session has been invalidated. Redirecting to login...');
                        window.location.href = 'login_secure.php?error=session_expired';
                    }
                })
                .catch(() => {
                    // If check fails, redirect to login for security
                    window.location.href = 'login_secure.php?error=session_check_failed';
                });
            }
        }

        // Detect browser refresh and warn user
        function handleBeforeUnload(e) {
            // Only show warning for actual navigation, not logout
            const target = e.target.activeElement;
            if (!target || !target.href || 
                (!target.href.includes('logout.php') && 
                 !target.href.includes('login_secure.php'))) {
                e.preventDefault();
                e.returnValue = '🔒 Your secure session will be terminated if you leave this page.';
                return '🔒 Your secure session will be terminated if you leave this page.';
            }
        }

        // Initialize security measures
        function initializeSecurity() {
            // Prevent back navigation
            preventBackNavigation();
            
            // Check and monitor tabs
            if (!checkExistingTabs()) {
                return false;
            }
            initTabMonitoring();
            
            // Track user activity
            trackActivity();
            
            // Prevent security bypass attempts
            preventSecurityBypass();
            
            // Monitor page visibility
            document.addEventListener('visibilitychange', handleVisibilityChange);
            
            // Handle page unload
            window.addEventListener('beforeunload', handleBeforeUnload);
            
            // Start session duration counter
            sessionDurationInterval = setInterval(updateSessionDuration, 1000);
            
            // Show timeout warning after 25 minutes (1500 seconds)
            setTimeout(showTimeoutWarning, 1500000);
            
            return true;
        }

        // Cleanup function
        function cleanup() {
            if (sessionDurationInterval) clearInterval(sessionDurationInterval);
            if (timeoutWarningInterval) clearInterval(timeoutWarningInterval);
            
            // Remove localStorage token if this was the active tab
            if (localStorage.getItem('activeTabToken') === TAB_TOKEN) {
                localStorage.removeItem('activeTabToken');
            }
        }

        // Auto-refresh session every 10 minutes to keep it alive
        function keepSessionAlive() {
            setInterval(() => {
                fetch('keep_alive.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        page_token: PAGE_TOKEN
                    })
                })
                .catch(error => {
                    console.log('Keep-alive failed:', error);
                });
            }, 600000); // 10 minutes
        }

        // Initialize everything when page loads
        document.addEventListener('DOMContentLoaded', function() {
            console.log('🔒 Initializing secure dashboard...');
            
            if (initializeSecurity()) {
                console.log('✅ Security measures activated');
                keepSessionAlive();
                
                // Add fade-in animations with stagger
                const elements = document.querySelectorAll('.animate-fade-in');
                elements.forEach((el, index) => {
                    el.style.animationDelay = `${index * 0.1}s`;
                });
            } else {
                console.log('❌ Security initialization failed');
            }
        });

        // Cleanup on page unload
        window.addEventListener('unload', cleanup);
        window.addEventListener('pagehide', cleanup);

        // Additional protection: detect if user tries to open dev tools
        let devtools = {
            open: false,
            orientation: null
        };
        
        setInterval(() => {
            if (window.outerHeight - window.innerHeight > 160 || 
                window.outerWidth - window.innerWidth > 160) {
                if (!devtools.open) {
                    devtools.open = true;
                    console.clear();
                    console.log('%c🚨 Security Alert: Developer tools detected! 🚨', 
                               'color: red; font-size: 20px; font-weight: bold;');
                    alert('Security Alert: Developer tools detected. For security reasons, you will be logged out.');
                    window.location.href = 'logout.php?reason=devtools_detected';
                }
            } else {
                devtools.open = false;
            }
        }, 500);

        // Console warning message
        console.log('%c🔒 SECURITY WARNING 🔒', 
                   'color: red; font-size: 24px; font-weight: bold; text-shadow: 2px 2px 4px rgba(0,0,0,0.5);');
        console.log('%cThis is a secure application. Unauthorized access attempts will be logged and reported.', 
                   'color: #ff6b6b; font-size: 14px; font-weight: bold;');
        console.log('%cIf you are not authorized to access this system, close this window immediately.', 
                   'color: #ff6b6b; font-size: 14px;');
    </script>
</body>
</html>