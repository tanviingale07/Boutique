<?php
include("db.php");

if(isset($_POST['upload'])){

$product_name = $_POST['product_name'];

$image_name = $_FILES['image']['name'];
$image_tmp = $_FILES['image']['tmp_name'];

$target = "uploads/" . $image_name;

/* Move Image */
if(move_uploaded_file($image_tmp,$target)){

    $query = "INSERT INTO products (name,image) 
              VALUES ('$product_name','$image_name')";

    if(mysqli_query($conn,$query)){
        echo "<script>alert('Image Uploaded Successfully');</script>";
    }else{
        echo "Database Error: ".mysqli_error($conn);
    }

}else{
    echo "Image Upload Failed";
}
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Image Upload</title>
</head>
<body>

<h2>Upload Product Image</h2>

<form method="POST" enctype="multipart/form-data">

<input type="text" name="product_name" placeholder="Product Name" required><br><br>

<input type="file" name="image" required><br><br>

<button type="submit" name="upload">Upload</button>

</form>

</body>
</html>