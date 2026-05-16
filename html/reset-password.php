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
    <title>Link ME - New Password</title>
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
            <h1>Secure your<br><span>Account</span></h1>
        </div>
        <div class="form-side">
            <h2>Set New Password</h2>
            <p style="color: #666; font-size: 14px; margin-bottom: 20px;">Must be at least 8 characters.</p>
            <?php if (isset($_GET['error'])): ?>
            <div id="alert-box" class="alert">
            <span class="close-btn" onclick="this.parentElement.style.display='none';">&times;</span>
            <?php 
                $error = $_GET['error'];
                if ($error == 'fill_fields') {
                    echo "<p>Please fill in all fields.</p>";
                } 
               elseif ($error == 'password_mismatch') {
                    echo "<p>The passwords do not match.</p>";
                }
                elseif ($error == 'weak_password') {
                    echo "<p>Your password is too weak. Please choose a stronger one.</p>";
                }
                elseif ($error == 'update_failed') {
                    echo "<p>Failed to update password.</p>";
                }
                else {
                    echo "<p>Something went wrong. Please try again.</p>";
                }
            ?>
            </div>
            <?php endif; ?>
            
            
            <form action="../php/update_password.php" method="POST">
                <div class="form-group">
                    <input type="password" placeholder="Enter new password" name="password1" id="password" >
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
                <div class="form-group">
                    <input type="password" placeholder="Confirm new password" name="confirm_password" >
                </div>

                <button type="submit" class="submit-btn">Update Password</button>
            </form>
        </div>
    </div>
    <script src="../js/password_strength.js"></script>
</body>
</html>