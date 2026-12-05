<?php
$conn = new mysqli("localhost","root","","Fashion_fiesta");

if($conn->connect_error){
    die("Connection Failed");
}

$user_id = 1; // temporary login id

$product_id = $_POST['product_id'];
$quantity = 1;

/* Check if product exists */
$checkProduct = $conn->query("SELECT id FROM products WHERE id = $product_id");

if($checkProduct->num_rows == 0){
    die("Product Not Found");
}

/* Check if already in cart */
$checkCart = $conn->query("SELECT * FROM cart 
                           WHERE user_id = $user_id 
                           AND product_id = $product_id");

if($checkCart->num_rows > 0){
    $conn->query("UPDATE cart 
                  SET quantity = quantity + 1 
                  WHERE user_id = $user_id 
                  AND product_id = $product_id");
}else{
    $conn->query("INSERT INTO cart (user_id, product_id, quantity)
                  VALUES ($user_id, $product_id, $quantity)");
}

echo "Added";
?>