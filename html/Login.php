<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Link ME - Sign In</title>
    <link rel="stylesheet" href="../css/Login.css">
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
            <h2>Sign in to Link ME</h2>
            
            <?php if (isset($_GET['error'])): ?>
            <div id="alert-box" class="alert">
            <span class="close-btn" onclick="this.parentElement.style.display='none';">&times;</span>
            <?php 
                $error = $_GET['error'];
                if ($error == 'fill_fields') {
                    echo "<p>Please fill in all fields.</p>";
                } 
                elseif ($error == 'invalid_email') {
                    echo "<p>Invalid email format.</p>";
                }
                elseif ($error == 'incorrect_password') {
                    echo "<p>Oops! Incorrect password, try again.</p>";
                } 
                elseif ($error == 'no_account') {
                    echo "<p>This email is not registered with us.</p>";
                }
                elseif($error == 'not_logged_in') {
                    echo "<p>Please log in to access this page.</p>";
                }
                else {
                    echo "<p>Something went wrong. Please try again.</p>";
                }
            ?>
            </div>
            <?php endif; ?>

            <form method="POST" action="../php/Login.php">
                <div class="form-group">
                    <input type="email" placeholder="enter your email" name="email">
                </div>
                <div class="form-group">
                    <input type="password" placeholder="enter your password" name="password" >
                </div>
                <div class="form-footer">
                    <a href="forgot-password.php" class="forgot-link">Forgot your password?</a>
                </div>

                <button type="submit" class="submit-btn">Sign in</button>
            </form>
        <div class="divider">
            <span>OR</span>
        </div>

        <a href="../php/google_login.php" class="google-btn">
        <img src="https://developers.google.com/identity/images/g-logo.png" alt="Google Logo">
        Sign in with Google
        </a>

            <!-- رابط إنشاء حساب جديد -->
            <p class="signup-text">Don't have an account? <a href="SignUp.php">Sign up</a></p>
        </div>
    </div>




<script src="../js/error.js"></script>
</body>
</html>