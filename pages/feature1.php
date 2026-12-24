
// Business Registration  Member 1
<?php
require_once "../includes/db.php";
require_once "../includes/header.php";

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

<?php
$sql_list = "SELECT business_id, business_name, address, contact, owner_id FROM business";
$result = $conn->query($sql_list);
?>

<h3>Registered Businesses</h3>
<table border="1" cellpadding="6">
    <tr>
        <th>ID</th>
        <th>Business Name</th>
        <th>Address</th>
        <th>Contact</th>
        <th>Owner ID</th>
    </tr>
    <?php
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row["business_id"] . "</td>";
            echo "<td>" . $row["business_name"] . "</td>";
            echo "<td>" . $row["address"] . "</td>";
            echo "<td>" . $row["contact"] . "</td>";
            echo "<td>" . $row["owner_id"] . "</td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='5'>No businesses found.</td></tr>";
    }
    ?>
</table>
<?php include "../includes/footer.php"; ?>