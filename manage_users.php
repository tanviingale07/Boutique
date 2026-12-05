<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
}

$conn = new mysqli("localhost","root","","fashion_fiesta");

$result = $conn->query("SELECT * FROM users");
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Users</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<style>
body{font-family:Poppins;background:#fff5f9;margin:0;padding:30px}
h2{color:#e91e63}
table{
width:100%;
background:white;
border-collapse:collapse;
box-shadow:0 5px 15px rgba(0,0,0,0.1);
}
th,td{
padding:12px;
border:1px solid #ddd;
text-align:center;
}
th{background:#e91e63;color:white}
a{
text-decoration:none;
padding:6px 10px;
border-radius:6px;
color:white;
}
.delete{background:#f44336}
.edit{background:#4CAF50}
</style>
</head>
<body>

<h2>Manage Users</h2>
<a href="dashboard.php">⬅ Back to Dashboard</a>
<br><br>

<table>
<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Password</th>
<th>Date</th>
<th>Edit</th>
<th>Delete</th>
</tr>

<?php while($row=$result->fetch_assoc()){ ?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['email']; ?></td>
<td><?php echo $row['password']; ?></td>
<td><?php echo $row['created_at']; ?></td>
<td>
<a class="edit" href="edit_user.php?id=<?php echo $row['id']; ?>">Edit</a>
</td>
<td>
<a class="delete" href="delete_user.php?id=<?php echo $row['id']; ?>">Delete</a>
</td>
</tr>
<?php } ?>

</table>

</body>
</html>