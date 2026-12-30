<?php
//Supplier Management	Member 3
require_once "../includes/db.php";
require_once "../includes/header.php";

$message = "";

if (isset($_POST["save"])) {
    $name = $conn->real_escape_string(trim($_POST["supplier_name"]));
    $contact = $conn->real_escape_string(trim($_POST["contact"]));
    $address = $conn->real_escape_string(trim($_POST["address"]));

    if ($name == "") {
        $message = "Supplier name is required";
    } else {
        $conn->query("INSERT INTO supplier (supplier_name, contact, address) VALUES ('$name', '$contact', '$address')");
        $message = "Supplier added successfully";
    }
}

if (isset($_GET["delete"])) {
    $id = (int) $_GET["delete"];
    if ($conn->query("SELECT * FROM product WHERE supplier_id=$id")->num_rows > 0) {
        $message = "This supplier cannot be deleted because it still has products";
    } else {
        $conn->query("DELETE FROM supplier WHERE supplier_id=$id");
        $message = "Supplier deleted";
    }
}
?>

<div class="box">
  <h2>Supplier Management</h2>
  <p><?php echo $message; ?></p>

  <h3>Add Supplier</h3>
  <form method="POST" action="feature6.php">
    Supplier Name:<br>
    <input type="text" name="supplier_name" maxlength="100" required><br><br>
    Contact:<br>
    <input type="text" name="contact" maxlength="50"><br><br>
    Address:<br>
    <input type="text" name="address" maxlength="200"><br><br>
    <button type="submit" name="save">Save</button>
  </form>

  <h3>All Suppliers</h3>
  <table>
    <tr><th>ID</th><th>Supplier Name</th><th>Contact</th><th>Address</th><th>Products Supplied</th><th>Actions</th></tr>
    <?php
    $result = $conn->query("SELECT supplier.supplier_id, supplier_name, contact, address,
                                   GROUP_CONCAT(product_name SEPARATOR ', ')
                            FROM supplier
                            LEFT JOIN product ON supplier.supplier_id = product.supplier_id
                            GROUP BY supplier.supplier_id");

    foreach ($result as $row) {
        echo "<tr>";
        foreach ($row as $value) {
            echo "<td>" . htmlspecialchars((string) $value) . "</td>";
        }
        echo "<td><a href='feature6.php?delete={$row['supplier_id']}' onclick=\"return confirm('Delete this supplier?');\">Delete</a></td></tr>";
    }
    if ($result->num_rows == 0) echo "<tr><td colspan='6'>No suppliers found.</td></tr>";
    ?>
  </table>
</div>

<?php include "../includes/footer.php"; ?>