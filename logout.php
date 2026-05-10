<?php
require_once 'includes/functions.php';
require_once 'includes/db.php';
logActivity($conn, $_SESSION['user_id'], "Logged out");
session_destroy();
header("Location: index.php");
exit();
?>
