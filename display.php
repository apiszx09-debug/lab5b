<?php
session_start();

// Check if user is logged in
if(!isset($_SESSION['matric'])){
    header("Location: login.php");
    exit();
}

include("db.php");

// Get all users
$sql = "SELECT * FROM users ORDER BY name ASC";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>User List</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container table-container">
    <h2>User List</h2>
    <p style="text-align:center; margin-bottom:20px;">
        Welcome, <strong><?php echo htmlspecialchars($_SESSION['name']); ?></strong> 
        (<?php echo htmlspecialchars($_SESSION['accessLevel']); ?>)
    </p>
    
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Matric</th>
                <th>Name</th>
                <th>Role</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if(mysqli_num_rows($result) > 0): ?>
                <?php while($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo htmlspecialchars($row['matric']); ?></td>
                        <td><?php echo htmlspecialchars($row['name']); ?></td>
                        <td><?php echo ucfirst(htmlspecialchars($row['accessLevel'])); ?></td>
                        <td class="actions">
                            <a href="update.php?id=<?php echo $row['id']; ?>" class="btn-update">Edit</a>
                            <a href="delete.php?id=<?php echo $row['id']; ?>" class="btn-delete" onclick="return confirm('Are you sure you want to delete this user?')">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" style="text-align:center;">No users found</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
    
    <p style="text-align:center; margin-top:20px;">
        <a href="logout.php" class="logout-btn">Logout</a>
    </p>
</div>
</body>
</html>