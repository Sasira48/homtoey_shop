<?php
include "includes/config.php";
include "includes/functions.php";
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Users | หอมเตย Admin</title>
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="bg-gray-100 flex">
<div class="w-64 bg-white shadow h-screen">
  <div class="p-6 text-xl font-bold">หอมเตย Admin</div>
  <ul>
    <li class="p-4 hover:bg-gray-200"><a href="dashboard.php">Dashboard</a></li>
    <li class="p-4 hover:bg-gray-200"><a href="products.php">Products</a></li>
    <li class="p-4 hover:bg-gray-200 bg-gray-200"><a href="users.php">Users</a></li>
  </ul>
</div>

<div class="flex-1 p-6">
  <h1 class="text-2xl font-bold mb-4">Users</h1>
  <button id="addUserBtn" class="bg-green-500 text-white px-4 py-2 rounded mb-4">Add User</button>
  <table class="min-w-full bg-white" id="userTable">
    <thead>
      <tr>
        <th class="py-2 px-4 border-b">ID</th>
        <th class="py-2 px-4 border-b">Username</th>
        <th class="py-2 px-4 border-b">Email</th>
        <th class="py-2 px-4 border-b">Phone</th>
        <th class="py-2 px-4 border-b">Role</th>
      </tr>
    </thead>
    <tbody></tbody>
  </table>
</div>

<!-- Add User Modal -->
<div id="userModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden">
  <div class="bg-white p-6 rounded w-96">
    <h2 class="text-xl font-bold mb-4">Add User</h2>
    <input type="text" id="u_username" placeholder="Username" class="w-full p-2 mb-2 border rounded">
    <input type="email" id="u_email" placeholder="Email" class="w-full p-2 mb-2 border rounded">
    <input type="password" id="u_password" placeholder="Password" class="w-full p-2 mb-2 border rounded">
    <input type="text" id="u_phone" placeholder="Phone" class="w-full p-2 mb-2 border rounded">
    <select id="u_role" class="w-full p-2 mb-4 border rounded">
      <option value="user">User</option>
      <option value="admin">Admin</option>
    </select>
    <div class="flex justify-end">
      <button onclick="saveUser()" class="bg-green-500 text-white px-4 py-2 rounded mr-2">Save</button>
      <button onclick="closeUserModal()" class="bg-gray-300 px-4 py-2 rounded">Cancel</button>
    </div>
  </div>
</div>

<script src="assets/js/main.js"></script>
<script>
fetchUsers();

// Modal
document.getElementById('addUserBtn').addEventListener('click', ()=> {
  document.getElementById('userModal').classList.remove('hidden');
});
function closeUserModal(){
  document.getElementById('userModal').classList.add('hidden');
}

// Save User
function saveUser(){
  const data = {
    username: document.getElementById('u_username').value,
    email: document.getElementById('u_email').value,
    password: document.getElementById('u_password').value,
    phone: document.getElementById('u_phone').value,
    role: document.getElementById('u_role').value
  };
  fetch('api/create_user.php', {
    method:'POST',
    headers:{'Content-Type':'application/json'},
    body: JSON.stringify(data)
  }).then(res=>res.json()).then(res=>{
    alert(res.message);
    if(res.status=='success'){
      fetchUsers();
      closeUserModal();
    }
  });
}
</script>
</body>
</html>
