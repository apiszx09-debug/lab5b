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
$error = "";

// Get user data
$sql = "SELECT * FROM users WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

if(!$user){
    header("Location: display.php");
    exit();
}

if(isset($_POST['update'])){
    $matric = mysqli_real_escape_string($conn, $_POST['matric']);
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $accessLevel = mysqli_real_escape_string($conn, $_POST['accessLevel']);

    // Check if matric already exists for another user
    $check_sql = "SELECT id FROM users WHERE matric = ? AND id != ?";
    $check_stmt = mysqli_prepare($conn, $check_sql);
    mysqli_stmt_bind_param($check_stmt, "si", $matric, $id);
    mysqli_stmt_execute($check_stmt);
    mysqli_stmt_store_result($check_stmt);
    
    if(mysqli_stmt_num_rows($check_stmt) > 0){
        $error = "Matric number already exists for another user!";
    } else {
        $update_sql = "UPDATE users SET matric = ?, name = ?, accessLevel = ? WHERE id = ?";
        $update_stmt = mysqli_prepare($conn, $update_sql);
        mysqli_stmt_bind_param($update_stmt, "sssi", $matric, $name, $accessLevel, $id);
        
        if(mysqli_stmt_execute($update_stmt)){
            header("Location: display.php");
            exit();
        } else {
            $error = "Error updating record: " . mysqli_error($conn);
        }
        mysqli_stmt_close($update_stmt);
    }
    mysqli_stmt_close($check_stmt);
}
mysqli_stmt_close($stmt);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Update User</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Update User</h2>
    
    <?php if($error != ""): ?>
        <div class='error'><?php echo $error; ?></div>
    <?php endif; ?>
    
    <form method="post">
        <label>Matric:</label>
        <input type="text" name="matric" value="<?php echo htmlspecialchars($user['matric']); ?>" required>

        <label>Name:</label>
        <input type="text" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" required>

        <label>Role:</label>
        <select name="accessLevel" required>
            <option value="lecture" <?php echo ($user['accessLevel'] == 'lecture') ? 'selected' : ''; ?>>Lecture</option>
            <option value="student" <?php echo ($user['accessLevel'] == 'student') ? 'selected' : ''; ?>>Student</option>
        </select>

        <input type="submit" name="update" value="Update">
    </form>
    
    <p style="text-align:center; margin-top:15px;">
        <a href="display.php">Back to User List</a>
    </p>
</div>
</body>
</html>