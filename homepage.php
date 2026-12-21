<?php include "includes/header.php"; ?>

<div class="box">
  <h1>Welcome to Smart Shop</h1>
  <p id = "demo" >Manage your shop branches, products, sales and staff.</p>
  <button onclick = "document.getElementById('demo').textContent = 'Done';">Print this page</button>
</div>
<script>
  alert("Welcome")
  console.log("It is working")
  myPara = document.getElementById("demo");
  myPara.innerHTML = "Hello World!";
</script>
<?php include "includes/footer.php"; ?>