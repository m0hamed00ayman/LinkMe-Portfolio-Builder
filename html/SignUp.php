<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Link ME - Sign Up</title>
    <link rel="stylesheet" href="../css/SignUp.css">
    <style>
        .alert {
            background-color: #f44336; /* Red */
            color: white;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 4px;
            position: relative;
        }

        .close-btn {
            position: absolute;
            top: 5px;
            right: 10px;
            color: white;
            font-size: 20px;
            cursor: pointer;
        }
        .login-link {
            text-align: center;
            margin-top: 20px;
            font-size: 14px;
            color: #666;
        }
    .login-link a {
         color: #5b8bc0;
    text-decoration: none;
    font-weight: bold;
    transition: all 0.3s;
}

    .login-link a:hover {
        color: #2b5d8c;
        text-decoration: underline;
    }       
        
    </style>
</head>
<body>
    <div class="shape"></div>
    <div class="shape"></div>
    <div class="glass-container">
        <div class="info-side">
            <h1>Create your professional<br><span>Portfolio</span></h1>
            
        </div>
        <div class="form-side">
            <h2>Sign up to Link ME</h2>
            <?php if (isset($_GET['error'])): ?>
            <div id="alert-box" class="alert">
            <span class="close-btn" onclick="this.parentElement.style.display='none';">&times;</span>
            <?php 
                $error = $_GET['error'];
                if ($error == 'fill_fields') {
                    echo "<p>Please fill in all fields.</p>";
                }
                elseif ($error == 'invalid_name') {
                    echo "<p>Oops! Name must contain only letters.</p>";
                }
                elseif ($error == 'weak_password') {
                    echo "<p>Oops! Password is too weak.</p>";
                } 
                elseif ($error == 'invalid_email') {
                    echo "<p>Oops! Invalid email format.</p>";
                } 
                elseif ($error == 'password_mismatch') {
                    echo "<p>Oops! Passwords do not match.</p>";
                }
                elseif ($error == 'session_expired') {
                    echo "<p>Session expired. Please sign up again.</p>";
                }
                elseif ($error == 'email_exists') {
                    echo "<p>This email is already registered. Please use another one.</p>";
                }
                else {
                    echo "<p>Something went wrong. Please try again.</p>";
                }
            ?>
            </div>
            <?php endif; ?>
            <form method="post" action="../php/signup.php">
                <div class="form-group">
                    <input type="text" placeholder="enter your name"name="firstName">
                </div>
                <div class="form-group">
                    <input type="email" placeholder="enter your email" name="email">
                </div>
                <div class="form-group">
                    <input type="password" placeholder="enter your password" name="password1" id="password">
                    <div id="strengthBar" style="display:none; margin-top: 8px;">
                        <div style="display:flex; gap:4px;">
                        <div id="s1" style="height:4px; flex:1; border-radius:2px; background:#ddd;"></div>
                        <div id="s2" style="height:4px; flex:1; border-radius:2px; background:#ddd;"></div>
                        <div id="s3" style="height:4px; flex:1; border-radius:2px; background:#ddd;"></div>
                        <div id="s4" style="height:4px; flex:1; border-radius:2px; background:#ddd;"></div>
                    </div>
                    <p id="strengthLabel" style="font-size:13px; margin:6px 0 0;"></p>
                    <ul id="hints" style="font-size:12px; color:#888;"></ul>
                </div>
                </div>
                <div class="form-group">
                    <input type="password" placeholder="confirm your password" name="password2">
                </div>
                <button type="submit" class="submit-btn">Sign up</button>
            </form>
            <p class="login-link">Already have an account? <a id="login-link" href="Login.php">Sign in</a></p>
    
        </div>
    </div>
    <script src="../js/error.js"></script>
    <script src="../js/password_strength.js"></script>
</body>
</html>