<?php

require_once 'RealEstateDatabase.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $db = new RealEstateDatabase();

    $userName = $_POST['userName'];
    $contactInfo = $_POST['contactInfo'];
    $password = $_POST['password'];
    $userType = $_POST['userType'];

    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    if ($db->addUser($userName, $contactInfo, $passwordHash, $userType)) {
        $message = "Registration successful. You can now login.";
    } else {
        $message = "Registration failed. Username may already exist.";
    }
}

include 'header.php';

?>

<h2>Register</h2>

<?php if ($message != ""): ?>
    <p class="success"><?php echo $message; ?></p>
<?php endif; ?>

<form method="POST">
    <label>Username</label>
    <input type="text" name="userName" required>

    <label>Contact Info</label>
    <input type="text" name="contactInfo" required>

    <label>Password</label>
    <input type="password" name="password" required>

    <label>User Type</label>
    <select name="userType" required>
        <option value="agent">Agent</option>
        <option value="buyer">Buyer</option>
        <option value="renter">Renter</option>
    </select>

    <button type="submit">Register</button>
</form>

<?php include 'footer.php'; ?>