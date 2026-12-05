<?php

include("db.php");

if(!isset($_POST['name']) || empty($_POST['name'])){
    header("Location: checkout.php");
    exit();
}

/* ── COLLECT FORM DATA ────────────────────────────────── */
$name     = mysqli_real_escape_string($conn, $_POST['name']);
$product  = mysqli_real_escape_string($conn, $_POST['product']);
$price    = mysqli_real_escape_string($conn, $_POST['price']);
$quantity = mysqli_real_escape_string($conn, $_POST['quantity']);
$total    = mysqli_real_escape_string($conn, $_POST['total']);
$email    = mysqli_real_escape_string($conn, $_POST['email']);
$mobile   = mysqli_real_escape_string($conn, $_POST['mobile']);
$address  = mysqli_real_escape_string($conn, $_POST['address']);
$city     = mysqli_real_escape_string($conn, isset($_POST['city']) ? $_POST['city'] : '');
$pincode  = mysqli_real_escape_string($conn, $_POST['pincode']);
$payment  = mysqli_real_escape_string($conn, $_POST['payment_method']);
$upi_id   = mysqli_real_escape_string($conn, isset($_POST['upi_id']) ? $_POST['upi_id'] : '');

/* Combine address + city into address field */
$full_address = $address . ($city ? ", " . $city : "");

/* ── INSERT INTO orders TABLE ──────────────────────────
   Columns match your existing orders table exactly:
   name, product_name, price, quantity, total,
   email, mobile, address, pincode,
   payment_method, upi_id, status
──────────────────────────────────────────────────────── */
$sql = "INSERT INTO orders
        (name, product_name, price, quantity, total,
         email, mobile, address, pincode,
         payment_method, upi_id, status)
        VALUES
        ('$name','$product','$price','$quantity','$total',
         '$email','$mobile','$full_address','$pincode',
         '$payment','$upi_id','Pending')";

$result = mysqli_query($conn, $sql);

if($result){

    /* Store order info for thank-you page */
    session_start();
    $_SESSION['order_placed'] = [
        'name'    => $name,
        'product' => $product,
        'total'   => $total,
        'payment' => $payment,
        'mobile'  => $mobile,
        'address' => $full_address,
        'order_id'=> mysqli_insert_id($conn),
    ];

    header("Location: thankyou.php");
    exit();

}else{

    echo "<h3 style='color:red;text-align:center;padding:40px;'>
          ❌ Error placing order: " . mysqli_error($conn) . "
          <br><br><a href='checkout.php'>← Try Again</a></h3>";

}
?>
