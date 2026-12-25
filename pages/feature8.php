//Sales Management	Member 3


<?php
// Sales Management
require_once "../includes/db.php";

$message = "";
$rows = 5; // how many products can go into one sale

$branch_id = 0;
$employee_id = 0;
$sale_date = date("Y-m-d");
$product_ids = [];
$quantities = [];

// Record a new sale
if (isset($_POST["save"])) {
    // (int) makes sure only whole numbers go into the SQL
    $branch_id = (int) $_POST["branch_id"];
    $employee_id = (int) $_POST["employee_id"];
    $sale_date = $conn->real_escape_string($_POST["sale_date"]);
    $product_ids = $_POST["product_id"];
    $quantities = $_POST["quantity"];

    // collect the filled rows (same product twice is added together)
    $items = [];
    $bad_row = false;
    for ($i = 0; $i < $rows; $i++) {
        $pid = (int) $product_ids[$i];
        $qty = (int) $quantities[$i];

        if ($pid == 0 && $quantities[$i] == "") {
            continue; // empty row
        }
        if ($pid == 0 || $qty <= 0) {
            $bad_row = true;
        } elseif (isset($items[$pid])) {
            $items[$pid] += $qty;
        } else {
            $items[$pid] = $qty;
        }
    }

    $check = $conn->query("SELECT user_id FROM user WHERE user_id=$employee_id AND branch_id=$branch_id");

    if ($bad_row) {
        $message = "Each filled row needs a product and a quantity above 0";
    } elseif (count($items) == 0) {
        $message = "Add at least one product";
    } elseif ($check->num_rows == 0) {
        $message = "This employee does not work in the selected branch";
    } else {
        // transaction: either everything is saved, or nothing is
        $conn->begin_transaction();
        try {
            $sql = "INSERT INTO sales (branch_id, employee_id, sale_date, total_amount)
                    VALUES ($branch_id, $employee_id, '$sale_date', 0)";
            if (!$conn->query($sql)) {
                throw new Exception($conn->error);
            }
            $sale_id = $conn->insert_id;
            $total = 0;

            foreach ($items as $pid => $qty) {
                $product = $conn->query("SELECT product_name, price FROM product WHERE product_id=$pid")->fetch_assoc();
                if (!$product) {
                    throw new Exception("Product not found");
                }

                // deduct stock only if there is enough
                $sql = "UPDATE inventory SET stock_quantity = stock_quantity - $qty
                        WHERE branch_id=$branch_id AND product_id=$pid AND stock_quantity >= $qty
                        LIMIT 1";
                if (!$conn->query($sql) || $conn->affected_rows == 0) {
                    throw new Exception("Not enough stock for " . $product["product_name"]);
                }

                $price = $product["price"];
                $sql = "INSERT INTO sale_item (sale_id, product_id, quantity, unit_price)
                        VALUES ($sale_id, $pid, $qty, $price)";
                if (!$conn->query($sql)) {
                    throw new Exception($conn->error);
                }
                $total += $price * $qty;
            }

            if (!$conn->query("UPDATE sales SET total_amount=$total WHERE sale_id=$sale_id")) {
                throw new Exception($conn->error);
            }
            $conn->commit();

            // reload the page so that refreshing does not record the sale twice
            header("Location: feature8.php?saved=" . $sale_id);
            exit;
        } catch (Exception $e) {
            $conn->rollback();
            $message = "Sale not recorded: " . $e->getMessage();
        }
    }
}

if (isset($_GET["saved"])) {
    $message = "Sale #" . (int) $_GET["saved"] . " recorded and stock updated";
}
?>

<div class="box">
  <h2>Sales Management</h2>

  <p><?php echo htmlspecialchars($message); ?></p>

  <h3>Record Sale</h3>

  <form method="POST" action="feature8.php">
    Branch:<br>
    <select name="branch_id" required>
      <option value="">-- Select branch --</option>
      <?php
      $branches = $conn->query("SELECT branch_id, branch_name FROM branch");
      while ($b = $branches->fetch_assoc()) {
          $selected = ($b["branch_id"] == $branch_id) ? "selected" : "";
          echo "<option value='" . $b["branch_id"] . "' $selected>" . $b["branch_name"] . "</option>";
      }
      ?>
    </select><br><br>

    Employee:<br>
    <select name="employee_id" required>
      <option value="">-- Select employee --</option>
      <?php
      $employees = $conn->query("SELECT user.user_id, user.name, branch.branch_name
                                 FROM user
                                 JOIN branch ON user.branch_id = branch.branch_id");
      while ($e = $employees->fetch_assoc()) {
          $selected = ($e["user_id"] == $employee_id) ? "selected" : "";
          echo "<option value='" . $e["user_id"] . "' $selected>" . $e["name"] . " (" . $e["branch_name"] . ")</option>";
      }
      ?>
    </select><br><br>

    Sale Date:<br>
    <input type="date" name="sale_date" value="<?php echo htmlspecialchars($sale_date); ?>" required><br><br>

    <table>
      <tr>
        <th>Product</th>
        <th>Quantity</th>
      </tr>
      <?php
      $products = $conn->query("SELECT product_id, product_name, price FROM product")->fetch_all(MYSQLI_ASSOC);
      for ($i = 0; $i < $rows; $i++) {
          $chosen = isset($product_ids[$i]) ? (int) $product_ids[$i] : 0;
          $qty = isset($quantities[$i]) ? htmlspecialchars($quantities[$i]) : "";

          echo "<tr><td><select name='product_id[]'>";
          echo "<option value=''>-- Select product --</option>";
          foreach ($products as $p) {
              $selected = ($p["product_id"] == $chosen) ? "selected" : "";
              echo "<option value='" . $p["product_id"] . "' $selected>" . $p["product_name"] . " - " . $p["price"] . "</option>";
          }
          echo "</select></td>";
          echo "<td><input type='number' name='quantity[]' min='1' value='$qty'></td></tr>";
      }
      ?>
    </table><br>

    <button type="submit" name="save">Record Sale</button>
    <a href="feature8.php">Clear</a>
  </form>

  <h3>All Sales</h3>

  <table>
    <tr>
      <th>Sale ID</th>
      <th>Date</th>
      <th>Branch</th>
      <th>Employee</th>
      <th>Items</th>
      <th>Total</th>
    </tr>
    <?php
    $sql = "SELECT sales.sale_id, sales.sale_date, sales.total_amount, branch.branch_name, user.name,
                   GROUP_CONCAT(CONCAT(product.product_name, ' x ', sale_item.quantity) SEPARATOR ', ') AS items
            FROM sales
            JOIN branch ON sales.branch_id = branch.branch_id
            JOIN user ON sales.employee_id = user.user_id
            JOIN sale_item ON sales.sale_id = sale_item.sale_id
            JOIN product ON sale_item.product_id = product.product_id
            GROUP BY sales.sale_id, sales.sale_date, sales.total_amount, branch.branch_name, user.name
            ORDER BY sales.sale_id DESC";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row["sale_id"] . "</td>";
            echo "<td>" . $row["sale_date"] . "</td>";
            echo "<td>" . $row["branch_name"] . "</td>";
            echo "<td>" . $row["name"] . "</td>";
            echo "<td>" . $row["items"] . "</td>";
            echo "<td>" . $row["total_amount"] . "</td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='6'>No sales found.</td></tr>";
    }
    ?>
  </table>
</div>

<?php include "../includes/footer.php"; ?>
