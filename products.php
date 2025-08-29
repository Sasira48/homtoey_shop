<?php
include "includes/config.php";
include "includes/functions.php";
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Products | หอมเตย Admin</title>
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="bg-gray-100 flex">
<div class="w-64 bg-white shadow h-screen">
  <div class="p-6 text-xl font-bold">หอมเตย Admin</div>
  <ul>
    <li class="p-4 hover:bg-gray-200"><a href="dashboard.php">Dashboard</a></li>
    <li class="p-4 hover:bg-gray-200 bg-gray-200"><a href="products.php">Products</a></li>
    <li class="p-4 hover:bg-gray-200"><a href="users.php">Users</a></li>
  </ul>
</div>

<div class="flex-1 p-6">
  <h1 class="text-2xl font-bold mb-4">Products</h1>
  <button id="addProductBtn" class="bg-green-500 text-white px-4 py-2 rounded mb-4">Add Product</button>
  <table class="min-w-full bg-white" id="productTable">
    <thead>
      <tr>
        <th class="py-2 px-4 border-b">ID</th>
        <th class="py-2 px-4 border-b">Name</th>
        <th class="py-2 px-4 border-b">Price</th>
        <th class="py-2 px-4 border-b">Stock</th>
        <th class="py-2 px-4 border-b">Category</th>
      </tr>
    </thead>
    <tbody></tbody>
  </table>
</div>

<!-- Add Product Modal -->
<div id="productModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden">
  <div class="bg-white p-6 rounded w-96">
    <h2 class="text-xl font-bold mb-4">Add Product</h2>
    <input type="text" id="p_name" placeholder="Name" class="w-full p-2 mb-2 border rounded">
    <input type="number" id="p_price" placeholder="Price" class="w-full p-2 mb-2 border rounded">
    <input type="number" id="p_stock" placeholder="Stock" class="w-full p-2 mb-2 border rounded">
    <input type="text" id="p_category" placeholder="Category" class="w-full p-2 mb-4 border rounded">
    <div class="flex justify-end">
      <button onclick="saveProduct()" class="bg-green-500 text-white px-4 py-2 rounded mr-2">Save</button>
      <button onclick="closeProductModal()" class="bg-gray-300 px-4 py-2 rounded">Cancel</button>
    </div>
  </div>
</div>

<script src="assets/js/main.js"></script>
<script>
fetchProducts();

// Modal
document.getElementById('addProductBtn').addEventListener('click', ()=> {
  document.getElementById('productModal').classList.remove('hidden');
});
function closeProductModal(){
  document.getElementById('productModal').classList.add('hidden');
}

// Save Product
function saveProduct(){
  const data = {
    name: document.getElementById('p_name').value,
    price: document.getElementById('p_price').value,
    stock: document.getElementById('p_stock').value,
    category: document.getElementById('p_category').value
  };
  fetch('api/create_product.php', {
    method:'POST',
    headers:{'Content-Type':'application/json'},
    body: JSON.stringify(data)
  }).then(res=>res.json()).then(res=>{
    alert(res.message);
    if(res.status=='success'){
      fetchProducts();
      closeProductModal();
    }
  });
}
</script>
</body>
</html>
