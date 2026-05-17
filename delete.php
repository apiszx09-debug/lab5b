<?php
session_start();

// Check if user is logged in
if(!isset($_SESSION['matric'])){
    header("Location: login.php");
    exit();
}

include("db.php");

// Check if ID is provided
if(!isset($_GET['id']) || empty($_GET['id'])){
    header("Location: display.php");
    exit();
}

$id = $_GET['id'];

// Optional: Prevent user from deleting themselves
if($id == $_SESSION['id'] ?? null){
    header("Location: display.php?error=Cannot delete your own account");
    exit();
}

$sql = "DELETE FROM users WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);

if(mysqli_stmt_execute($stmt)){
    header("Location: display.php");
} else {
    echo "Error deleting record: " . mysqli_error($conn);
}

mysqli_stmt_close($stmt);
mysqli_close($conn);
?>