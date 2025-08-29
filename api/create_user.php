<?php
include "../includes/config.php";
header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);

if(isset($data['username'], $data['email'], $data['password'], $data['phone'], $data['role'])){
    $username = $data['username'];
    $email = $data['email'];
    $password = password_hash($data['password'], PASSWORD_DEFAULT);
    $phone = $data['phone'];
    $role = $data['role'];

    $stmt = $conn->prepare("INSERT INTO users(username,email,password,phone,role) VALUES(:username,:email,:password,:phone,:role)");
    if($stmt->execute([':username'=>$username, ':email'=>$email, ':password'=>$password, ':phone'=>$phone, ':role'=>$role])){
        echo json_encode(['status'=>'success','message'=>'User created']);
    } else {
        echo json_encode(['status'=>'error','message'=>'Failed to create user']);
    }
}else{
    echo json_encode(['status'=>'error','message'=>'Invalid data']);
}
?>
