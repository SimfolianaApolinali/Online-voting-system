<?php
session_start();
include 'db.php';

$message = "";

if(isset($_GET['logout'])) {
    session_destroy();
    header('Location: voting_home.php');
    exit();
}

if(isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $password = hash('sha256', $_POST['password']);
    $sql = "SELECT * FROM admin_users WHERE username='$username' AND password='$password'";
    $result = mysqli_query($conn, $sql);
    if(mysqli_num_rows($result) === 1) {
        $_SESSION['admin'] = true;
    } else {
        $message = "Username or password is incorrect.";
    }
}

if(isset($_SESSION['admin'])) {
    if(isset($_POST['add_candidate'])) {
        $name = mysqli_real_escape_string($conn, trim($_POST['name']));
        $party = mysqli_real_escape_string($conn, trim($_POST['party']));
        $manifesto = mysqli_real_escape_string($conn, trim($_POST['manifesto']));

        if($name !== "") {
            mysqli_query($conn,
                "INSERT INTO candidates (name, party, manifesto) VALUES ('$name', '$party', '$manifesto')"
            );
            $message = "Candidate added successfully.";
        } else {
            $message = "Candidate name is required.";
        }
    }

    if(isset($_GET['delete_candidate'])) {
        $candidate_id = intval($_GET['delete_candidate']);
        mysqli_query($conn, "DELETE FROM candidates WHERE id='$candidate_id'");
        $message = "Candidate removed.";
    }

    if(isset($_GET['verify_voter'])) {
        $voter_id = intval($_GET['verify_voter']);
        mysqli_query($conn, "UPDATE voters SET verified = 1 WHERE id='$voter_id'");
        $message = "Voter verified.";
    }
}

if(isset($_SESSION['admin'])) {
    $candidates = mysqli_query($conn, "SELECT * FROM candidates ORDER BY created_at DESC");
    $pending_voters = mysqli_query($conn, "SELECT * FROM voters WHERE verified = 0 ORDER BY registered_at ASC");
    $voter_count = mysqli_query($conn, "SELECT COUNT(*) AS total FROM voters");
    $total_voters = mysqli_fetch_assoc($voter_count)['total'];
    $total_votes = mysqli_query($conn, "SELECT COUNT(*) AS total FROM votes");
    $total_votes = mysqli_fetch_assoc($total_votes)['total'];
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Admin - Manage Candidates</title>
    <style>
        body { font-family:Arial, sans-serif; background:#f4f7fb; margin:0; padding:0; }
        .wrapper { width:100%; max-width:1024px; margin:40px auto; padding:24px; background:white; border-radius:12px; box-shadow:0 14px 32px rgba(0,0,0,0.08); }
        h2 { margin-top:0; }
        .message { padding:14px; background:#e6f7e7; border:1px solid #b8e2b9; border-radius:10px; color:#1f6d22; margin-bottom:18px; }
        .grid { display:grid; grid-template-columns:1fr 1fr; gap:20px; }
        .box { border:1px solid #ddd; border-radius:12px; padding:18px; }
        input, textarea { width:100%; padding:12px; margin:10px 0; border:1px solid #ccc; border-radius:8px; }
        button { padding:12px 20px; background:#2d7ef7; color:white; border:none; border-radius:8px; cursor:pointer; }
        .list-item { border-bottom:1px solid #eee; padding:12px 0; }
        .list-item:last-child { border-bottom:none; }
        .small { font-size:14px; color:#555; }
        a { color:#2d7ef7; text-decoration:none; }
        .actions { display:flex; gap:10px; flex-wrap:wrap; margin-bottom:16px; }
        .topbar { display:flex; justify-content:space-between; align-items:center; margin-bottom:16px; }
    </style>
</head>
<body>
<div class="wrapper">
    <?php if(!isset($_SESSION['admin'])) { ?>
        <h2>Admin Login</h2>
        <?php if($message !== "") { echo '<div class="message">'.htmlspecialchars($message).'</div>'; } ?>
        <form method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="login">Login</button>
        </form>
        <p class="small">Return to <a href="voting_home.php">home page</a></p>
    <?php } else { ?>
        <div class="topbar">
            <h2>Admin - Manage Voting</h2>
            <div class="actions">
                <a href="voting_home.php">Home Page</a>
                <a href="admin_voting.php?logout=1">Logout</a>
            </div>
        </div>

        <?php if($message !== "") { echo '<div class="message">'.htmlspecialchars($message).'</div>'; } ?>

        <div class="grid">
            <div class="box">
                <h3>Add Candidate</h3>
                <form method="POST">
                    <input type="text" name="name" placeholder="Candidate Name" required>
                    <input type="text" name="party" placeholder="Party (optional)">
                    <textarea name="manifesto" placeholder="Candidate description or manifesto" rows="4"></textarea>
                    <button type="submit" name="add_candidate">Add Candidate</button>
                </form>
            </div>
            <div class="box">
                <h3>Voting Statistics</h3>
                <p class="small"><strong>Registered voters:</strong> <?php echo intval($total_voters); ?></p>
                <p class="small"><strong>Votes cast:</strong> <?php echo intval($total_votes); ?></p>
                <p class="small"><a href="results.php">View current results</a></p>
            </div>
        </div>

        <div class="grid" style="margin-top:24px;">
            <div class="box">
                <h3>Candidates</h3>
                <?php if(mysqli_num_rows($candidates) === 0) { echo '<p>No candidates available.</p>'; } else { ?>
                    <?php while($candidate = mysqli_fetch_assoc($candidates)) { ?>
                        <div class="list-item">
                            <strong><?php echo htmlspecialchars($candidate['name']); ?></strong><br>
                            <span class="small">Party: <?php echo htmlspecialchars($candidate['party'] ?: 'None'); ?></span><br>
                            <span class="small">Votes: <?php echo intval($candidate['votes_count']); ?></span><br>
                            <a href="admin_voting.php?delete_candidate=<?php echo $candidate['id']; ?>" onclick="return confirm('Remove candidate?');">Remove</a>
                        </div>
                    <?php } ?>
                <?php } ?>
            </div>
            <div class="box">
                <h3>Unverified Voters</h3>
                <?php if(mysqli_num_rows($pending_voters) === 0) { echo '<p>No voters awaiting verification.</p>'; } else { ?>
                    <?php while($voter = mysqli_fetch_assoc($pending_voters)) { ?>
                        <div class="list-item">
                            <strong><?php echo htmlspecialchars($voter['full_name']); ?></strong><br>
                            <span class="small">National ID: <?php echo htmlspecialchars($voter['national_id']); ?></span><br>
                            <span class="small">Email: <?php echo htmlspecialchars($voter['email']); ?></span><br>
                            <a href="admin_voting.php?verify_voter=<?php echo $voter['id']; ?>">Verify</a>
                        </div>
                    <?php } ?>
                <?php } ?>
            </div>
        </div>
    <?php } ?>
</div>
</body>
</html>
