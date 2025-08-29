<?php
include "../includes/config.php";
header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);

if(isset($data['name'], $data['price'], $data['stock'], $data['category'])){
    $name = $data['name'];
    $price = $data['price'];
    $stock = $data['stock'];
    $category = $data['category'];

    $stmt = $conn->prepare("INSERT INTO products(name,price,stock,category) VALUES(:name,:price,:stock,:category)");
    if($stmt->execute([':name'=>$name, ':price'=>$price, ':stock'=>$stock, ':category'=>$category])){
        echo json_encode(['status'=>'success','message'=>'Product created']);
    } else {
        echo json_encode(['status'=>'error','message'=>'Failed to create product']);
    }
}else{
    echo json_encode(['status'=>'error','message'=>'Invalid data']);
}
?>
