<?php
session_start();                      // lets us read who is logged in
require_once "../includes/db.php";    // connects to the database ($conn) rwquire once includes anther php file

// If nobody is logged in, go to the login page
if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php"); // header redirects to another page 
    exit; // stps the execution of current php script 
}

$message = "";

// Runs only after the "Add Product" button is clicked
if (isset($_POST["add"])) {

    // Get the values typed in the form
    $name     = $_POST["product_name"];
    $category = $_POST["category"];
    $price    = $_POST["price"];

    // ? marks are empty places for the values
    $stmt = $conn->prepare("INSERT INTO product (product_name, category, price) VALUES (?, ?, ?)");

    // "ssd" = string, string, decimal number
    $stmt->bind_param("ssd", $name, $category, $price);

    if ($stmt->execute()) {
        $message = "Product added!";
    } else {
        $message = "Could not add product.";
    }
}

require_once "../includes/header.php";   // top of the page and design
?>

<div class="box"> 
    <h2>Add Product</h2>
    <p><?php echo $message; ?></p>

    <form method="POST">
        Name:<br>
        <input type="text" name="product_name" required><br><br>

        Category:<br>
        <input type="text" name="category" required><br><br>

        Price:<br>
        <input type="number" name="price" step="0.01" min="0" required><br><br>

        <button type="submit" name="add">Add Product</button>
    </form>

    <p><a href="feature4.php">Search products</a></p>  
</div>

<?php require_once "../includes/footer.php"; ?>