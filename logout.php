<?php
session_start();
if(isset($_SESSION['voter_id']) || isset($_SESSION['admin'])) {
    session_destroy();
}
$redirect = 'voting_home.php';
if(isset($_GET['redirect']) && in_array($_GET['redirect'], ['voter_login.php', 'voting_home.php', 'admin_voting.php'])) {
    $redirect = $_GET['redirect'];
}
header('Location: ' . $redirect);
exit();
?>