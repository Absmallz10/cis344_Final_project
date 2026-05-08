<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function isLoggedIn() {
    return isset($_SESSION['userId']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: login.php");
        exit();
    }
}

function requireAgent() {
    requireLogin();

    if ($_SESSION['userType'] !== 'agent') {
        header("Location: dashboard.php");
        exit();
    }
}

?>