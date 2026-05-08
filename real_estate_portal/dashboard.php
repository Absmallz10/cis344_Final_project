<?php

require_once 'auth.php';
require_once 'RealEstateDatabase.php';

requireLogin();

$db = new RealEstateDatabase();

$user = $db->getUserDetails($_SESSION['userId']);
$inquiries = $db->getUserInquiries($_SESSION['userId']);
$favorites = $db->getUserFavorites($_SESSION['userId']);

include 'header.php';

?>

<h2>Dashboard</h2>

<p><strong>Username:</strong> <?php echo $user['userName']; ?></p>

<p><strong>Contact:</strong> <?php echo $user['contactInfo']; ?></p>

<p><strong>Role:</strong> <?php echo ucfirst($user['userType']); ?></p>

<?php if ($_SESSION['userType'] === 'agent'): ?>

    <h3>Agent Controls</h3>

    <a class="btn" href="add_property.php">Add New Property</a>

<?php endif; ?>

<h3>Your Inquiries</h3>

<table>
    <tr>
        <th>Inquiry ID</th>
        <th>Property ID</th>
        <th>Message</th>
        <th>Date</th>
    </tr>

    <?php while ($row = $inquiries->fetch_assoc()): ?>

        <tr>
            <td><?php echo $row['inquiryId']; ?></td>
            <td><?php echo $row['propertyId']; ?></td>
            <td><?php echo $row['message']; ?></td>
            <td><?php echo $row['inquiryDate']; ?></td>
        </tr>

    <?php endwhile; ?>

</table>

<h3>Your Favorite Properties</h3>

<table>
    <tr>
        <th>Property Title</th>
        <th>City</th>
        <th>Price</th>
        <th>Status</th>
    </tr>

    <?php while ($fav = $favorites->fetch_assoc()): ?>

        <tr>
            <td><?php echo $fav['title']; ?></td>
            <td><?php echo $fav['city']; ?></td>
            <td>$<?php echo $fav['price']; ?></td>
            <td><?php echo $fav['status']; ?></td>
        </tr>

    <?php endwhile; ?>

</table>

<?php include 'footer.php'; ?>