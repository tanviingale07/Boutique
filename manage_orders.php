<?php
session_start();
$conn = new mysqli("localhost","root","","fashion_fiesta");
$result=$conn->query("SELECT * FROM orders");
?>

<h2>All Orders</h2>
<table border="1" cellpadding="10">
<tr>
<th>ID</th>
<th>Product</th>
<th>Name</th>
<th>Mobile</th>
<th>Payment</th>
</tr>

<?php while($row=$result->fetch_assoc()){ ?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['product']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['mobile']; ?></td>
<td><?php echo $row['payment_method']; ?></td>
</tr>
<?php } ?>
</table>