<?php

require_once 'auth.php';
require_once 'RealEstateDatabase.php';

requireAgent();

$db = new RealEstateDatabase();

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $propertyType = $_POST['propertyType'];
    $address = $_POST['address'];
    $city = $_POST['city'];
    $price = $_POST['price'];
    $status = $_POST['status'];
    $agentId = $_SESSION['userId'];

    if ($db->addProperty($title, $propertyType, $address, $city, $price, $status, $agentId)) {
        $message = "Property added successfully.";
    } else {
        $message = "Failed to add property.";
    }
}

include 'header.php';

?>

<h2>Add Property</h2>

<?php if ($message != ""): ?>
    <p class="success"><?php echo $message; ?></p>
<?php endif; ?>

<form method="POST">
    <label>Title</label>
    <input type="text" name="title" required>

    <label>Property Type</label>
    <input type="text" name="propertyType" required>

    <label>Address</label>
    <input type="text" name="address" required>

    <label>City</label>
    <input type="text" name="city" required>

    <label>Price</label>
    <input type="number" step="0.01" name="price" required>

    <label>Status</label>
    <select name="status" required>
        <option value="available">Available</option>
        <option value="sold">Sold</option>
        <option value="rented">Rented</option>
    </select>

    <button type="submit">Add Property</button>
</form>

<?php include 'footer.php'; ?>