<?php
session_start();
include 'db.php';

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

$search = "";

if(isset($_GET['search'])){
    $search = $_GET['search'];
}

$limit = 5;

$page = isset($_GET['page']) ? $_GET['page'] : 1;

$start = ($page - 1) * $limit;

$stmt = $conn->prepare("SELECT * FROM posts WHERE title LIKE ? ORDER BY id DESC LIMIT ?, ?");

$searchTerm = "%$search%";

$stmt->bind_param("sii", $searchTerm, $start, $limit);

$stmt->execute();

$result = $stmt->get_result();

$totalQuery = $conn->prepare("SELECT COUNT(*) AS total FROM posts WHERE title LIKE ?");

$totalQuery->bind_param("s", $searchTerm);

$totalQuery->execute();

$totalResult = $totalQuery->get_result();

$totalRow = $totalResult->fetch_assoc();

$totalPosts = $totalRow['total'];

$totalPages = ceil($totalPosts / $limit);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Posts</title>

<link rel="stylesheet" href="style.css">

</head>

<body>

<div class="sidebar">

<div class="logo">
Blogify
</div>

<a href="dashboard.php">🏠 Dashboard</a>

<a href="add_post.php">➕ Add Post</a>

<a href="posts.php">📚 All Posts</a>

<a href="logout.php">🚪 Logout</a>

</div>

<div class="main">

<h1>📚 All Blog Posts</h1>

<br>

<form method="GET" class="search-form">

<input type="text"
name="search"
placeholder="Search posts..."
value="<?php echo $search; ?>">

<button type="submit">
Search
</button>

</form>

<br>

<?php while($row = $result->fetch_assoc()) { ?>

<div class="card">

<h2>
<?php echo $row['title']; ?>
</h2>

<br>

<p>
<?php echo $row['content']; ?>
</p>

<br>

<a href="edit_post.php?id=<?php echo $row['id']; ?>" class="edit-btn">
✏️ Edit
</a>

<?php if($_SESSION['role'] == "admin"){ ?>

<a href="delete_post.php?id=<?php echo $row['id']; ?>" class="delete-btn">
🗑️ Delete
</a>

<?php } ?>

</div>

<?php } ?>

<div class="pagination">

<?php for($i=1; $i<=$totalPages; $i++) { ?>

<a href="?page=<?php echo $i; ?>&search=<?php echo $search; ?>">
<?php echo $i; ?>
</a>

<?php } ?>

</div>

</div>

</body>
</html>