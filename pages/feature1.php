<?php
include "../includes/db.php";

$business_name = $address = $contact = $owner_id = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $business_name = $_POST["business_name"];
    $address = $_POST["address"];
    $contact = $_POST["contact"];
    $owner_id = $_POST["owner_id"];

    $sql = "INSERT INTO business (business_name, address, contact, owner_id)
            VALUES ('$business_name', '$address', '$contact', '$owner_id')";

    if ($conn->query($sql) === TRUE) {
        echo "Business registered successfully.";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
<form action="feature1.php" method="POST">
    <label for="business_name">Business Name</label>
    <input type="text" id="business_name" name="business_name" maxlength="100" required>

    <label for="address">Address</label>
    <input type="text" id="address" name="address" maxlength="200">

    <label for="contact">Contact</label>
    <input type="text" id="contact" name="contact" maxlength="50">

    <label for="owner_id">Owner ID</label>
    <input type="number" id="owner_id" name="owner_id">

    <button type="submit">Register Business</button>
</form>