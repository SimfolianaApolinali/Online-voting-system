<?php
session_start();
include 'db.php';
$error = "";

if(isset($_POST['login'])) {
    $national_id = mysqli_real_escape_string($conn, trim($_POST['national_id']));
    $password = trim($_POST['password']);

    $sql = "SELECT * FROM voters WHERE national_id='$national_id'";
    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) === 1) {
        $voter = mysqli_fetch_assoc($result);
        if(password_verify($password, $voter['password'])) {
            if($voter['verified'] == 0) {
                $error = "Your account has not been verified yet. Please wait for admin confirmation.";
            } else {
                $_SESSION['voter_id'] = $voter['id'];
                header('Location: vote.php');
                exit();
            }
        } else {
            $error = "Password is incorrect.";
        }
    } else {
        $error = "National ID does not exist.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Voter Login</title>
    <style>
        body { font-family:Arial, sans-serif; background:#eef2f5; display:flex; justify-content:center; align-items:center; min-height:100vh; margin:0; }
        .box { background:white; padding:24px; border-radius:12px; box-shadow:0 8px 24px rgba(0,0,0,0.08); width:100%; max-width:420px; }
        h2 { margin-top:0; }
        input { width:100%; padding:12px; margin:10px 0; border:1px solid #ccc; border-radius:8px; }
        button { width:100%; padding:12px; border:none; border-radius:8px; background:#2d7ef7; color:white; font-size:16px; cursor:pointer; }
        .error { margin:12px 0; color:#d32f2f; }
        .footer { margin-top:16px; text-align:center; }
        .footer a { color:#2d7ef7; text-decoration:none; }
    </style>
</head>
<body>
<div class="box">
    <h2>Voter Login</h2>
    <?php if($error !== "") { echo '<p class="error">'.$error.'</p>'; } ?>
    <form method="POST">
        <input type="text" name="national_id" placeholder="National ID Number" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="login">Login</button>
    </form>
    <div class="footer">
        <p><a href="voter_register.php">New registration</a></p>
        <p><a href="voting_home.php">Return to home page</a></p>
    </div>
</div>
</body>
</html>
