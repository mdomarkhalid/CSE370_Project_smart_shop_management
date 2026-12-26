
<?php
// Purchase Request Management Prionty
session_start();
require_once '../includes/db.php';

// Check login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];
$branch_id = $_SESSION['branch_id'];

// Submit Request
if (isset($_POST['submit_request']) && $role == 'employee') {

    $product_id = $_POST['product_id'];
    $quantity = $_POST['quantity'];

    if ($quantity > 0 && $quantity == (int)$quantity) {

        $sql = "INSERT INTO purchase_request
                (employee_id, branch_id, request_date, status)
                VALUES (?, ?, CURDATE(), 'pending')";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ii", $user_id, $branch_id);

        if ($stmt->execute()) {

            $request_id = $conn->insert_id;

            $sql = "INSERT INTO request_item
                    (request_id, product_id, quantity)
                    VALUES (?, ?, ?)";

            $stmt = $conn->prepare($sql);
            $stmt->bind_param("iii", $request_id, $product_id, $quantity);
            $stmt->execute();
        }
    }

    header("Location: feature7.php");
    exit;
}

// Approve or Reject Request
if (isset($_POST['update_status']) && $role == 'owner') {

    $request_id = $_POST['request_id'];
    $status = $_POST['status'];

    if ($status == 'approved' || $status == 'rejected') {

        $sql = "UPDATE purchase_request
                SET status = ?, approved_by = ?
                WHERE request_id = ? AND status = 'pending'";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sii", $status, $user_id, $request_id);
        $stmt->execute();
    }

    header("Location: feature7.php");
    exit;
}

// Get Products
$products = $conn->query("SELECT * FROM product");

// Get Requests
$sql = "SELECT purchase_request.*, user.name,
               product.product_name, request_item.quantity
        FROM purchase_request
        JOIN user ON purchase_request.employee_id = user.user_id
        JOIN request_item ON purchase_request.request_id = request_item.request_id
        JOIN product ON request_item.product_id = product.product_id";

if ($role == 'employee') {
    $sql .= " WHERE purchase_request.employee_id = $user_id";
}

$sql .= " ORDER BY purchase_request.request_id DESC";

$requests = $conn->query($sql);
?>

<?php require_once '../includes/header.php'; ?>

<div class="product-container">

    <h2>Purchase Request Management</h2>

    <?php if ($role == 'employee') { ?>

        <h3>Submit Purchase Request</h3>

        <form method="POST" class="product-form">

            <div class="product-field">
                <label>Product:</label>
                <select name="product_id" required>
                    <option value="">Select Product</option>

                    <?php while ($product = $products->fetch_assoc()) { ?>
                        <option value="<?php echo $product['product_id']; ?>">
                            <?php echo htmlspecialchars($product['product_name']); ?>
                        </option>
                    <?php } ?>

                </select>
            </div>

            <div class="product-field">
                <label>Quantity:</label>
                <input type="number" name="quantity" min="1" required>
            </div>

            <button type="submit" name="submit_request">
                Submit Request
            </button>

        </form>

    <?php } ?>

    <h3>Purchase Requests</h3>

    <table>
        <tr>
            <th>ID</th>
            <th>Employee</th>
            <th>Product</th>
            <th>Quantity</th>
            <th>Date</th>
            <th>Status</th>

            <?php if ($role == 'owner') { ?>
                <th>Action</th>
            <?php } ?>
        </tr>

        <?php if ($requests->num_rows > 0) { ?>

            <?php while ($row = $requests->fetch_assoc()) { ?>
                <tr>
                    <td><?php echo $row['request_id']; ?></td>
                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                    <td><?php echo htmlspecialchars($row['product_name']); ?></td>
                    <td><?php echo $row['quantity']; ?></td>
                    <td><?php echo $row['request_date']; ?></td>
                    <td><?php echo ucfirst($row['status']); ?></td>

                    <?php if ($role == 'owner') { ?>
                        <td>
                            <?php if ($row['status'] == 'pending') { ?>

                                <form method="POST">
                                    <input type="hidden" name="request_id"
                                           value="<?php echo $row['request_id']; ?>">
                                    <input type="hidden" name="status" value="approved">
                                    <button type="submit" name="update_status">
                                        Approve
                                    </button>
                                </form>

                                <form method="POST">
                                    <input type="hidden" name="request_id"
                                           value="<?php echo $row['request_id']; ?>">
                                    <input type="hidden" name="status" value="rejected">
                                    <button type="submit" name="update_status">
                                        Reject
                                    </button>
                                </form>

                            <?php } else { ?>
                                Completed
                            <?php } ?>
                        </td>
                    <?php } ?>
                </tr>
            <?php } ?>

        <?php } else { ?>
            <tr>
                <td colspan="<?php echo ($role == 'owner') ? 7 : 6; ?>">
                    No purchase requests found.
                </td>
            </tr>
        <?php } ?>

    </table>

</div>

<?php require_once '../includes/footer.php'; ?>

