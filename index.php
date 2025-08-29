<?php
session_start();
if(isset($_SESSION['admin'])){
    header("Location: dashboard.php");
    exit;
}

include "includes/config.php";

if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE username=:username AND role='admin'");
    $stmt->execute([':username'=>$username]);
    $user = $stmt->fetch();

    if($user && password_verify($password, $user['password'])){
        $_SESSION['admin'] = $user['username'];
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Invalid login";
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login | หอมเตย Admin</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center h-screen">
<div class="bg-white p-8 rounded shadow w-96">
    <h1 class="text-2xl font-bold mb-4 text-center">หอมเตย Admin Login</h1>
    <?php if(isset($error)) echo "<p class='text-red-500'>$error</p>"; ?>
    <form method="post">
        <input type="text" name="username" placeholder="Username" class="w-full p-2 mb-4 border rounded" required>
        <input type="password" name="password" placeholder="Password" class="w-full p-2 mb-4 border rounded" required>
        <button type="submit" name="login" class="w-full bg-blue-500 text-white p-2 rounded">Login</button>
    </form>
</div>
</body>
</html>
