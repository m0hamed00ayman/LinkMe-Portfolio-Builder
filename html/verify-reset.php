<?php
session_start();
if (!isset($_SESSION['reset_email'])) {
    header("Location: Login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Link ME - Verify Reset</title>
    <link rel="stylesheet" href="../css/Login.css">
    <style>
        .single-otp-input {
            width: 100%;
            padding: 15px;
            font-size: 24px;
            font-weight: bold;
            letter-spacing: 12px;
            text-align: center;
            border: 1.5px solid #e0e0e0;
            border-radius: 25px;
            background: #fdfdfd;
            margin: 15px 0 25px 0;
            outline: none;
            transition: all 0.3s;
        }
        .single-otp-input:focus {
            border-color: #6392c6;
            background: #ffffff;
            box-shadow: 0 0 10px rgba(99, 146, 198, 0.2);
        }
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
            <h1>Verify your<br><span>Identity</span></h1>
            
        </div>
        <div class="form-side">
            <h2>Check your Email</h2>
           
            <?php if (isset($_GET['error'])): ?>
            <div id="alert-box" class="alert">
            <span class="close-btn" onclick="this.parentElement.style.display='none';">&times;</span>
            <?php 
                $error = $_GET['error'];
                if ($error == 'missing_code') {
                    echo "<p>Please enter the verification code.</p>";
                } 
               elseif ($error == 'invalid_code') {
                    echo "<p>The verification code is invalid.</p>";
                }
                else {
                    echo "<p>Something went wrong. Please try again.</p>";
                }
            ?>
            </div>
            <?php endif; ?>
            <p style="color: #666; font-size: 14px; margin-bottom: 10px;">We sent a 6-digit code to your email.</p>
            
            <form action="../php/verify_reset_code.php" method="POST">
                <input type="text" 
                       name="reset_code" 
                       class="single-otp-input" 
                       placeholder="000000" 
                       maxlength="6" 
                       pattern="\d{6}" 
                       required>

                <button type="submit" class="submit-btn">Verify Code</button>
            </form>

            
        </div>
    </div>
</body>

</html>