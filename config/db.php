<?php
$server_name = "localhost";
$user = "root";
$password = "";
$database = "rentazi";
    
    
    $conn = mysqli_connect($server_name, $user, $password, $database);
    if (!$conn) {
        die("Database Connection Failed: " . mysqli_connect_error());
    }