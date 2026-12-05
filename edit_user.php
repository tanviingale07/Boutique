<?php
session_start();
$conn = new mysqli("localhost","root","","fashion_fiesta");

$id = $_GET['id'];

if(isset($_POST['update'])){
$name = $_POST['name'];
$email = $_POST['email'];
$password = $_POST['password'];

$conn->query("UPDATE users SET 
name='$name',
email='$email',
password='$password'
WHERE id=$id");

header("Location: manage_users.php");
}

$result = $conn->query("SELECT * FROM users WHERE id=$id");
$row = $result->fetch_assoc();
?>

<h2>Edit User</h2>

<form method="POST">
Name: <input type="text" name="name" value="<?php echo $row['name']; ?>"><br><br>
Email: <input type="text" name="email" value="<?php echo $row['email']; ?>"><br><br>
Password: <input type="text" name="password" value="<?php echo $row['password']; ?>"><br><br>
<button name="update">Update</button>
</form>