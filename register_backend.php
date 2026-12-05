<?php
$conn = new mysqli("localhost","root","","fashion_fiesta");

if($conn->connect_error){
    die("Connection Failed: " . $conn->connect_error);
}

if(isset($_POST['register'])){

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Validation
    if(empty($name) || empty($email) || empty($password)){
        $error = "All fields are required!";
    }
    elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $error = "Invalid email format!";
    }
    elseif(strlen($password) < 6){
        $error = "Password must be at least 6 characters!";
    }
    else{

        // Check duplicate email
        $check = $conn->query("SELECT * FROM users WHERE email='$email'");
        if($check->num_rows > 0){
            $error = "Email already registered!";
        }
        else{
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $sql = "INSERT INTO users(name,email,password)
                    VALUES('$name','$email','$hashedPassword')";

            if($conn->query($sql)){
                $success = "Registration Successful! Redirecting to Login...";
            }
            else{
                $error = "Something went wrong!";
            }
        }
    }
}
?>