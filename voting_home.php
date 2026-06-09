<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Online Voting System</title>
    <style>
        body { font-family: Arial, sans-serif; background:#eef2f5; margin:0; padding:0; }
        .container { width: 100%; max-width: 520px; margin: 80px auto; background: white; padding: 24px; border-radius: 12px; box-shadow: 0 6px 18px rgba(0,0,0,0.08); }
        h1 { margin:0 0 16px; text-align:center; }
        .actions { display:grid; gap:12px; }
        a.button { display:block; text-decoration:none; text-align:center; padding:14px; border-radius:8px; background:#2d7ef7; color:#fff; font-weight:600; }
        a.button.secondary { background:#4a4a4a; }
        p { color:#555; }
    </style>
</head>
<body>
<div class="container">
    <h1>Online Voting System</h1>
    <p>Welcome to the online voting system. Choose one of the options in the system.</p>
    <div class="actions">
        <a class="button" href="voter_register.php">Voter Registration</a>
        <a class="button" href="voter_login.php">Voter Login</a>
        <a class="button secondary" href="results.php">View Results</a>
        <a class="button secondary" href="admin_voting.php">Admin - Manage Candidates</a>
    </div>
</div>
</body>
</html>
