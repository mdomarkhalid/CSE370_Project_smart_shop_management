//Sales Management	Member 3

<?php
require_once "../includes/db.php";
require_once "../includes/header.php";

$message = isset($_GET["saved"]) ? "Sale recorded and stock updated" : "";

if (isset($_POST["save"])) {
    $employee_id = (int) $_POST["employee_id"];
    $product_id = (int) $_POST["product_id"];
    $qty = (int) $_POST["quantity"];

    $branch_id = (int) $conn->query("SELECT branch_id FROM user WHERE user_id=$employee_id")->fetch_assoc()["branch_id"];
    $price = $conn->query("SELECT price FROM product WHERE product_id=$product_id")->fetch_assoc()["price"];
    $total = $price * $qty;

    $conn->begin_transaction();

    $conn->query("UPDATE inventory SET stock_quantity = stock_quantity - $qty
                  WHERE branch_id=$branch_id AND product_id=$product_id AND stock_quantity >= $qty LIMIT 1");

    if ($qty > 0 && $conn->affected_rows == 1) {
        $conn->query("INSERT INTO sales (branch_id, employee_id, sale_date, total_amount)
                      VALUES ($branch_id, $employee_id, CURDATE(), $total)");
        $sale_id = $conn->insert_id;
        $conn->query("INSERT INTO sale_item (sale_id, product_id, quantity, unit_price)
                      VALUES ($sale_id, $product_id, $qty, $price)");
        $conn->commit();
        header("Location: feature8.php?saved=1"); 
        exit;
    }
    $conn->rollback();
    $message = "Sale not recorded: not enough stock or invalid quantity";
}
?>

<div class="box">
  <h2>Sales Management</h2>
  <p><?php echo $message; ?></p>
  <form method="POST" action="feature8.php">
    Employee:<br>
    <select name="employee_id" required>
      <option value="">-- Select employee --</option>
      <?php
      $result = $conn->query("SELECT user_id, name, branch_name FROM user JOIN branch ON user.branch_id = branch.branch_id");
      while ($row = $result->fetch_assoc()) {
          echo "<option value='{$row['user_id']}'>{$row['name']} ({$row['branch_name']})</option>";
      }
      ?>
    </select><br><br>

    Product:<br>
    <select name="product_id" required>
      <option value="">-- Select product --</option>
      <?php
      $result = $conn->query("SELECT product_id, product_name, price FROM product");
      while ($row = $result->fetch_assoc()) {
          echo "<option value='{$row['product_id']}'>{$row['product_name']} - {$row['price']}</option>";
      }
      ?>
    </select><br><br>

    Quantity:<br>
    <input type="number" name="quantity" min="1" required><br><br>

    <button type="submit" name="save">Record Sale</button>
  </form>

  <h3>All Sales</h3>
  <table>
    <tr><th>Sale ID</th><th>Date</th><th>Branch</th><th>Employee</th><th>Product</th><th>Qty</th><th>Total</th></tr>
    <?php
    $result = $conn->query("SELECT sales.sale_id, sale_date, branch_name, name, product_name, quantity, total_amount
                            FROM sales
                            JOIN branch ON sales.branch_id = branch.branch_id
                            JOIN user ON sales.employee_id = user.user_id
                            JOIN sale_item ON sales.sale_id = sale_item.sale_id
                            JOIN product ON sale_item.product_id = product.product_id
                            ORDER BY sales.sale_id DESC");
    while ($row = $result->fetch_assoc()) {
        echo "<tr><td>" . implode("</td><td>", $row) . "</td></tr>";
    }
    ?>
  </table>
</div>

<?php include "../includes/footer.php"; ?>