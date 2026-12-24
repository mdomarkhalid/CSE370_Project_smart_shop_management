//Product Management  Member 2
<?php
require_once '../includes/db.php';
require_once "../includes/header.php";

// Add product
if (isset($_POST['add_product'])) {

    $name = $_POST['product_name'];
    $category = $_POST['category'];
    $price = $_POST['price'];
    $supplier = $_POST['supplier_id'];

    if ($price < 0) {
        echo "Price cannot be negative!";
    } else {

        $sql = "INSERT INTO product
                (product_name, category, price, supplier_id)
                VALUES (?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssdi", $name, $category, $price, $supplier);

        if ($stmt->execute()) {
            echo "Product added successfully!";
        } else {
            echo "Error adding product!";
        }
    }
}

// Get suppliers
$suppliers = $conn->query("SELECT * FROM supplier");

// Get products
$products = $conn->query("
    SELECT product.*, supplier.supplier_name
    FROM product
    LEFT JOIN supplier
    ON product.supplier_id = supplier.supplier_id
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Product Management</title>
</head>

<body>

<h2>Product Management</h2>

<h3>Add New Product</h3>

<form method="POST">

    Product Name:
    <input type="text" name="product_name" required>
    <br><br>

    Category:
    <input type="text" name="category" required>
    <br><br>

    Price:
    <input type="number" name="price" min="0" step="0.01" required>
    <br><br>

    Supplier:
    <select name="supplier_id" required>
        <option value="">Select Supplier</option>

        <?php while ($row = $suppliers->fetch_assoc()) { ?>
            <option value="<?php echo $row['supplier_id']; ?>">
                <?php echo htmlspecialchars($row['supplier_name']); ?>
            </option>
        <?php } ?>

    </select>
    <br><br>

    <button type="submit" name="add_product">
        Add Product
    </button>

</form>

<hr>

<h3>Product List</h3>

<table border="1" cellpadding="10">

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
            <td><?php echo htmlspecialchars($row['supplier_name'] ?? 'No supplier'); ?></td>
        </tr>

    <?php } ?>

</table>

</body>
</html>
<?php include "../includes/footer.php"; ?>

