<?php
include 'db.php';
$message = "";

if(isset($_POST['register'])) {
    $full_name = mysqli_real_escape_string($conn, trim($_POST['full_name']));
    $national_id = mysqli_real_escape_string($conn, trim($_POST['national_id']));
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $check = mysqli_query($conn, "SELECT id FROM voters WHERE national_id='$national_id' OR email='$email'");
    if(mysqli_num_rows($check) > 0) {
        $message = "National ID or email is already registered.";
    } else {
        $insert = mysqli_query($conn,
            "INSERT INTO voters (full_name, national_id, email, password)
             VALUES ('$full_name', '$national_id', '$email', '$password')"
        );

        if($insert) {
            $message = "Registration successful. Please wait for admin verification before voting.";
        } else {
            $message = "An error occurred during registration. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Voter Registration</title>
    <style>
        body { font-family:Arial, sans-serif; background:#f0f4fa; display:flex; justify-content:center; align-items:center; min-height:100vh; margin:0; }
        .box { background:white; padding:24px; border-radius:12px; box-shadow:0 8px 24px rgba(0,0,0,0.08); width:100%; max-width:420px; }
        h2 { margin-top:0; }
        input { width:100%; padding:12px; margin:10px 0; border:1px solid #ccc; border-radius:8px; }
        button { width:100%; padding:12px; border:none; border-radius:8px; background:#2d7ef7; color:white; font-size:16px; cursor:pointer; }
        .message { margin:12px 0; color:#d32f2f; }
        .success { color:#2e7d32; }
        .footer { margin-top:16px; text-align:center; }
        .footer a { color:#2d7ef7; text-decoration:none; }
    </style>
</head>
<body>
<div class="box">
    <h2>Voter Registration</h2>
    <?php if($message !== "") { echo '<p class="message">'.$message.'</p>'; } ?>
    <form method="POST">
        <input type="text" name="full_name" placeholder="Full Name" required>
        <input type="text" name="national_id" placeholder="National ID Number" required>
        <input type="email" name="email" placeholder="Email Address" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="register">Register</button>
    </form>
    <div class="footer">
        <p>Already registered? <a href="voter_login.php">Login here</a></p>
        <p><a href="voting_home.php">Return to home page</a></p>
    </div>
</div>
</body>
</html>
