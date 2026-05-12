<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$sql = "SELECT * FROM posts ORDER BY created_at DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Blog Posts</title>
</head>
<body>
    <h2>Welcome, <?php echo $_SESSION['username']; ?>!</h2>
    <a href="create.php">Add New Post</a> | 
    <a href="logout.php">Logout</a>
    
    <h3>All Posts</h3>
    
    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <div style="border:1px solid #ccc; padding:10px; margin:10px;">
            <h4><?php echo $row['title']; ?></h4>
            <p><?php echo $row['content']; ?></p>
            <small>Posted on: <?php echo $row['created_at']; ?></small><br>
            <a href="edit.php?id=<?php echo $row['id']; ?>">Edit</a> | 
            <a href="delete.php?id=<?php echo $row['id']; ?>">Delete</a>
        </div>
    <?php } ?>
</body>
</html>