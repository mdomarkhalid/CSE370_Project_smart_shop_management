<?php
$conn = new mysqli("localhost", "your_username", "your_password", "smart_shop");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>