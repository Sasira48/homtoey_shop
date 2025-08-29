<?php
include "../includes/config.php";
header('Content-Type: application/json');

$stmt = $conn->prepare("SELECT id,username,email,phone,role FROM users");
$stmt->execute();
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($users);
?>
