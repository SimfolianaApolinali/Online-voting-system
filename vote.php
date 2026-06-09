<?php
session_start();
include 'db.php';

if(!isset($_SESSION['voter_id'])) {
    header('Location: voter_login.php');
    exit();
}

$voter_id = intval($_SESSION['voter_id']);
$message = "";

$voter_query = mysqli_query($conn, "SELECT * FROM voters WHERE id='$voter_id'");
if(mysqli_num_rows($voter_query) !== 1) {
    session_destroy();
    header('Location: voter_login.php');
    exit();
}
$voter = mysqli_fetch_assoc($voter_query);

if($voter['has_voted']) {
    $message = "You have already voted. View results or return to the homepage.";
}

if(isset($_POST['vote']) && !$voter['has_voted']) {
    $candidate_id = intval($_POST['candidate_id']);
    $candidate_check = mysqli_query($conn, "SELECT * FROM candidates WHERE id='$candidate_id'");

    if(mysqli_num_rows($candidate_check) === 1) {
        $insert = mysqli_query($conn,
            "INSERT INTO votes (voter_id, candidate_id) VALUES ('$voter_id', '$candidate_id')"
        );
        if($insert) {
            mysqli_query($conn, "UPDATE candidates SET votes_count = votes_count + 1 WHERE id='$candidate_id'");
            mysqli_query($conn, "UPDATE voters SET has_voted = 1 WHERE id='$voter_id'");
            $message = "Your vote has been recorded successfully. Thank you for participating.";
            $voter['has_voted'] = 1;
        } else {
            $message = "There was an error recording your vote. Please try again.";
        }
    } else {
        $message = "Invalid selection. Please select a candidate.";
    }
}

$candidates = mysqli_query($conn, "SELECT * FROM candidates ORDER BY name ASC");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Voter - Cast Vote</title>
    <style>
        body { font-family:Arial, sans-serif; background:#edf2fb; margin:0; padding:0; }
        .container { width:100%; max-width:760px; margin:40px auto; padding:24px; background:white; border-radius:12px; box-shadow:0 10px 30px rgba(0,0,0,0.08); }
        h2, h3 { margin:0 0 18px; }
        .message { padding:12px; background:#e3f7e3; border:1px solid #b7e0b7; border-radius:8px; margin-bottom:18px; color:#1b5e20; }
        .warning { padding:12px; background:#ffefef; border:1px solid #f2c1c1; border-radius:8px; margin-bottom:18px; color:#a12b2b; }
        .candidate { border:1px solid #ddd; border-radius:12px; padding:18px; margin-bottom:16px; }
        .candidate h3 { margin:0 0 10px; }
        .candidate p { margin:4px 0; color:#555; }
        .radio { margin-right:10px; }
        .button { padding:12px 20px; background:#2d7ef7; color:white; border:none; border-radius:8px; cursor:pointer; }
        .topbar { display:flex; justify-content:space-between; align-items:center; margin-bottom:24px; }
        .topbar a { text-decoration:none; color:#2d7ef7; }
    </style>
</head>
<body>
<div class="container">
    <div class="topbar">
        <div>
            <strong>Name:</strong> <?php echo htmlspecialchars($voter['full_name']); ?>
            <?php if($voter['has_voted']) { echo ' - <strong>Voted</strong>'; } ?>
        </div>
        <div><a href="logout.php?redirect=voter_login.php">Logout</a></div>
    </div>

    <h2>Cast Vote</h2>
    <?php if($message !== "") { echo '<div class="message">'.htmlspecialchars($message).'</div>'; } ?>
    <?php if($voter['has_voted']) { ?>
        <div class="warning">You have already voted. You can view the results below.</div>
        <p><a href="results.php">View Results</a></p>
    <?php } else { ?>
        <form method="POST">
            <?php if(mysqli_num_rows($candidates) === 0) { ?>
                <div class="warning">There are no candidates available at this time. Contact the administrator.</div>
            <?php } else { ?>
                <?php while($candidate = mysqli_fetch_assoc($candidates)) { ?>
                    <div class="candidate">
                        <label>
                            <input class="radio" type="radio" name="candidate_id" value="<?php echo $candidate['id']; ?>" required>
                            <strong><?php echo htmlspecialchars($candidate['name']); ?></strong>
                        </label>
                        <?php if($candidate['party']) { ?><p><strong>Party:</strong> <?php echo htmlspecialchars($candidate['party']); ?></p><?php } ?>
                        <?php if($candidate['manifesto']) { ?><p><?php echo nl2br(htmlspecialchars($candidate['manifesto'])); ?></p><?php } ?>
                    </div>
                <?php } ?>
                <button class="button" type="submit" name="vote">Confirm Vote</button>
            <?php } ?>
        </form>
    <?php } ?>
</div>
</body>
</html>
