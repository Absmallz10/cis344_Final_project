<?php

require_once 'auth.php';
require_once 'RealEstateDatabase.php';

requireLogin();

$db = new RealEstateDatabase();

if (!isset($_GET['propertyId'])) {
    header("Location: properties.php");
    exit();
}

$propertyId = $_GET['propertyId'];
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $userId = $_SESSION['userId'];
    $inquiryMessage = $_POST['message'];

    if ($db->addInquiry($userId, $propertyId, $inquiryMessage)) {
        $message = "Inquiry submitted successfully.";
    } else {
        $message = "Failed to submit inquiry.";
    }
}

include 'header.php';

?>

<h2>Submit Inquiry</h2>

<?php if ($message != ""): ?>
    <p class="success"><?php echo $message; ?></p>
<?php endif; ?>

<form method="POST">
    <label>Message</label>
    <textarea name="message" required></textarea>

    <button type="submit">Submit Inquiry</button>
</form>

<?php include 'footer.php'; ?>