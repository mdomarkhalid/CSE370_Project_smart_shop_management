<?php
include "../includes/db.php";
$result = $conn->query("SELECT product_name, price FROM product");
while ($row = $result->fetch_assoc()) {
    echo $row['product_name'] . " - " . $row['price'] . "<br>";
}
?>