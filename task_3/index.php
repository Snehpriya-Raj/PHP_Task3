<?php
session_start();
require_once "db.php";

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// Pagination
$limit = 5;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;

if ($page < 1) {
    $page = 1;
}

$start = ($page - 1) * $limit;

// Search
$search = "";

if (isset($_GET['search']) && $_GET['search'] != "") {

    $search = mysqli_real_escape_string($conn, $_GET['search']);

    $count_query = "SELECT COUNT(*) AS total FROM posts
                    WHERE title LIKE '%$search%'
                    OR content LIKE '%$search%'";

    $count_result = mysqli_query($conn, $count_query);
    $count_row = mysqli_fetch_assoc($count_result);
    $total_records = $count_row['total'];

    $sql = "SELECT * FROM posts
            WHERE title LIKE '%$search%'
            OR content LIKE '%$search%'
            ORDER BY id DESC
            LIMIT $start,$limit";

} else {

    $count_query = "SELECT COUNT(*) AS total FROM posts";
    $count_result = mysqli_query($conn, $count_query);
    $count_row = mysqli_fetch_assoc($count_result);
    $total_records = $count_row['total'];

    $sql = "SELECT * FROM posts
            ORDER BY id DESC
            LIMIT $start,$limit";
}

$total_pages = ceil($total_records / $limit);

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>All Posts</title>
<link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="posts">

<div class="post">

<h2>📚 All Posts</h2>

<p>Welcome, <strong><?php echo $_SESSION['username']; ?></strong></p>

<a class="btn" href="dashboard.php">⬅ Back to Dashboard</a>

<form method="GET">

<input
type="text"
name="search"
placeholder="🔍 Search Title or Content"
value="<?php echo htmlspecialchars($search); ?>">

<button type="submit">Search</button>

</form>

<table>

<tr>

<th>ID</th>
<th>Title</th>
<th>Content</th>
<th>Action</th>

</tr>

<?php

if(mysqli_num_rows($result)>0)
{

while($row=mysqli_fetch_assoc($result))
{

?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo htmlspecialchars($row['title']); ?></td>

<td><?php echo htmlspecialchars($row['content']); ?></td>

<td>

<a class="btn edit"
href="edit.php?id=<?php echo $row['id']; ?>">
Edit
</a>

<a class="btn delete"
href="delete.php?id=<?php echo $row['id']; ?>"
onclick="return confirm('Are you sure you want to delete this post?')">
Delete
</a>

</td>

</tr>

<?php

}

}
else
{

?>

<tr>

<td colspan="4" style="text-align:center;">
No Posts Found
</td>

</tr>

<?php

}

?>

</table>

<div class="pagination">

<?php

for($i=1;$i<=$total_pages;$i++)
{

?>

<a class="<?php echo ($page==$i)?'active':''; ?>"
href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>">

<?php echo $i; ?>

</a>

<?php

}

?>

</div>

</div>

</div>

</body>
</html>