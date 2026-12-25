//Supplier Management	Member 3

<?php
// Supplier Management
require_once "../includes/db.php";

$message = "";
$edit_id = "";
$edit_name = "";
$edit_contact = "";
$edit_address = "";

// Add or update a supplier
if (isset($_POST["save"])) {
    $id = (int) $_POST["supplier_id"];
    // real_escape_string lets names like Rahim's Store save safely
    $name = $conn->real_escape_string(trim($_POST["supplier_name"]));
    $contact = $conn->real_escape_string(trim($_POST["contact"]));
    $address = $conn->real_escape_string(trim($_POST["address"]));

    if ($name == "") {
        $message = "Supplier name is required";
    } elseif ($id == 0) {
        $sql = "INSERT INTO supplier (supplier_name, contact, address)
                VALUES ('$name', '$contact', '$address')";
        if ($conn->query($sql) === TRUE) {
            $message = "Supplier added successfully";
        } else {
            $message = "Error: " . $conn->error;
        }
    } else {
        $sql = "UPDATE supplier SET supplier_name='$name', contact='$contact', address='$address'
                WHERE supplier_id=$id";
        if ($conn->query($sql) === TRUE) {
            $message = "Supplier updated successfully";
        } else {
            $message = "Error: " . $conn->error;
        }
    }
}

// Delete a supplier
if (isset($_GET["delete"])) {
    $id = (int) $_GET["delete"];

    // a supplier that still has products cannot be deleted
    $check = $conn->query("SELECT product_id FROM product WHERE supplier_id=$id");

    if ($check->num_rows > 0) {
        $message = "This supplier cannot be deleted because it still has products";
    } elseif ($conn->query("DELETE FROM supplier WHERE supplier_id=$id") === TRUE) {
        $message = "Supplier deleted";
    } else {
        $message = "Error: " . $conn->error;
    }
}

// Load a supplier into the form for editing
if (isset($_GET["edit"])) {
    $id = (int) $_GET["edit"];
    $result = $conn->query("SELECT * FROM supplier WHERE supplier_id=$id");
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $edit_id = $row["supplier_id"];
        $edit_name = $row["supplier_name"];
        $edit_contact = $row["contact"];
        $edit_address = $row["address"];
    }
}
?>

<div class="box">
  <h2>Supplier Management</h2>

  <p><?php echo $message; ?></p>

  <?php
  if ($edit_id == "") {
      echo "<h3>Add Supplier</h3>";
  } else {
      echo "<h3>Edit Supplier</h3>";
  }
  ?>

  <form method="POST" action="feature6.php">
    <input type="hidden" name="supplier_id" value="<?php echo $edit_id; ?>">

    Supplier Name:<br>
    <input type="text" name="supplier_name" maxlength="100" value="<?php echo htmlspecialchars((string) $edit_name); ?>" required><br><br>

    Contact:<br>
    <input type="text" name="contact" maxlength="50" value="<?php echo htmlspecialchars((string) $edit_contact); ?>"><br><br>

    Address:<br>
    <input type="text" name="address" maxlength="200" value="<?php echo htmlspecialchars((string) $edit_address); ?>"><br><br>

    <button type="submit" name="save">Save</button>
    <a href="feature6.php">Clear</a>
  </form>

  <h3>All Suppliers</h3>

  <table>
    <tr>
      <th>ID</th>
      <th>Supplier Name</th>
      <th>Contact</th>
      <th>Address</th>
      <th>Products Supplied</th>
      <th>Actions</th>
    </tr>
    <?php
    $sql = "SELECT supplier.supplier_id, supplier.supplier_name, supplier.contact, supplier.address,
                   GROUP_CONCAT(product.product_name SEPARATOR ', ') AS products
            FROM supplier
            LEFT JOIN product ON supplier.supplier_id = product.supplier_id
            GROUP BY supplier.supplier_id, supplier.supplier_name, supplier.contact, supplier.address";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row["supplier_id"] . "</td>";
            echo "<td>" . htmlspecialchars((string) $row["supplier_name"]) . "</td>";
            echo "<td>" . htmlspecialchars((string) $row["contact"]) . "</td>";
            echo "<td>" . htmlspecialchars((string) $row["address"]) . "</td>";
            echo "<td>" . htmlspecialchars((string) $row["products"]) . "</td>";
            echo "<td>";
            echo "<a href='feature6.php?edit=" . $row["supplier_id"] . "'>Edit</a> | ";
            echo "<a href='feature6.php?delete=" . $row["supplier_id"] . "' onclick=\"return confirm('Delete this supplier?');\">Delete</a>";
            echo "</td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='6'>No suppliers found.</td></tr>";
    }
    ?>
  </table>
</div>

<?php include "../includes/footer.php"; ?>

