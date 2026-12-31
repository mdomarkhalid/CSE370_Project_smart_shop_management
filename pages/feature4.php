<?php
session_start();                      // lets the header know who is logged in
require_once "../includes/db.php";    // connects to the database ($conn)

// Start with an empty search word
$search = "";

// If the user searched, take what they typed
if (isset($_GET["search"])) {
    $search = $_GET["search"];
}

// % means "any text", so "ice" matches "Rice 5kg"
$like = "%" . $search . "%";


$stmt = $conn->prepare("SELECT product_name, category, price
                        FROM product
                        WHERE product_name LIKE ?");
$stmt->bind_param("s", $like);
$stmt->execute();
$result = $stmt->get_result();   // all matching rows

require_once "../includes/header.php";   // top of the page and design
?>

<div class="box">
    <h2>Search Product</h2>

    <form method="GET">
        <input type="text" name="search" placeholder="Product name"
               value="<?php echo htmlspecialchars($search); ?>">
        <button type="submit">Search</button>
    </form>
    <br>

    <table>
    <tr>
        <th>Name</th><th>Category</th><th>Price</th>
    </tr>

    <?php while ($row = $result->fetch_assoc()) { ?>
    <tr>
        <td><?php echo htmlspecialchars($row["product_name"]); ?></td>
        <td><?php echo htmlspecialchars($row["category"] ?? ""); ?></td>
        <td><?php echo $row["price"]; ?></td>
    </tr>
    <?php } ?>
</table>

    <?php if ($result->num_rows == 0) { echo "<p>No product found.</p>"; } ?>
</div>

<?php require_once "../includes/footer.php"; ?>