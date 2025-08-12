<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Session Security Demo</title>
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
        }

        /* Container */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
        }

        /* Hero Section */
        .hero {
            text-align: center;
            padding: 4rem 0 6rem;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.1) 0%, rgba(255, 255, 255, 0.05) 100%);
            border-radius: 32px;
            margin-bottom: 4rem;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .hero-logo {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .logo-icon {
            font-size: 4rem;
            filter: drop-shadow(0 4px 8px rgba(255, 255, 255, 0.1));
        }

        .hero h1 {
            font-size: 3.5rem;
            font-weight: 800;
            color: #ffffff;
            margin-bottom: 1rem;
            letter-spacing: -0.02em;
        }

        .hero-subtitle {
            font-size: 1.25rem;
            color: #cccccc;
            max-width: 600px;
            margin: 0 auto 3rem;
            font-weight: 400;
        }

        .hero-stats {
            display: flex;
            justify-content: center;
            gap: 3rem;
            margin-top: 2rem;
        }

        .stat {
            text-align: center;
        }

        .stat-number {
            font-size: 2rem;
            font-weight: 700;
            color: #ffffff;
            display: block;
        }

        .stat-label {
            font-size: 0.9rem;
            color: #999999;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            font-weight: 600;
        }

        /* Success Message */
        .message {
            background: rgba(255, 255, 255, 0.95);
            color: #000000;
            border-radius: 16px;
            padding: 1.5rem 2rem;
            margin-bottom: 2rem;
            display: flex;
            align-items: center;
            gap: 1rem;
            border: 1px solid #e5e5e5;
        }

        .message-icon {
            font-size: 1.5rem;
            flex-shrink: 0;
        }

        /* Systems Grid */
        .systems-section {
            margin-bottom: 4rem;
        }

        .section-header {
            text-align: center;
            margin-bottom: 3rem;
        }

        .section-title {
            font-size: 2.5rem;
            font-weight: 700;
            color: #ffffff;
            margin-bottom: 1rem;
        }

        .section-subtitle {
            font-size: 1.1rem;
            color: #cccccc;
            max-width: 500px;
            margin: 0 auto;
        }

        .systems-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(450px, 1fr));
            gap: 2rem;
            margin-bottom: 4rem;
        }

        /* System Cards */
        .system-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 24px;
            padding: 2.5rem;
            border: 2px solid;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .system-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #000000 0%, #666666 100%);
        }

        .system-card.secure {
            border-color: #000000;
        }

        .system-card.insecure {
            border-color: #666666;
        }

        .system-card.insecure::before {
            background: linear-gradient(90deg, #666666 0%, #999999 100%);
        }

        .system-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(255, 255, 255, 0.1);
        }

        .card-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .card-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
            display: block;
        }

        .card-header h2 {
            font-size: 1.75rem;
            color: #000000;
            margin-bottom: 0.5rem;
            font-weight: 700;
        }

        .card-header p {
            color: #666666;
            font-size: 1rem;
        }

        /* Features List */
        .card-features {
            margin-bottom: 2rem;
        }

        .feature {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 1rem;
            margin-bottom: 0.75rem;
            background: #f8f8f8;
            border-radius: 12px;
            border-left: 4px solid #000000;
            transition: all 0.2s ease;
        }

        .feature.vulnerable {
            background: #f5f5f5;
            border-left-color: #666666;
        }

        .feature:hover {
            background: #f0f0f0;
            transform: translateX(4px);
        }

        .feature-icon {
            font-size: 1.1rem;
            flex-shrink: 0;
        }

        .feature span:last-child {
            color: #000000;
            font-weight: 500;
        }

        /* Action Buttons */
        .card-actions {
            display: flex;
            gap: 1rem;
            justify-content: center;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 1rem 2rem;
            border-radius: 12px;
            font-weight: 600;
            font-size: 1rem;
            text-decoration: none;
            transition: all 0.2s ease;
            border: 2px solid;
            min-width: 120px;
        }

        .btn-primary {
            background: #000000;
            color: #ffffff;
            border-color: #000000;
        }

        .btn-primary:hover {
            background: #333333;
            border-color: #333333;
            transform: translateY(-2px);
        }

        .btn-outline {
            background: transparent;
            color: #000000;
            border-color: #000000;
        }

        .btn-outline:hover {
            background: #000000;
            color: #ffffff;
        }

        .btn-danger {
            background: #666666;
            color: #ffffff;
            border-color: #666666;
        }

        .btn-danger:hover {
            background: #333333;
            border-color: #333333;
            transform: translateY(-2px);
        }

        .btn-warning {
            background: transparent;
            color: #666666;
            border-color: #666666;
        }

        .btn-warning:hover {
            background: #666666;
            color: #ffffff;
        }

        /* Learning Objectives */
        .objectives-section {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 24px;
            padding: 3rem;
            margin-bottom: 3rem;
            border: 1px solid #e5e5e5;
        }

        .objectives-section h3 {
            text-align: center;
            font-size: 2rem;
            color: #000000;
            margin-bottom: 2.5rem;
            font-weight: 700;
        }

        .objectives-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
        }

        .objective {
            text-align: center;
            padding: 2rem 1.5rem;
            background: #f8f8f8;
            border-radius: 16px;
            border: 1px solid #e5e5e5;
            transition: all 0.3s ease;
        }

        .objective:hover {
            background: #ffffff;
            border-color: #000000;
            transform: translateY(-4px);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
        }

        .objective-icon {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            display: block;
        }

        .objective h4 {
            color: #000000;
            margin-bottom: 0.75rem;
            font-size: 1.2rem;
            font-weight: 600;
        }

        .objective p {
            color: #666666;
            font-size: 0.95rem;
            line-height: 1.5;
        }

        /* Warning Banner */
        .warning-banner {
            background: rgba(255, 255, 255, 0.95);
            border: 2px solid #666666;
            border-radius: 20px;
            padding: 2rem;
            display: flex;
            align-items: flex-start;
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .warning-icon {
            font-size: 2.5rem;
            flex-shrink: 0;
            color: #000000;
        }

        .warning-content h4 {
            color: #000000;
            margin-bottom: 0.75rem;
            font-size: 1.3rem;
            font-weight: 700;
        }

        .warning-content p {
            color: #333333;
            font-size: 1rem;
            line-height: 1.6;
        }

        /* Footer */
        .footer {
            text-align: center;
            padding: 2rem 0;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            margin-top: 4rem;
        }

        .footer p {
            color: #999999;
            font-size: 0.9rem;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .container {
                padding: 1rem;
            }

            .hero {
                padding: 3rem 1.5rem 4rem;
                margin-bottom: 3rem;
            }

            .hero h1 {
                font-size: 2.5rem;
            }

            .hero-subtitle {
                font-size: 1.1rem;
                margin-bottom: 2rem;
            }

            .hero-stats {
                flex-direction: column;
                gap: 1.5rem;
            }

            .systems-grid {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }

            .system-card {
                padding: 2rem 1.5rem;
            }

            .card-actions {
                flex-direction: column;
            }

            .objectives-grid {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }

            .warning-banner {
                flex-direction: column;
                text-align: center;
                gap: 1rem;
            }

            .section-title {
                font-size: 2rem;
            }
        }

        /* Animations */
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

        .system-card {
            animation: fadeInUp 0.6s ease forwards;
        }

        .system-card:nth-child(2) {
            animation-delay: 0.1s;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Hero Section -->
        <div class="hero">
            <div class="hero-logo">
                <span class="logo-icon">🔒</span>
                <h1>Session Security Demo</h1>
            </div>
            <p class="hero-subtitle">
                Master web application security by exploring the differences between secure and vulnerable implementations
            </p>
            <div class="hero-stats">
                <div class="stat">
                    <span class="stat-number">2</span>
                    <span class="stat-label">Systems</span>
                </div>
                <div class="stat">
                    <span class="stat-number">10+</span>
                    <span class="stat-label">Security Features</span>
                </div>
                <div class="stat">
                    <span class="stat-number">100%</span>
                    <span class="stat-label">Educational</span>
                </div>
            </div>
        </div>

        <?php if (isset($_SESSION['logout_message'])): ?>
            <div class="message">
                <span class="message-icon">✅</span>
                <span><?php echo htmlspecialchars($_SESSION['logout_message']); ?></span>
            </div>
            <?php unset($_SESSION['logout_message']); ?>
        <?php endif; ?>

        <!-- Systems Section -->
        <div class="systems-section">
            <div class="section-header">
                <h2 class="section-title">Choose Your Learning Path</h2>
                <p class="section-subtitle">Compare secure and insecure implementations side by side</p>
            </div>

            <div class="systems-grid">
                <!-- Secure System -->
                <div class="system-card secure">
                    <div class="card-header">
                        <div class="card-icon">🔒</div>
                        <h2>Secure System</h2>
                        <p>Enterprise-grade security with industry best practices</p>
                    </div>
                    
                    <div class="card-features">
                        <div class="feature">
                            <span class="feature-icon">✅</span>
                            <span>Account Lockout Protection</span>
                        </div>
                        <div class="feature">
                            <span class="feature-icon">✅</span>
                            <span>Password Hashing & Encryption</span>
                        </div>
                        <div class="feature">
                            <span class="feature-icon">✅</span>
                            <span>Session Security & Regeneration</span>
                        </div>
                        <div class="feature">
                            <span class="feature-icon">✅</span>
                            <span>SQL Injection Protection</span>
                        </div>
                    </div>
                    
                    <div class="card-actions">
                        <a href="login_secure.php" class="btn btn-primary">Login</a>
                        <a href="register_secure.php" class="btn btn-outline">Register</a>
                    </div>
                </div>

                <!-- Insecure System -->
                <div class="system-card insecure">
                    <div class="card-header">
                        <div class="card-icon">⚠️</div>
                        <h2>Insecure System</h2>
                        <p>Intentionally vulnerable for educational purposes</p>
                    </div>
                    
                    <div class="card-features">
                        <div class="feature vulnerable">
                            <span class="feature-icon">❌</span>
                            <span>No Account Lockout</span>
                        </div>
                        <div class="feature vulnerable">
                            <span class="feature-icon">❌</span>
                            <span>No Session Regeneration</span>
                        </div>
                        <div class="feature vulnerable">
                            <span class="feature-icon">❌</span>
                            <span>Session Fixation Vulnerability</span>
                        </div>
                        <div class="feature vulnerable">
                            <span class="feature-icon">❌</span>
                            <span>No Rate Limiting</span>
                        </div>
                    </div>
                    
                    <div class="card-actions">
                        <a href="login_insecure.php" class="btn btn-danger">Login</a>
                        <a href="register_insecure.php" class="btn btn-warning">Register</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Learning Objectives -->
        <div class="objectives-section">
            <h3>🎯 What You'll Learn</h3>
            <div class="objectives-grid">
                <div class="objective">
                    <span class="objective-icon">🔐</span>
                    <h4>Session Management</h4>
                    <p>Understand secure vs insecure session handling and best practices</p>
                </div>
                <div class="objective">
                    <span class="objective-icon">🛡️</span>
                    <h4>Security Implementation</h4>
                    <p>Learn how to implement industry-standard security measures</p>
                </div>
                <div class="objective">
                    <span class="objective-icon">⚠️</span>
                    <h4>Vulnerability Analysis</h4>
                    <p>Identify and understand common security weaknesses</p>
                </div>
                <div class="objective">
                    <span class="objective-icon">📚</span>
                    <h4>Practical Experience</h4>
                    <p>Gain hands-on experience with real security scenarios</p>
                </div>
            </div>
        </div>

        <!-- Warning Banner -->
        <div class="warning-banner">
            <div class="warning-icon">⚠️</div>
            <div class="warning-content">
                <h4>Important Educational Notice</h4>
                <p>This system is designed exclusively for educational purposes. The insecure features are intentionally vulnerable to demonstrate security concepts and help you understand potential risks. Never implement these vulnerable practices in production environments.</p>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p>&copy; 2025 Session Security Demo - Educational Use Only</p>
        </div>
    </div>
</body>
</html>