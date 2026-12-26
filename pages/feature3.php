<<<<<<< HEAD
<?php
//Product Management  Member 2
require_once '../includes/db.php';
require_once "../includes/header.php";
=======
// Product Managment Prionty
<?php
include '../includes/db_example.php';
>>>>>>> 76e06f5b1e75fa3ab1048d328c4b28dbdda3f8d2

$message = "";

// Add Product
if (isset($_POST['add_product'])) {

    $name = trim($_POST['product_name']);
    $category = trim($_POST['category']);
    $price = $_POST['price'];
    $supplier = $_POST['supplier_id'];

    // Check input
    if ($name == "" || $category == "" ||
        !is_numeric($price) || $price < 0) {

        $message = "Please enter valid information.";

    } else {

        // Save product in database
        $sql = "INSERT INTO product
                (product_name, category, price, supplier_id)
                VALUES (?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);

        // Empty supplier will be saved as NULL
        $supplier = ($supplier == "") ? null : (int)$supplier;

        $stmt->bind_param("ssdi", $name, $category, $price, $supplier);

        if ($stmt->execute()) {
            header("Location: feature3.php?success=1");
            exit;
        } else {
            $message = "Product could not be added.";
        }
    }
}

// Show success message
if (isset($_GET['success'])) {
    $message = "Product added successfully!";
}

// Get suppliers
$suppliers = $conn->query("SELECT * FROM supplier");

// Get products
$products = $conn->query("
    SELECT product.*, supplier.supplier_name
    FROM product
    LEFT JOIN supplier
    ON product.supplier_id = supplier.supplier_id
    ORDER BY product.product_id
");
?>

<?php include '../includes/header.php'; ?>

<div class="product-container">

    <h2>Product Management</h2>

    <h3>Add New Product</h3>

    <p><?php echo htmlspecialchars($message); ?></p>

    <form method="POST" class="product-form">

        <div class="product-field">
            <label>Product Name:</label>
            <input type="text" name="product_name" required>
        </div>

        <div class="product-field">
            <label>Category:</label>
            <input type="text" name="category" required>
        </div>

        <div class="product-field">
            <label>Price:</label>
            <input type="number" name="price" step="0.01" min="0" required>
        </div>

        <div class="product-field">
            <label>Supplier:</label>
            <select name="supplier_id">
                <option value="">Select Supplier</option>

                <?php while ($s = $suppliers->fetch_assoc()) { ?>
                    <option value="<?php echo $s['supplier_id']; ?>">
                        <?php echo htmlspecialchars($s['supplier_name']); ?>
                    </option>
                <?php } ?>

            </select>
        </div>

        <button type="submit" name="add_product">Add Product</button>

    </form>

    <h3>Product List</h3>

    <table>
        <tr>
            <th>ID</th>
            <th>Product Name</th>
            <th>Category</th>
            <th>Price</th>
            <th>Supplier</th>
        </tr>

        <?php while ($row = $products->fetch_assoc()) { ?>

            <tr>
                <td><?php echo $row['product_id']; ?></td>
                <td><?php echo htmlspecialchars($row['product_name']); ?></td>
                <td><?php echo htmlspecialchars($row['category']); ?></td>
                <td><?php echo $row['price']; ?></td>
                <td>
                    <?php echo htmlspecialchars($row['supplier_name'] ?? 'N/A'); ?>
                </td>
            </tr>

        <?php } ?>

    </table>

</div>

<?php include '../includes/footer.php'; ?>
