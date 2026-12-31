<?php
session_start();
require_once "../includes/db.php";

// Must be logged in
if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION["user_id"];
$role    = $_SESSION["role"];

// Employee sends a request
if (isset($_POST["send"]) && $role == "employee" && $_POST["quantity"] > 0) {
    $stmt = $conn->prepare("INSERT INTO purchase_request (employee_id, branch_id, request_date)
                            VALUES (?, ?, CURDATE())");
    $stmt->bind_param("ii", $user_id, $_SESSION["branch_id"]);
    $stmt->execute();
    $request_id = $conn->insert_id;

    $stmt = $conn->prepare("INSERT INTO request_item (request_id, product_id, quantity) VALUES (?, ?, ?)");
    $stmt->bind_param("iii", $request_id, $_POST["product_id"], $_POST["quantity"]);
    $stmt->execute();

    header("Location: feature7.php");   // stops resending on refresh
    exit;
}

// Owner approves or rejects
if (isset($_POST["status"]) && $role == "owner"
    && ($_POST["status"] == "approved" || $_POST["status"] == "rejected")) {
    $stmt = $conn->prepare("UPDATE purchase_request SET status = ?, approved_by = ? WHERE request_id = ?");
    $stmt->bind_param("sii", $_POST["status"], $user_id, $_POST["request_id"]);
    $stmt->execute();

    header("Location: feature7.php");
    exit;
}

// Data to show on the page
$products = $conn->query("SELECT product_id, product_name FROM product");

$sql = "SELECT pr.request_id, pr.request_date, pr.status, user.name, product.product_name, ri.quantity
        FROM purchase_request pr
        JOIN user ON pr.employee_id = user.user_id
        JOIN request_item ri ON pr.request_id = ri.request_id
        JOIN product ON ri.product_id = product.product_id";
if ($role == "employee") {
    $sql .= " WHERE pr.employee_id = $user_id";   // only their own
}
$requests = $conn->query($sql . " ORDER BY pr.request_id DESC");

require_once "../includes/header.php";
?>

<div class="box">
    <h2>Purchase Requests</h2>

    <?php if ($role == "employee") { ?>
        <form method="POST">
            <select name="product_id" required>
                <option value="">Select product</option>
                <?php while ($p = $products->fetch_assoc()) { ?>
                    <option value="<?php echo $p["product_id"]; ?>"><?php echo htmlspecialchars($p["product_name"]); ?></option>
                <?php } ?>
            </select>
            <input type="number" name="quantity" min="1" placeholder="Quantity" required>
            <button type="submit" name="send">Send Request</button>
        </form>
        <br>
    <?php } ?>

    <table>
        <tr><th>ID</th><th>Employee</th><th>Product</th><th>Quantity</th><th>Date</th><th>Status</th></tr>

        <?php while ($row = $requests->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $row["request_id"]; ?></td>
            <td><?php echo htmlspecialchars($row["name"]); ?></td>
            <td><?php echo htmlspecialchars($row["product_name"]); ?></td>
            <td><?php echo $row["quantity"]; ?></td>
            <td><?php echo $row["request_date"]; ?></td>
            <td>
                <?php echo $row["status"]; ?>

                <?php if ($role == "owner" && $row["status"] == "pending") { ?>
                    <form method="POST">
                        <input type="hidden" name="request_id" value="<?php echo $row["request_id"]; ?>">
                        <button type="submit" name="status" value="approved">Approve</button>
                        <button type="submit" name="status" value="rejected">Reject</button>
                    </form>
                <?php } ?>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>

<?php require_once "../includes/footer.php"; ?>