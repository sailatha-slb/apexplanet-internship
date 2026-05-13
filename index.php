<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$search = isset($_GET['search']) ? $_GET['search'] : '';
$limit = 3;
$page = isset($_GET['page']) ? $_GET['page'] : 1;
$offset = ($page - 1) * $limit;

if ($search) {
    $sql = "SELECT * FROM posts WHERE title LIKE '%$search%' OR content LIKE '%$search%' ORDER BY created_at DESC LIMIT $limit OFFSET $offset";
    $count_sql = "SELECT COUNT(*) as total FROM posts WHERE title LIKE '%$search%' OR content LIKE '%$search%'";
} else {
    $sql = "SELECT * FROM posts ORDER BY created_at DESC LIMIT $limit OFFSET $offset";
    $count_sql = "SELECT COUNT(*) as total FROM posts";
}

$result = mysqli_query($conn, $sql);
$count_result = mysqli_query($conn, $count_sql);
$count_row = mysqli_fetch_assoc($count_result);
$total_pages = ceil($count_row['total'] / $limit);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Blog Posts</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">My Blog</a>
            <div>
                <span class="text-white me-3">Welcome, <?php echo $_SESSION['username']; ?>!</span>
                <a href="create.php" class="btn btn-primary btn-sm me-2">Add New Post</a>
                <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <form method="GET" action="" class="mb-4">
            <div class="input-group">
                <input type="text" name="search" class="form-control" 
                placeholder="Search posts..." value="<?php echo $search; ?>">
                <button class="btn btn-primary" type="submit">Search</button>
                <a href="index.php" class="btn btn-secondary">Clear</a>
            </div>
        </form>

        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <div class="card mb-3">
                <div class="card-body">
                    <h5 class="card-title"><?php echo $row['title']; ?></h5>
                    <p class="card-text"><?php echo $row['content']; ?></p>
                    <small class="text-muted">Posted on: <?php echo $row['created_at']; ?></small><br>
                    <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm mt-2">Edit</a>
                    <a href="delete.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm mt-2">Delete</a>
                </div>
            </div>
        <?php } ?>

        <nav>
            <ul class="pagination">
                <?php for ($i = 1; $i <= $total_pages; $i++) { ?>
                    <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                        <a class="page-link" href="?page=<?php echo $i; ?>&search=<?php echo $search; ?>">
                            <?php echo $i; ?>
                        </a>
                    </li>
                <?php } ?>
            </ul>
        </nav>
    </div>
</body>
</html>