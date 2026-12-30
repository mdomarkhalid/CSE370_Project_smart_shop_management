<?php
//Sales Management	Member 3
require_once "../includes/db.php";

$message = isset($_GET["saved"]) ? "Sale recorded and stock updated" : "";

if (isset($_POST["save"])) {
    $employee = $conn->real_escape_string(trim($_POST["employee"]));
    $product_name = $conn->real_escape_string(trim($_POST["product_name"]));
    $qty = (int) $_POST["quantity"];

    // find the typed employee and product
    $e = $conn->query("SELECT user_id, user.branch_id FROM user JOIN branch ON user.branch_id = branch.branch_id
                       WHERE CONCAT(name, ' (', branch_name, ')')='$employee' OR name='$employee' LIMIT 1")->fetch_assoc();
    $p = $conn->query("SELECT product_id, price FROM product WHERE product_name='$product_name' LIMIT 1")->fetch_assoc();

    if (!$e) {
        $message = "Employee not found";
    } elseif (!$p) {
        $message = "Product not found. Add it in Product Management first";
    } else {
        $employee_id = $e["user_id"];
        $branch_id = $e["branch_id"];
        $product_id = $p["product_id"];
        $price = $p["price"];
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
}

// included after the redirect above, because it prints HTML
require_once "../includes/header.php";
?>

<div class="box">
  <h2>Sales Management</h2>
  <p><?php echo $message; ?></p>
  <form method="POST" action="feature8.php">
    Employee:<br>
    <input type="text" name="employee" required><br><br>

    Product:<br>
    <input type="text" name="product_name" required><br><br>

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