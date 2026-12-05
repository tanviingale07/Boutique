<?php
$conn = new mysqli("localhost","root","","fashion_fiesta");

if($conn->connect_error){
    die("Connection Failed: " . $conn->connect_error);
}

$success="";
$error="";

if(isset($_POST['register'])){

    $name=trim($_POST['name']);
    $email=trim($_POST['email']);
    $password=trim($_POST['password']);
    $confirm=trim($_POST['confirm']);

    if(empty($name)||empty($email)||empty($password)||empty($confirm)){
        $error="All fields are required!";
    }
    elseif(!filter_var($email,FILTER_VALIDATE_EMAIL)){
        $error="Invalid Email Format!";
    }
    elseif(strlen($password)<6){
        $error="Password must be at least 6 characters!";
    }
    elseif($password!=$confirm){
        $error="Passwords do not match!";
    }
    else{

        $check=$conn->query("SELECT * FROM users WHERE email='$email'");
        if($check->num_rows>0){
            $error="Email already registered!";
        }
        else{
            $hashed=password_hash($password,PASSWORD_DEFAULT);
            $sql="INSERT INTO users(name,email,password)
                  VALUES('$name','$email','$hashed')";

            if($conn->query($sql)){
                $success="Registration Successful! Redirecting...";
            }else{
                $error="Something went wrong!";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Sign Up | Fashion Fiesta</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif;}
body{background:#f8eaf0;}

/* NAVBAR */
nav{
background:#e91e63;
padding:15px 40px;
display:flex;
justify-content:space-between;
align-items:center;
}
nav h1{color:white;}
nav a{
color:white;
text-decoration:none;
margin-left:18px;
font-weight:500;
}
nav a:hover{ text-decoration:underline; }

/* FORM CONTAINER */
.container{
max-width:420px;
margin:70px auto;
background:white;
padding:40px;
border-radius:15px;
box-shadow:0 8px 20px rgba(0,0,0,0.1);
text-align:center;
}

h2{margin-bottom:25px;color:#e91e63;}

input{
width:100%;
padding:14px;
margin:12px 0;
border-radius:10px;
border:1px solid #ddd;
font-size:15px;
}

button{
width:100%;
padding:14px;
border:none;
border-radius:30px;
background:#e91e63;
color:white;
font-size:16px;
cursor:pointer;
margin-top:10px;
transition:0.3s;
}
button:hover{background:#c2185b;}

.login-link{
margin-top:15px;
font-size:15px;
}

.login-link a{
color:#1a0dab;
text-decoration:underline;
}

.success{
color:green;
margin-top:15px;
font-weight:600;
}

.error{
color:red;
margin-top:15px;
font-weight:600;
}
</style>
</head>
<body>

<!-- NAVBAR -->
<nav>
<h1>Fashion Fiesta</h1>
<div>
<a href="index.php">Home</a>
<a href="collection.php">Collection</a>
<a href="about.php">About</a>
<a href="blog.php">Blog</a>
<a href="contact.php">Contact</a>
<a href="register.php">Register</a>
<a href="login.php">Login</a>
<a href="feedback.php">Feedback</a>
<a href="cart.php">🛒 Cart</a>
</div>
</nav>

<div class="container">
<h2>Create Account</h2>

<form method="POST" onsubmit="return validateForm()">
<input type="text" name="name" id="name" placeholder="Full Name">
<input type="email" name="email" id="email" placeholder="Email">
<input type="password" name="password" id="password" placeholder="Password">
<input type="password" name="confirm" id="confirm" placeholder="Confirm Password">

<button type="submit" name="register">Sign Up</button>
</form>

<div class="login-link">
Already have an account? <a href="login.php">Login</a>
</div>

<?php
if(!empty($success)){
echo "<div class='success' id='msg'>$success</div>";
}
if(!empty($error)){
echo "<div class='error'>$error</div>";
}
?>

</div>

<script>
function validateForm(){
let name=document.getElementById("name").value.trim();
let email=document.getElementById("email").value.trim();
let pass=document.getElementById("password").value.trim();
let confirm=document.getElementById("confirm").value.trim();

if(name==""||email==""||pass==""||confirm==""){
alert("All fields are required!");
return false;
}

if(pass.length<6){
alert("Password must be at least 6 characters!");
return false;
}

if(pass!=confirm){
alert("Passwords do not match!");
return false;
}

return true;
}

<?php if(!empty($success)){ ?>
setTimeout(function(){
window.location.href="login.php";
},2000);
<?php } ?>
</script>

</body>
</html>