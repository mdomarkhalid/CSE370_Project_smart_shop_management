<?php
// Product Search - Member 2
include '../includes/db_example.php';

// Get search input
$search = "";

if (isset($_GET['search'])) {
    $search = trim($_GET['search']);
}

// Prepare search keyword
$keyword = "%" . $search . "%";

// Search products by name, category or supplier
$sql = "SELECT product.product_id, product.product_name,
               product.category, product.price,
               supplier.supplier_name
        FROM product
        LEFT JOIN supplier
        ON product.supplier_id = supplier.supplier_id
        WHERE product.product_name LIKE ?
        OR product.category LIKE ?
        OR supplier.supplier_name LIKE ?
        ORDER BY product.product_id";

$stmt = $conn->prepare($sql);

$stmt->bind_param("sss", $keyword, $keyword, $keyword);

$stmt->execute();

$products = $stmt->get_result();
?>

<?php include '../includes/header.php'; ?>

<div class="product-container">

    <h2>Product Search</h2>

    <!-- Search Form -->
    <form method="GET" class="product-form">

        <div class="product-field">
            <label>Search Product:</label>
            <input
                type="text"
                name="search"
                placeholder="Enter product name, category or supplier"
                value="<?php echo htmlspecialchars($search); ?>"
            >
        </div>

        <button type="submit">Search</button>

        <a href="feature4.php">Show All</a>

    </form>

    <h3>Search Results</h3>

    <table>

        <tr>
            <th>ID</th>
            <th>Product Name</th>
            <th>Category</th>
            <th>Price</th>
            <th>Supplier</th>
        </tr>

        <?php if ($products->num_rows > 0) { ?>

            <?php while ($row = $products->fetch_assoc()) { ?>

                <tr>
                    <td><?php echo $row['product_id']; ?></td>

                    <td>
                        <?php echo htmlspecialchars($row['product_name']); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($row['category']); ?>
                    </td>

                    <td><?php echo $row['price']; ?></td>

                    <td>
                        <?php echo htmlspecialchars($row['supplier_name'] ?? 'N/A'); ?>
                    </td>
                </tr>

            <?php } ?>

        <?php } else { ?>

            <tr>
                <td colspan="5">No products found.</td>
            </tr>

        <?php } ?>

    </table>

</div>

<?php include '../includes/footer.php'; ?>
