// Branch Management - Member 1
<?php
require_once "../includes/db.php";
require_once "../includes/header.php";

$message = "";
$edit_id = "";
$edit_name = "";
$edit_address = "";
$edit_contact = "";
$edit_business = "";

if (isset($_POST["save"])) {
    $id = $_POST["branch_id"];
    $name = $_POST["branch_name"];
    $address = $_POST["address"];
    $contact = $_POST["contact"];
    $business_id = $_POST["business_id"];

    if ($id == "") {
        $sql = "INSERT INTO branch (branch_name, address, contact, business_id)
                VALUES ('$name', '$address', '$contact', '$business_id')";
        if ($conn->query($sql) === TRUE) {
            $message = "Branch added successfully";
        } else {
            $message = "Error: " . $conn->error;
        }
    } else {
        $sql = "UPDATE branch SET branch_name='$name', address='$address', contact='$contact', business_id='$business_id'
                WHERE branch_id=$id";
        if ($conn->query($sql) === TRUE) {
            $message = "Branch updated successfully";
        } else {
            $message = "Error: " . $conn->error;
        }
    }
}

if (isset($_GET["delete"])) {
    $id = $_GET["delete"];
    $sql = "DELETE FROM branch WHERE branch_id=$id";
    if ($conn->query($sql) === TRUE) {
        $message = "Branch deleted";
    } else {
        $message = "This branch cannot be deleted because it already has stock, sales, staff or other records";
    }
}

if (isset($_GET["edit"])) {
    $id = $_GET["edit"];
    $result = $conn->query("SELECT * FROM branch WHERE branch_id=$id");
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $edit_id = $row["branch_id"];
        $edit_name = $row["branch_name"];
        $edit_address = $row["address"];
        $edit_contact = $row["contact"];
        $edit_business = $row["business_id"];
    }
}
?>

<div class="box">
  <h2>Branch Management</h2>

  <p><?php echo $message; ?></p>

  <?php
  if ($edit_id == "") {
      echo "<h3>Add Branch</h3>";
  } else {
      echo "<h3>Edit Branch</h3>";
  }
  ?>

  <form method="POST" action="feature2.php">
    <input type="hidden" name="branch_id" value="<?php echo $edit_id; ?>">

    Branch Name:<br>
    <input type="text" name="branch_name" value="<?php echo $edit_name; ?>" required><br><br>

    Address:<br>
    <input type="text" name="address" value="<?php echo $edit_address; ?>"><br><br>

    Contact:<br>
    <input type="text" name="contact" value="<?php echo $edit_contact; ?>"><br><br>

    Business:<br>
    <select name="business_id" required>
      <option value="">-- Select business --</option>
      <?php
      $businesses = $conn->query("SELECT business_id, business_name FROM business");
      while ($b = $businesses->fetch_assoc()) {
          if ($b["business_id"] == $edit_business) {
              $selected = "selected";
          } else {
              $selected = "";
          }
          echo "<option value='" . $b["business_id"] . "' $selected>" . $b["business_name"] . "</option>";
      }
      ?>
    </select><br><br>

    <button type="submit" name="save">Save</button>
    <a href="feature2.php">Clear</a>
  </form>

  <h3>All Branches</h3>

  <table>
    <tr>
      <th>ID</th>
      <th>Branch Name</th>
      <th>Address</th>
      <th>Contact</th>
      <th>Business</th>
      <th>Actions</th>
    </tr>
    <?php
    $sql = "SELECT branch.branch_id, branch.branch_name, branch.address, branch.contact, business.business_name
            FROM branch
            JOIN business ON branch.business_id = business.business_id";
    $result = $conn->query($sql);
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row["branch_id"] . "</td>";
        echo "<td>" . $row["branch_name"] . "</td>";
        echo "<td>" . $row["address"] . "</td>";
        echo "<td>" . $row["contact"] . "</td>";
        echo "<td>" . $row["business_name"] . "</td>";
        echo "<td>";
        echo "<a href='feature2.php?edit=" . $row["branch_id"] . "'>Edit</a> | ";
        echo "<a href='feature2.php?delete=" . $row["branch_id"] . "' onclick=\"return confirm('Delete this branch?');\">Delete</a>";
        echo "</td>";
        echo "</tr>";
    }
    ?>
  </table>
</div>

<?php include "../includes/footer.php"; ?>