<?php
// Database connection settings
$servername = "localhost";
$username   = "root";       // WAMP default username
$password   = "";           // WAMP default password
$dbname     = "fashion_fiesta";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>