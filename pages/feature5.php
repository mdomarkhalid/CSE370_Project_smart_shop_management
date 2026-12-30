<?php
//Inventory Tracking    Member 3
require_once "../includes/db.php";

// add stock
if (isset($_POST["save"])) {
    $branch = (int) $_POST["branch_id"];
    $product = (int) $_POST["product_id"];
    $qty = (int) $_POST["stock_quantity"];

    $check = $conn->query("SELECT * FROM inventory WHERE branch_id=$branch AND product_id=$product");
    if ($check->num_rows > 0) {
        $conn->query("UPDATE inventory SET stock_quantity = stock_quantity + $qty
                      WHERE branch_id=$branch AND product_id=$product");
    } else {
        $conn->query("INSERT INTO inventory (branch_id, product_id, stock_quantity)
                      VALUES ($branch, $product, $qty)");
    }
}

// delete stock
if (isset($_GET["delete"])) {
    $id = (int) $_GET["delete"];
    $conn->query("DELETE FROM inventory WHERE inventory_id=$id");
}
?>

<div class="box">
  <h2>Inventory Tracking</h2>

  <h3>Add Stock</h3>
  <form method="POST" action="feature5.php">
    Branch:<br>
    <select name="branch_id" required>
      <option value="">-- Select branch --</option>
      <?php
      foreach ($conn->query("SELECT * FROM branch") as $b) {
          echo "<option value='" . $b["branch_id"] . "'>" . $b["branch_name"] . "</option>";
      }
      ?>
    </select><br><br>

    Product:<br>
    <select name="product_id" required>
      <option value="">-- Select product --</option>
      <?php
      foreach ($conn->query("SELECT * FROM product") as $p) {
          echo "<option value='" . $p["product_id"] . "'>" . $p["product_name"] . "</option>";
      }
      ?>
    </select><br><br>

    Stock Quantity:<br>
    <input type="number" name="stock_quantity" min="1" required><br><br>

    <button type="submit" name="save">Save</button>
  </form>

  <h3>Available Stock</h3>
  <table>
    <tr><th>ID</th><th>Branch</th><th>Product</th><th>Category</th><th>Stock Quantity</th><th>Actions</th></tr>
    <?php
    $sql = "SELECT * FROM inventory
            JOIN branch ON inventory.branch_id = branch.branch_id
            JOIN product ON inventory.product_id = product.product_id
            ORDER BY branch_name";

    foreach ($conn->query($sql) as $row) {
        echo "<tr>";
        echo "<td>" . $row["inventory_id"] . "</td>";
        echo "<td>" . $row["branch_name"] . "</td>";
        echo "<td>" . $row["product_name"] . "</td>";
        echo "<td>" . $row["category"] . "</td>";
        echo "<td>" . $row["stock_quantity"] . "</td>";
        echo "<td><a href='feature5.php?delete=" . $row["inventory_id"] . "'>Delete</a></td>";
        echo "</tr>";
    }
    ?>
  </table>
</div>

<?php include "../includes/footer.php"; ?>