<?php
session_start();

// Check if user is logged in
if(isset($_SESSION['user_email'])) {
    // Store user name for goodbye message
    $user_name = isset($_SESSION['user_name']) ? $_SESSION['user_name'] : 'User';
    
    // Destroy all session data
    session_unset();
    session_destroy();
    
    // Show logout success message
    $logout_success = true;
} else {
    // User was not logged in, redirect to login
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logout - Successfully Logged Out</title>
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
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        
        .container {
            background: white;
            padding: 50px 40px;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            width: 100%;
            max-width: 500px;
            text-align: center;
        }
        
        .icon {
            font-size: 80px;
            margin-bottom: 20px;
            animation: fadeIn 0.5s ease-in;
        }
        
        h2 {
            color: #333;
            margin-bottom: 15px;
            font-size: 32px;
        }
        
        .message {
            color: #666;
            font-size: 18px;
            margin-bottom: 30px;
            line-height: 1.6;
        }
        
        .user-name {
            color: #667eea;
            font-weight: bold;
        }
        
        .btn-container {
            display: flex;
            gap: 15px;
            justify-content: center;
            flex-wrap: wrap;
        }
        
        .btn {
            padding: 14px 30px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: transform 0.2s;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        .btn-secondary {
            background: #f5f5f5;
            color: #333;
            border: 2px solid #ddd;
        }
        
        .btn:hover {
            transform: translateY(-2px);
        }
        
        .countdown {
            margin-top: 20px;
            color: #999;
            font-size: 14px;
        }
        
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: scale(0.5);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="icon">👋</div>
        <h2>Logout Successful!</h2>
        
        <?php if(isset($logout_success)): ?>
            <p class="message">
                <span class="user-name"><?php echo htmlspecialchars($user_name); ?></span>, 
                you have successfully logged out!<br>
                Your session has been terminated.
            </p>
        <?php endif; ?>
        
        <div class="btn-container">
            <a href="login.php" class="btn btn-primary">🔐 Login Again</a>
            <a href="signup.php" class="btn btn-secondary">📝 New Account</a>
        </div>
        
        <div class="countdown">
            Redirecting to login page in <span id="countdown">5</span> seconds...
        </div>
    </div>
    
    <script>
        // Auto redirect to login page after 5 seconds
        let seconds = 5;
        const countdownElement = document.getElementById('countdown');
        
        const countdown = setInterval(function() {
            seconds--;
            countdownElement.textContent = seconds;
            
            if(seconds <= 0) {
                clearInterval(countdown);
                window.location.href = 'login.php';
            }
        }, 1000);
    </script>
</body>
</html>