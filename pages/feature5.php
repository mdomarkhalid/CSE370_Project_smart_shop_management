<?php
//Inventory Tracking    Member 3
require_once "../includes/db.php";
require_once "../includes/header.php";

$message = "";

if (isset($_POST["save"])) {
    $branch_name = $conn->real_escape_string(trim($_POST["branch_name"]));
    $product_name = $conn->real_escape_string(trim($_POST["product_name"]));
    $qty = (int)$_POST["stock_quantity"];

    // find the IDs of the typed names
    $b = $conn->query("SELECT branch_id FROM branch WHERE branch_name='$branch_name' LIMIT 1")->fetch_assoc();
    $p = $conn->query("SELECT product_id FROM product WHERE product_name='$product_name' LIMIT 1")->fetch_assoc();

    if (!$b) {
        $message = "Branch not found. Add it in Branch Management first";
    } elseif (!$p) {
        $message = "Product not found. Add it in Product Management first";
    } else {
        $branch = $b["branch_id"];
        $product = $p["product_id"];
        $where = "WHERE branch_id=$branch AND product_id=$product";

        if ($conn->query("SELECT * FROM inventory $where")->num_rows > 0) {
            $conn->query("UPDATE inventory SET stock_quantity = stock_quantity + $qty $where");
        } else {
            $conn->query("INSERT INTO inventory (branch_id, product_id, stock_quantity) VALUES ($branch, $product, $qty)");
        }
        $message = "Stock added successfully";
    }
}

if (isset($_GET["delete"])) {
    $id = (int)$_GET["delete"];
    $conn->query("DELETE FROM inventory WHERE inventory_id=$id");
    $message = "Stock record deleted";
}

$filter = (int)($_GET["filter_branch"] ?? 0);
$branches = $conn->query("SELECT * FROM branch")->fetch_all(MYSQLI_ASSOC);
?>

<div class="box">
  <h2>Inventory Tracking</h2>
  <p><?php echo $message; ?></p>

  <h3>Add Stock</h3>
  <form method="POST" action="feature5.php">
    Branch:<br>
    <input type="text" name="branch_name" required><br><br>

    Product:<br>
    <input type="text" name="product_name" required><br><br>

    Stock Quantity:<br>
    <input type="number" name="stock_quantity" min="1" required><br><br>

    <button type="submit" name="save">Save</button>
  </form>

  <h3>Available Stock</h3>
  <form method="GET" action="feature5.php">
    Show branch:
    <select name="filter_branch">
      <option value="0">All branches</option>
      <?php
      foreach ($branches as $b) {
          $selected = $b["branch_id"] == $filter ? "selected" : "";
          echo "<option value='{$b['branch_id']}' $selected>{$b['branch_name']}</option>";
      }
      ?>
    </select>
    <button type="submit">View</button>
  </form><br>

  <table>
    <tr><th>ID</th><th>Branch</th><th>Product</th><th>Category</th><th>Stock Quantity</th><th>Actions</th></tr>
    <?php
    $sql = "SELECT inventory_id, branch_name, product_name, category, stock_quantity
            FROM inventory
            JOIN branch ON inventory.branch_id = branch.branch_id
            JOIN product ON inventory.product_id = product.product_id";
    if ($filter > 0) $sql .= " WHERE inventory.branch_id = $filter";
    $result = $conn->query($sql . " ORDER BY branch_name, product_name");

    foreach ($result as $row) {
        echo "<tr><td>" . implode("</td><td>", $row) . "</td>";
        echo "<td><a href='feature5.php?delete={$row['inventory_id']}' onclick=\"return confirm('Delete this stock record?');\">Delete</a></td></tr>";
    }
    if ($result->num_rows == 0) echo "<tr><td colspan='6'>No stock found.</td></tr>";
    ?>
  </table>
</div>

<?php include "../includes/footer.php"; ?>