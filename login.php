<?php
session_start();

// Redirect if already logged in
if(isset($_SESSION['matric'])){
    header("Location: display.php");
    exit();
}

include("db.php");

$error = "";

if(isset($_POST['login'])){
    $matric = mysqli_real_escape_string($conn, $_POST['matric']);
    $password = $_POST['password'];

    // Use prepared statement to prevent SQL injection
    $sql = "SELECT * FROM users WHERE matric = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $matric);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);

    if($user && password_verify($password, $user['password'])){
        $_SESSION['matric'] = $user['matric'];
        $_SESSION['name'] = $user['name'];
        $_SESSION['accessLevel'] = $user['accessLevel'];
        header("Location: display.php");
        exit();
    } else {
        $error = "Invalid matric or password. Please try again.";
    }
    mysqli_stmt_close($stmt);
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Login Page</h2>
    <form method="post">
        <label>Matric:</label>
        <input type="text" name="matric" required autofocus>

        <label>Password:</label>
        <input type="password" name="password" required>

        <input type="submit" name="login" value="Login">
    </form>
    <p style="text-align:center;">
        Don't have an account? <a href="register.php">Register here</a>
    </p>
    <?php if($error != "") echo "<div class='error'>$error</div>"; ?>
</div>
</body>
</html>