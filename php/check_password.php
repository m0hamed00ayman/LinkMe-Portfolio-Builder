<?php
if(isset($_POST['password1'])){
    $password=$_POST['password1'];
    $score = 0;
    $has_uppercase = false;
    $has_lowercase = false;
    $has_digit = false;
    if (strlen($password) >= 8) {$score++;}
    for ($i=0; $i < strlen($password); $i++) {
        if (ctype_upper($password[$i])) {
            $has_uppercase = true;
        } elseif (ctype_lower($password[$i])) {
            $has_lowercase = true;
        } elseif (ctype_digit($password[$i])) {
            $has_digit = true;
        }
    }
    if ($has_uppercase) {
            $score++;
        }
    if ($has_lowercase) {
        $score++;
        }
    if ($has_digit) {
        $score++;
    }
    if (strpbrk($password, '!@#$%^&*()_+-=[]{}|;:,.<>?')) {
        $score++;
    }

    echo json_encode(['score' => $score]);
}   

?>