<?php
//Inventory Tracking	Member 3
require_once "../includes/db.php";
require_once "../includes/header.php";

$message= $edit_id= $edit_branch= $edit_product= $edit_quantity= "";

if (isset($_POST["save"])){
    $id= (int)$_POST["inventory_id"];
    $branch_id= (int)$_POST["branch_id"];
    $product_id= (int)$_POST["product_id"];
    $quantity= (int)$_POST["stock_quantity"];
    $check= $conn->query("SELECT inventory_id FROM inventory
                           WHERE branch_id=$branch_id AND product_id=$product_id AND inventory_id<>$id");
    if($quantity < 0){
        $message= "Stock quantity cannot be negative";
    } 
    elseif($check->num_rows > 0){
        $message= "This product is already in this branch. Edit that row instead";
    } 
    elseif($id == 0){
        $sql= "INSERT INTO inventory (branch_id, product_id, stock_quantity)
                VALUES ($branch_id, $product_id, $quantity)";
        if($conn->query($sql) === TRUE){
            $message= "Stock added successfully";
        } 
        else{
            $message= "Error: " . $conn->error;
        }
    } 
    else{
        $sql= "UPDATE inventory SET branch_id=$branch_id, product_id=$product_id, stock_quantity=$quantity
                WHERE inventory_id=$id";
        if($conn->query($sql) === TRUE){
            $message= "Stock updated successfully";
        } 
        else{
            $message= "Error: " . $conn->error;
        }
    }
}

if(isset($_GET["delete"])){
    $id= (int)$_GET["delete"];
    $sql= "DELETE FROM inventory WHERE inventory_id=$id";
    if($conn->query($sql) === TRUE){
        $message= "Stock record deleted";
    } 
    else{
        $message= "Error: " . $conn->error;
    }
}

if(isset($_GET["edit"])){
    $id= (int) $_GET["edit"];
    $result= $conn->query("SELECT * FROM inventory WHERE inventory_id=$id");
    if($result->num_rows > 0){
        $row= $result->fetch_assoc();
        $edit_id= $row["inventory_id"];
        $edit_branch= $row["branch_id"];
        $edit_product= $row["product_id"];
        $edit_quantity= $row["stock_quantity"];
    }
}

$filter_branch= 0;
if(isset($_GET["filter_branch"])){
    $filter_branch= (int)$_GET["filter_branch"];
}
?>

<div class="box">
  <h2>Inventory Tracking</h2>

  <p><?php echo $message; ?></p>

  <?php
  if ($edit_id == "") {
      echo "<h3>Add Stock</h3>";
  } else {
      echo "<h3>Edit Stock</h3>";
  }
  ?>

  <form method="POST" action="feature5.php">
    <input type="hidden" name="inventory_id" value="<?php echo $edit_id; ?>">

    Branch:<br>
    <select name="branch_id" required>
      <option value="">-- Select branch --</option>
      <?php
      $branches = $conn->query("SELECT branch_id, branch_name FROM branch");
      while ($b = $branches->fetch_assoc()) {
          if ($b["branch_id"] == $edit_branch) {
              $selected = "selected";
          } else {
              $selected = "";
          }
          echo "<option value='" . $b["branch_id"] . "' $selected>" . $b["branch_name"] . "</option>";
      }
      ?>
    </select><br><br>

    Product:<br>
    <select name="product_id" required>
      <option value="">-- Select product --</option>
      <?php
      $products = $conn->query("SELECT product_id, product_name FROM product");
      while ($p = $products->fetch_assoc()) {
          if ($p["product_id"] == $edit_product) {
              $selected = "selected";
          } else {
              $selected = "";
          }
          echo "<option value='" . $p["product_id"] . "' $selected>" . $p["product_name"] . "</option>";
      }
      ?>
    </select><br><br>

    Stock Quantity:<br>
    <input type="number" name="stock_quantity" min="0" value="<?php echo $edit_quantity; ?>" required><br><br>

    <button type="submit" name="save">Save</button>
    <a href="feature5.php">Clear</a>
  </form>

  <h3>Available Stock</h3>

  <form method="GET" action="feature5.php">
    Show branch:
    <select name="filter_branch">
      <option value="0">All branches</option>
      <?php
      $branches = $conn->query("SELECT branch_id, branch_name FROM branch");
      while ($b = $branches->fetch_assoc()) {
          if ($b["branch_id"] == $filter_branch) {
              $selected = "selected";
          } else {
              $selected = "";
          }
          echo "<option value='" . $b["branch_id"] . "' $selected>" . $b["branch_name"] . "</option>";
      }
      ?>
    </select>
    <button type="submit">View</button>
  </form>
  <br>

  <table>
    <tr>
      <th>ID</th>
      <th>Branch</th>
      <th>Product</th>
      <th>Category</th>
      <th>Stock Quantity</th>
      <th>Actions</th>
    </tr>
    <?php
    $sql = "SELECT inventory.inventory_id, inventory.stock_quantity, branch.branch_name,
                   product.product_name, product.category
            FROM inventory
            JOIN branch ON inventory.branch_id = branch.branch_id
            JOIN product ON inventory.product_id = product.product_id";
    if ($filter_branch > 0) {
        $sql .= " WHERE inventory.branch_id = $filter_branch";
    }
    $sql .= " ORDER BY branch.branch_name, product.product_name";

    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row["inventory_id"] . "</td>";
            echo "<td>" . $row["branch_name"] . "</td>";
            echo "<td>" . $row["product_name"] . "</td>";
            echo "<td>" . $row["category"] . "</td>";
            echo "<td>" . $row["stock_quantity"] . "</td>";
            echo "<td>";
            echo "<a href='feature5.php?edit=" . $row["inventory_id"] . "'>Edit</a> | ";
            echo "<a href='feature5.php?delete=" . $row["inventory_id"] . "' onclick=\"return confirm('Delete this stock record?');\">Delete</a>";
            echo "</td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='6'>No stock found.</td></tr>";
    }
    ?>
  </table>
</div>

<?php include "../includes/footer.php"; ?>