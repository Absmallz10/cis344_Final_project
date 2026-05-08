<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Real Estate Portal</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>Real Estate Agency Portal</h1>

    <nav>
        <a href="index.php">Home</a>
        <a href="properties.php">Properties</a>

        <?php if (isset($_SESSION['userId'])): ?>
            <a href="dashboard.php">Dashboard</a>

            <?php if ($_SESSION['userType'] === 'agent'): ?>
                <a href="add_property.php">Add Property</a>
            <?php endif; ?>

            <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="register.php">Register</a>
            <a href="login.php">Login</a>
        <?php endif; ?>
    </nav>
</header>

<main>