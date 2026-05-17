<?php
session_start();

// Redirect if already logged in
if(isset($_SESSION['matric'])){
    header("Location: display.php");
    exit();
}

include("db.php");

$message = "";
$error = "";

if(isset($_POST['submit'])){
    $matric = mysqli_real_escape_string($conn, $_POST['matric']);
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $password = $_POST['password'];
    $accessLevel = mysqli_real_escape_string($conn, $_POST['accessLevel']);

    // Validation
    if(empty($matric) || empty($name) || empty($password) || empty($accessLevel)){
        $error = "All fields are required!";
    } else {
        // Check if matric already exists
        $check_sql = "SELECT matric FROM users WHERE matric = ?";
        $check_stmt = mysqli_prepare($conn, $check_sql);
        mysqli_stmt_bind_param($check_stmt, "s", $matric);
        mysqli_stmt_execute($check_stmt);
        mysqli_stmt_store_result($check_stmt);
        
        if(mysqli_stmt_num_rows($check_stmt) > 0){
            $error = "Matric number already exists! Please use a different matric.";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            $sql = "INSERT INTO users (matric, name, password, accessLevel) VALUES (?, ?, ?, ?)";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, "ssss", $matric, $name, $hashed_password, $accessLevel);
            
            if(mysqli_stmt_execute($stmt)){
                $message = "Registration successful! <a href='login.php'>Login here</a>";
            } else {
                $error = "Registration failed: " . mysqli_error($conn);
            }
            mysqli_stmt_close($stmt);
        }
        mysqli_stmt_close($check_stmt);
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Registration Form</h2>
    <form method="post">
        <label>Matric:</label>
        <input type="text" name="matric" required placeholder="e.g., A123456">

        <label>Name:</label>
        <input type="text" name="name" required placeholder="Full Name">

        <label>Password:</label>
        <input type="password" name="password" required>

        <label>Role:</label>
        <select name="accessLevel" required>
            <option value="">Please select</option>
            <option value="lecture">Lecture</option>
            <option value="student">Student</option>
        </select>

        <input type="submit" name="submit" value="Register">
    </form>

    <?php if($error != ""): ?>
        <div class='error'><?php echo $error; ?></div>
    <?php endif; ?>
    
    <?php if($message != ""): ?>
        <div class='success'><?php echo $message; ?></div>
    <?php endif; ?>
</div>
</body>
</html>