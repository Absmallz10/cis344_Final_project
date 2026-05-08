<?php

require_once 'RealEstateDatabase.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $db = new RealEstateDatabase();

    $userName = $_POST['userName'];
    $password = $_POST['password'];

    $user = $db->getUserByUsername($userName);

    if ($user && password_verify($password, $user['passwordHash'])) {
        $_SESSION['userId'] = $user['userId'];
        $_SESSION['userName'] = $user['userName'];
        $_SESSION['userType'] = $user['userType'];

        header("Location: dashboard.php");
        exit();
    } else {
        $message = "Invalid username or password.";
    }
}

include 'header.php';

?>

<h2>Login</h2>

<?php if ($message != ""): ?>
    <p class="error"><?php echo $message; ?></p>
<?php endif; ?>

<form method="POST">
    <label>Username</label>
    <input type="text" name="userName" required>

    <label>Password</label>
    <input type="password" name="password" required>

    <button type="submit">Login</button>
</form>

<p>Test password for sample users: <strong>password</strong></p>

<?php include 'footer.php'; ?>