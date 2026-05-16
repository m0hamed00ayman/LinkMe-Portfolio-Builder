<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Link ME - Forgot Password</title>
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
            <h1>Reset your<br><span>Password</span></h1>
        </div>
        <div class="form-side">
            <h2>Forgot Password?</h2>
            <?php if (isset($_GET['error'])): ?>
            <div id="alert-box" class="alert">
            <span class="close-btn" onclick="this.parentElement.style.display='none';">&times;</span>
            <?php 
                $error = $_GET['error'];
                if ($error == 'fill_fields') {
                    echo "<p>Please fill in all fields.</p>";
                } 
               elseif ($error == 'no_account') {
                    echo "<p>This email is not registered with us.</p>";
                }
                elseif ($error == 'session_expired') {
                    echo "<p>Your session has expired. Please try again.</p>";
                }
                else {
                    echo "<p>Something went wrong. Please try again.</p>";
                }
            ?>
            </div>
            <?php endif; ?>
            <p style="color: #666; font-size: 14px; margin-bottom: 20px;">No worries, we'll send you reset instructions.</p>
            
            <form method="POST" action="../php/send_reset_code.php">
                <div class="form-group">
                    <input type="email" placeholder="Enter your email" name="email" >
                </div>
                <button type="submit" class="submit-btn">Send Code</button>
            </form>

            <p class="signup-text"><a href="Login.php">Back to Sign in</a></p>
        </div>
    </div>
    <script src="../js/alert.js"></script>
</body>
</html>