<?php
session_start();
if (!isset($_SESSION['temp_user'])) {
    header("Location: SignUp.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Link ME - Verify Account</title>
    <link rel="stylesheet" href="../css/SignUp.css">
    <style>
        /* تنسيق مخصص للمدخل الواحد */
        .single-otp-input {
            width: 100%;
            padding: 15px;
            font-size: 24px;
            font-weight: bold;
            letter-spacing: 12px; /* لتوسيع المسافات بين الأرقام داخل الحقل */
            text-align: center;
            border: 1.5px solid #e0e0e0;
            border-radius: 25px;
            background: #fdfdfd;
            margin: 20px 0;
            outline: none;
            transition: all 0.3s;
        }

        .single-otp-input:focus {
            border-color: #6392c6;
            background: #ffffff;
            box-shadow: 0 0 10px rgba(99, 146, 198, 0.2);
        }

        .resend-text {
            text-align: center;
            font-size: 14px;
            color: #666;
            margin-top: 15px;
        }

        .resend-text a {
            color: #5b8bc0;
            text-decoration: none;
            font-weight: bold;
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
            <h1>Verify your<br><span>Account</span></h1>
        </div>
        <div class="form-side">
            <?php if (isset($_GET['error'])): ?>
            <div id="alert-box" class="alert">
            <span class="close-btn" onclick="this.parentElement.style.display='none';">&times;</span>
            <?php 
                $error = $_GET['error'];
                if ($error == 'missing_code') {
                    echo "<p>Please enter the verification code.</p>";
                } 
                elseif ($error == 'invalid_code') {
                    echo "<p>Invalid verification code. Please try again.</p>";
                }
                else {
                    echo "<p>Something went wrong. Please try again.</p>";
                }
            ?>
            </div>
            <?php endif; ?>
            <h2>Enter Verification Code</h2>
            <p style="color: #666; font-size: 14px; margin-bottom: 5px;">We've sent a 6-digit code to your email.</p>
            
            <form action="../php/verify.php" method="POST">
                <!-- مدخل واحد فقط للكود -->
                <input type="text" 
                       name="verification_code" 
                       class="single-otp-input" 
                       placeholder="000000" 
                       maxlength="6" >

                <button type="submit" class="submit-btn">Verify Now</button>
            </form>

        </div>
    </div>
    <script src="../js/error.js"></script>
</body>
</html>