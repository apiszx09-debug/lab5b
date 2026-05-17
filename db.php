<?php
$servername = "localhost";
$username = "root";
$dbpassword = "";
$dbname = "Lab_5b";

// connection
$conn = mysqli_connect($servername, $username, $dbpassword, $dbname);

if(!$conn){
    die("Connection failed: " . mysqli_connect_error());
}

// Set charset to avoid encoding issues
mysqli_set_charset($conn, "utf8");
?>