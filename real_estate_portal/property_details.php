<?php

require_once 'RealEstateDatabase.php';

$db = new RealEstateDatabase();

if (!isset($_GET['id'])) {
    header("Location: properties.php");
    exit();
}

$property = $db->getPropertyById($_GET['id']);

include 'header.php';

?>

<h2><?php echo $property['title']; ?></h2>

<p><strong>Type:</strong> <?php echo $property['propertyType']; ?></p>
<p><strong>Address:</strong> <?php echo $property['address']; ?></p>
<p><strong>City:</strong> <?php echo $property['city']; ?></p>
<p><strong>Price:</strong> $<?php echo $property['price']; ?></p>
<p><strong>Status:</strong> <?php echo $property['status']; ?></p>

<?php if (isset($_SESSION['userId']) && $_SESSION['userType'] !== 'agent'): ?>

    <a class="btn" href="submit_inquiry.php?propertyId=<?php echo $property['propertyId']; ?>">
        Submit Inquiry
    </a>

<?php elseif (!isset($_SESSION['userId'])): ?>

    <p>Please <a href="login.php">login</a> to submit an inquiry.</p>

<?php endif; ?>

<?php include 'footer.php'; ?>