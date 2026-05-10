<?php
session_start();

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] == 'admin';
}

function isStudent() {
    return isset($_SESSION['role']) && $_SESSION['role'] == 'student';
}

function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: ../index.php");
        exit();
    }
}

function requireAdmin() {
    if (!isLoggedIn() || !isAdmin()) {
        header("Location: ../index.php");
        exit();
    }
}

function requireStudent() {
    if (!isLoggedIn() || !isStudent()) {
        header("Location: ../index.php");
        exit();
    }
}

function logActivity($conn, $user_id, $action) {
    $ip = $_SERVER['REMOTE_ADDR'];
    $sql = "INSERT INTO activity_log (user_id, action, ip_address) VALUES ('$user_id', '$action', '$ip')";
    mysqli_query($conn, $sql);
}

function getGrade($marks) {
    if ($marks >= 90) return ["A+", 4.0];
    if ($marks >= 80) return ["A",  3.7];
    if ($marks >= 70) return ["B+", 3.3];
    if ($marks >= 60) return ["B",  3.0];
    if ($marks >= 50) return ["C+", 2.7];
    if ($marks >= 40) return ["C",  2.3];
    if ($marks >= 32) return ["D",  1.7];
    return ["F", 0.0];
}
?>
