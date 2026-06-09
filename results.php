<?php
include 'db.php';

$result = mysqli_query($conn, "SELECT * FROM candidates ORDER BY votes_count DESC, name ASC");
$total_votes = 0;
$votes_result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM votes");
if($votes_result && mysqli_num_rows($votes_result) > 0) {
    $row = mysqli_fetch_assoc($votes_result);
    $total_votes = intval($row['total']);
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Voting Results</title>
    <style>
        body { font-family:Arial, sans-serif; background:#f2f7ff; margin:0; padding:0; }
        .container { width:100%; max-width:760px; margin:40px auto; background:white; border-radius:12px; padding:24px; box-shadow:0 10px 24px rgba(0,0,0,0.08); }
        h2 { margin-top:0; }
        .card { border:1px solid #ddd; border-radius:12px; padding:18px; margin-bottom:12px; }
        .card h3 { margin:0 0 8px; }
        .card p { margin:6px 0; color:#555; }
        .topbar { display:flex; justify-content:space-between; align-items:center; margin-bottom:24px; }
        .topbar a { text-decoration:none; color:#2d7ef7; }
        .summary { margin-bottom:20px; padding:16px; background:#eef1ff; border-radius:12px; color:#253858; }
    </style>
</head>
<body>
<div class="container">
    <div class="topbar">
        <h2>Voting Results</h2>
        <a href="voting_home.php">Return to Home</a>
    </div>
    <div class="summary">
        <strong>Total Votes Cast:</strong> <?php echo $total_votes; ?>
    </div>
    <?php if(mysqli_num_rows($result) === 0) { ?>
        <p>There are no candidates available at this time.</p>
    <?php } else { ?>
        <?php while($candidate = mysqli_fetch_assoc($result)) { ?>
            <div class="card">
                <h3><?php echo htmlspecialchars($candidate['name']); ?></h3>
                <?php if($candidate['party']) { ?><p><strong>Party:</strong> <?php echo htmlspecialchars($candidate['party']); ?></p><?php } ?>
                <?php if($candidate['manifesto']) { ?><p><?php echo nl2br(htmlspecialchars($candidate['manifesto'])); ?></p><?php } ?>
                <p><strong>Votes:</strong> <?php echo intval($candidate['votes_count']); ?></p>
            </div>
        <?php } ?>
    <?php } ?>
</div>
</body>
</html>
