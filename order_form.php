<!DOCTYPE html>
<html>
<head>
<title>Place Order</title>
</head>

<body>

<h2>Place Order</h2>

<form action="save_order.php" method="POST">

Name <br>
<input type="text" name="name" required><br><br>

Product Name <br>
<input type="text" name="product"><br><br>

Price <br>
<input type="number" name="price"><br><br>

Quantity <br>
<input type="number" name="quantity"><br><br>

Total <br>
<input type="number" name="total"><br><br>

Email <br>
<input type="email" name="email"><br><br>

Mobile <br>
<input type="text" name="mobile"><br><br>

Address <br>
<textarea name="address"></textarea><br><br>

Pincode <br>
<input type="text" name="pincode"><br><br>

Payment Method <br>
<select name="payment_method">
<option>Cash On Delivery</option>
<option>UPI</option>
</select><br><br>

UPI ID <br>
<input type="text" name="upi_id"><br><br>

<button type="submit">Place Order</button>

</form>

</body>
</html>