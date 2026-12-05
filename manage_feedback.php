<?php
session_start();
$conn = new mysqli("localhost","root","","fashion_fiesta");
$result=$conn->query("SELECT * FROM feedback");
?>

<h2>Customer Feedback</h2>
<table border="1" cellpadding="10">
<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Message</th>
</tr>

<?php while($row=$result->fetch_assoc()){ ?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['email']; ?></td>
<td><?php echo $row['message']; ?></td>
</tr>
<?php } ?>
</table>