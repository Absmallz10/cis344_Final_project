<?php

require_once 'RealEstateDatabase.php';

$db = new RealEstateDatabase();

$properties = $db->getProperties();

include 'header.php';

?>

<h2>Available Properties</h2>

<?php while ($property = $properties->fetch_assoc()): ?>

    <div class="property-card">

        <h3><?php echo $property['title']; ?></h3>

        <p>
            <strong>Type:</strong>
            <?php echo $property['propertyType']; ?>
        </p>

        <p>
            <strong>City:</strong>
            <?php echo $property['city']; ?>
        </p>

        <p>
            <strong>Price:</strong>
            $<?php echo $property['price']; ?>
        </p>

        <p>
            <strong>Status:</strong>
            <?php echo $property['status']; ?>
        </p>

        <p>
            <strong>Agent:</strong>
            <?php echo $property['agentName']; ?>
        </p>

        <a class="btn"
           href="property_details.php?id=<?php echo $property['propertyId']; ?>">
           View Details
        </a>

    </div>

<?php endwhile; ?>

<?php include 'footer.php'; ?>