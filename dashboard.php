<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard | หอมเตย</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex">
<div class="w-64 bg-white shadow h-screen">
    <div class="p-6 text-xl font-bold">หอมเตย Admin</div>
    <ul>
      <li class="p-4 hover:bg-gray-200 bg-gray-200"><a href="dashboard.php">Dashboard</a></li>
      <li class="p-4 hover:bg-gray-200"><a href="products.php">Products</a></li>
      <li class="p-4 hover:bg-gray-200"><a href="users.php">Users</a></li>
      <li class="p-4 hover:bg-gray-200"><a href="logout.php">Logout</a></li>
    </ul>
</div>

<div class="flex-1 p-6">
<h1 class="text-3xl font-bold mb-6">Dashboard</h1>
<div class="grid grid-cols-3 gap-4">
  <div class="bg-white shadow p-4 rounded">
    <h2 class="font-bold text-xl">Products</h2>
    <p id="totalProducts" class="text-2xl mt-2">0</p>
  </div>
  <div class="bg-white shadow p-4 rounded">
    <h2 class="font-bold text-xl">Users</h2>
    <p id="totalUsers" class="text-2xl mt-2">0</p>
  </div>
  <div class="bg-white shadow p-4 rounded">
    <h2 class="font-bold text-xl">Orders</h2>
    <p id="totalOrders" class="text-2xl mt-2">0</p>
  </div>
</div>
</div>

<script>
fetch('api/product_api.php').then(res=>res.json()).then(data=>document.getElementById('totalProducts').innerText=data.length);
fetch('api/user_api.php').then(res=>res.json()).then(data=>document.getElementById('totalUsers').innerText=data.length);
fetch('api/orders_api.php').then(res=>res.json()).then(data=>document.getElementById('totalOrders').innerText=data.length).catch(()=>document.getElementById('totalOrders').innerText=0);
</script>
</body>
</html>
