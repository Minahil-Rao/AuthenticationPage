<?php
session_start();

// If user is not logged in, redirect to login page
if(!isset($_SESSION['user_email'])) {
    header("Location: login.php");
    exit();
}

// User dashboard - logout is handled by logout.php

// Get user data from session
$user_name = $_SESSION['user_name'];
$user_email = $_SESSION['user_email'];
$user_phone = $_SESSION['user_phone'];
$user_city = $_SESSION['user_city'];
$login_time = $_SESSION['login_time'];

// Calculate session duration
$login_timestamp = strtotime($login_time);
$current_timestamp = time();
$session_duration = $current_timestamp - $login_timestamp;
$minutes = floor($session_duration / 60);
$seconds = $session_duration % 60;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - User Profile</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .header {
            background: white;
            padding: 20px 30px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }
        
        .header h1 {
            color: #333;
            font-size: 28px;
        }
        
        .logout-btn {
            padding: 10px 25px;
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: transform 0.2s;
        }
        
        .logout-btn:hover {
            transform: translateY(-2px);
        }
        
        .container {
            max-width: 900px;
            margin: 0 auto;
        }
        
        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        
        .card h3 {
            color: #667eea;
            margin-bottom: 20px;
            font-size: 22px;
            border-bottom: 2px solid #667eea;
            padding-bottom: 10px;
        }
        
        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid #eee;
        }
        
        .info-row:last-child {
            border-bottom: none;
        }
        
        .info-label {
            font-weight: bold;
            color: #555;
        }
        
        .info-value {
            color: #333;
        }
        
        .welcome-banner {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            border-radius: 10px;
            text-align: center;
            margin-bottom: 30px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        
        .welcome-banner h2 {
            font-size: 32px;
            margin-bottom: 10px;
        }
        
        .welcome-banner p {
            font-size: 18px;
            opacity: 0.9;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        
        .stat-card .icon {
            font-size: 40px;
            margin-bottom: 10px;
        }
        
        .stat-card .label {
            color: #666;
            font-size: 14px;
            margin-bottom: 5px;
        }
        
        .stat-card .value {
            color: #333;
            font-size: 24px;
            font-weight: bold;
        }
        
        @media (max-width: 600px) {
            .header {
                text-align: center;
            }
            
            .header h1 {
                font-size: 22px;
                margin-bottom: 15px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>👤 User Dashboard</h1>
            <a href="logout.php" class="logout-btn">
                🚪 Logout
            </a>
        </div>
        
        <div class="welcome-banner">
            <h2>Welcome, <?php echo htmlspecialchars($user_name); ?>! 🎉</h2>
            <p>You have successfully logged in</p>
        </div>
        
        <div class="stats-grid">
            <div class="stat-card">
                <div class="icon">⏱️</div>
                <div class="label">Session Duration</div>
                <div class="value"><?php echo $minutes; ?>m <?php echo $seconds; ?>s</div>
            </div>
            
            <div class="stat-card">
                <div class="icon">📅</div>
                <div class="label">Login Time</div>
                <div class="value"><?php echo date('h:i A', strtotime($login_time)); ?></div>
            </div>
            
            <div class="stat-card">
                <div class="icon">✅</div>
                <div class="label">Status</div>
                <div class="value">Active</div>
            </div>
        </div>
        
        <div class="dashboard-grid">
            <div class="card">
                <h3>📋 Profile Information</h3>
                
                <div class="info-row">
                    <span class="info-label">👤 Name:</span>
                    <span class="info-value"><?php echo htmlspecialchars($user_name); ?></span>
                </div>
                
                <div class="info-row">
                    <span class="info-label">📧 Email:</span>
                    <span class="info-value"><?php echo htmlspecialchars($user_email); ?></span>
                </div>
                
                <div class="info-row">
                    <span class="info-label">📱 Phone:</span>
                    <span class="info-value"><?php echo htmlspecialchars($user_phone); ?></span>
                </div>
                
                <div class="info-row">
                    <span class="info-label">🏙️ City:</span>
                    <span class="info-value"><?php echo htmlspecialchars($user_city); ?></span>
                </div>
            </div>
            
            <div class="card">
                <h3>🔒 Session Details</h3>
                
                <div class="info-row">
                    <span class="info-label">🕐 Login Time:</span>
                    <span class="info-value"><?php echo date('d M Y, h:i A', strtotime($login_time)); ?></span>
                </div>
                
                <div class="info-row">
                    <span class="info-label">⏱️ Duration:</span>
                    <span class="info-value"><?php echo $minutes; ?> minutes <?php echo $seconds; ?> seconds</span>
                </div>
                
                <div class="info-row">
                    <span class="info-label">🌐 Session ID:</span>
                    <span class="info-value"><?php echo substr(session_id(), 0, 16); ?>...</span>
                </div>
                
                <div class="info-row">
                    <span class="info-label">💻 IP Address:</span>
                    <span class="info-value"><?php echo $_SERVER['REMOTE_ADDR']; ?></span>
                </div>
            </div>
        </div>
        
        <div class="card" style="text-align: center; padding: 30px;">
            <h3 style="border: none; margin-bottom: 15px;">🎯 Quick Actions</h3>
            <p style="color: #666; margin-bottom: 20px;">
                You are successfully logged in. Your data is stored securely.
            </p>
            <a href="index.php" class="logout-btn">
                🚪 Logout
            </a>
        </div>
    </div>
    
    <script>
        // Auto-refresh session duration every minute
        setInterval(function() {
            location.reload();
        }, 60000); // Refresh every minute
    </script>
</body>
</html>