<?php
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: pages/login.php");
    exit;
}
require_once "includes/header.php";
?>

<div class="box">
  <h1>Welcome, <?php echo $_SESSION["name"]; ?></h1>
  <p>You are logged in as <?php echo $_SESSION["role"]; ?>.</p>
  <p>Use the menu above to open a feature.</p>
</div>

<?php require_once "includes/footer.php"; ?>