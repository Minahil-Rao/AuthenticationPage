<?php
session_start();

// If user is already logged in, redirect to dashboard
if(isset($_SESSION['user_email'])) {
    header("Location: dashboard.php");
    exit();
}

$error = "";

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    
    // Validation
    if(empty($email) || empty($password)) {
        $error = "Both email and password are required!";
    }
    else {
        // Load data from users file
        if(file_exists('users.txt')) {
            $file_content = file_get_contents('users.txt');
            if(!empty($file_content)) {
                $users = json_decode($file_content, true);
                
                if(is_array($users)) {
                    $login_success = false;
                    
                    // Find user and verify password
                    foreach($users as $user) {
                        if($user['email'] == $email) {
                            if(password_verify($password, $user['password'])) {
                                // Login successful
                                $_SESSION['user_name'] = $user['name'];
                                $_SESSION['user_email'] = $user['email'];
                                $_SESSION['user_phone'] = $user['phone'];
                                $_SESSION['user_city'] = $user['city'];
                                $_SESSION['login_time'] = date('Y-m-d H:i:s');
                                
                                $login_success = true;
                                header("Location: dashboard.php");
                                exit();
                            }
                            else {
                                $error = "Incorrect password!";
                            }
                            break;
                        }
                    }
                    
                    if(!$login_success && empty($error)) {
                        $error = "This email is not registered!";
                    }
                }
                else {
                    $error = "No users registered. Please sign up first!";
                }
            }
            else {
                $error = "No users registered. Please sign up first!";
            }
        }
        else {
            $error = "No users registered. Please sign up first!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - User Authentication</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #212a4f 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        
        .container {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            width: 100%;
            max-width: 450px;
        }
        
        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 30px;
            font-size: 28px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            color: #555;
            font-weight: 500;
        }
        
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
            transition: border-color 0.3s;
        }
        
        input:focus {
            outline: none;
            border-color: #667eea;
        }
        
        .btn {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            transition: transform 0.2s;
        }
        
        .btn:hover {
            transform: translateY(-2px);
        }
        
        .error {
            background: #fee;
            color: #c33;
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 20px;
            border-left: 4px solid #c33;
        }
        
        .signup-link {
            text-align: center;
            margin-top: 20px;
            color: #666;
        }
        
        .signup-link a {
            color: #667eea;
            text-decoration: none;
            font-weight: bold;
        }
        
        .signup-link a:hover {
            text-decoration: underline;
        }
        
        .welcome-msg {
            text-align: center;
            color: #666;
            margin-bottom: 20px;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>🔐 Login</h2>
        
        <div class="welcome-msg">
            Login to your account
        </div>
        
        <?php if($error): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label>📧 Email:</label>
                <input type="email" name="email" placeholder="Enter your email" 
                       value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required>
            </div>
            
            <div class="form-group">
                <label>🔒 Password:</label>
                <input type="password" name="password" placeholder="Enter your password" required>
            </div>
            
            <button type="submit" class="btn">Login</button>
        </form>
        
        <div class="signup-link">
            New user? <a href="signup.php">Sign Up here</a>
        </div>
    </div>
</body>
</html>