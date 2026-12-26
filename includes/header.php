<link rel="stylesheet" href="/CSE370_Project_smart_shop_management/css/style.css"><link rel="stylesheet" href="/CSE370_Project_smart_shop_management/css/style.css">
<nav>
  <?php if (!isset($_SESSION["user_id"])) { ?>
    <a href="/CSE370_Project_smart_shop_management/pages/login.php">Login</a>
  <?php } else { ?>
    <a href="/CSE370_Project_smart_shop_management/index.php">Home</a>

    <?php if ($_SESSION["role"] == "owner") { ?>
      <a href="/CSE370_Project_smart_shop_management/pages/feature1.php">Business</a>
      <a href="/CSE370_Project_smart_shop_management/pages/feature2.php">Branches</a>
      <a href="/CSE370_Project_smart_shop_management/pages/feature3.php">Products</a>
    <?php } ?>

    <a href="/CSE370_Project_smart_shop_management/pages/feature4.php">Search</a>
    <a href="/CSE370_Project_smart_shop_management/pages/feature5.php">Inventory</a>
    <a href="/CSE370_Project_smart_shop_management/pages/feature6.php">Suppliers</a>
    <a href="/CSE370_Project_smart_shop_management/pages/feature7.php">Requests</a>
    <a href="/CSE370_Project_smart_shop_management/pages/feature8.php">Sales</a>
    <a href="/CSE370_Project_smart_shop_management/pages/feature9.php">Attendance</a>
    <a href="/CSE370_Project_smart_shop_management/pages/logout.php">Logout</a>
  <?php } ?>
</nav>