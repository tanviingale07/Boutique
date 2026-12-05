<?php
session_start();
include("../config.php");

// Admin Login Check
if(!isset($_SESSION['admin_id']) || $_SESSION['role'] != "admin"){
    header("Location: ../login.php");
    exit();
}

// Create uploads/products folder
if(!is_dir("../uploads/products")){
    mkdir("../uploads/products", 0777, true);
}

// Add Product
if(isset($_POST['add_product'])){

    $product_name = mysqli_real_escape_string($conn, $_POST['product_name']);
    $category     = mysqli_real_escape_string($conn, $_POST['category']);
    $price        = mysqli_real_escape_string($conn, $_POST['price']);
    $description  = mysqli_real_escape_string($conn, $_POST['description']);

    $image_name = $_FILES['image']['name'];
    $temp_name  = $_FILES['image']['tmp_name'];

    if(!empty($image_name)){
        $new_image_name = time() . "_" . $image_name;
        move_uploaded_file($temp_name, "../uploads/products/" . $new_image_name);
    } else {
        $new_image_name = "";
    }

    mysqli_query($conn, "INSERT INTO products(product_name,category,price,description,image)
    VALUES('$product_name','$category','$price','$description','$new_image_name')");

    header("Location: manage_products.php");
    exit();
}

// Delete Product
if(isset($_GET['delete_id'])){
    $delete_id = intval($_GET['delete_id']);

    $res = mysqli_query($conn, "SELECT image FROM products WHERE id=$delete_id");
    $row = mysqli_fetch_assoc($res);

    if(!empty($row['image']) && file_exists("../uploads/products/".$row['image'])){
        unlink("../uploads/products/".$row['image']);
    }

    mysqli_query($conn, "DELETE FROM products WHERE id=$delete_id");
    header("Location: manage_products.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Manage Products</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

<div class="d-flex justify-content-between mb-4">
    <h2>Manage Products</h2>
    <a href="dashboard.php" class="btn btn-dark">Back</a>
</div>

<!-- Add Product Form -->
<div class="card p-4 mb-5 shadow">
    <h4>Add New Product</h4>

    <form method="POST" enctype="multipart/form-data">

        <div class="mb-3">
            <input type="text" name="product_name" class="form-control" placeholder="Product Name" required>
        </div>

        <div class="mb-3">
            <select name="category" class="form-control" required>
                <option value="">Select Category</option>
                <option>Sarees</option>
                <option>Dresses</option>
                <option>Jewellery</option>
                <option>Footwear</option>
                <option>Handbag</option>
                <option>Sunglasses</option>
                <option>Watch</option>
                <option>Makeup Kit</option>
                <option>Hair Accessories</option>
                <option>Nail Art</option>
            </select>
        </div>

        <div class="mb-3">
            <input type="number" name="price" class="form-control" placeholder="Price" required>
        </div>

        <div class="mb-3">
            <textarea name="description" class="form-control" placeholder="Product Description"></textarea>
        </div>

        <div class="mb-3">
            <input type="file" name="image" class="form-control" required>
        </div>

        <button type="submit" name="add_product" class="btn btn-primary">
            Add Product
        </button>

    </form>
</div>

<!-- Product Table -->
<div class="card p-4 shadow">
    <h4>All Products</h4>
    <table class="table table-bordered text-center">
        <tr class="table-dark">
            <th>ID</th>
            <th>Name</th>
            <th>Category</th>
            <th>Price</th>
            <th>Image</th>
            <th>Delete</th>
        </tr>

        <?php
        $result = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC");
        while($row = mysqli_fetch_assoc($result)){ ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['product_name']; ?></td>
            <td><?php echo $row['category']; ?></td>
            <td>₹<?php echo $row['price']; ?></td>
            <td>
                <?php if(!empty($row['image'])){ ?>
                    <img src="../uploads/products/<?php echo $row['image']; ?>" width="70" height="70" style="object-fit:cover;">
                <?php } ?>
            </td>
            <td>
                <a href="manage_products.php?delete_id=<?php echo $row['id']; ?>" 
                   class="btn btn-danger btn-sm"
                   onclick="return confirm('Delete this product?');">
                   Delete
                </a>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>

</div>

</body>
</html>