<?php
session_start();
require_once "../includes/db.php";

$message = "";

if (isset($_SESSION["user_id"])) {
    header("Location: ../index.php");
    exit;
}

if (isset($_POST["login"])) {
    $email = $_POST["email"];
    $password = $_POST["password"];

    $sql = "SELECT user_id, name, role, branch_id FROM user
            WHERE email='$email' AND password='$password'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        $_SESSION["user_id"] = $user["user_id"];
        $_SESSION["name"] = $user["name"];
        $_SESSION["role"] = $user["role"];
        $_SESSION["branch_id"] = $user["branch_id"];
        header("Location: ../homepage.php");
        exit;
    } else {
        $message = "Wrong email or password";
    }
}

require_once "../includes/header.php";
?>

<div class="box">
  <h2>Login</h2>

  <p><?php echo $message; ?></p>

  <form method="POST" action="">
    Email:<br>
    <input type="email" name="email" required><br><br>

    Password:<br>
    <input type="password" name="password" required><br><br>

    <button type="submit" name="login">Login</button>
  </form>
</div>

<?php require_once "../includes/footer.php"; ?>