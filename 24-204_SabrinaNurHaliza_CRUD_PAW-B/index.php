<?php
include 'db.php';

// Search
$search = isset($_GET['search']) ? $_GET['search'] : '';

// Pagination setup
$limit = 5;
$page = isset($_GET['page']) ? $_GET['page'] : 1;
$start = ($page - 1) * $limit;

// Count total records
$countSql = "SELECT COUNT(*) AS total FROM students WHERE name LIKE '%$search%' OR nim LIKE '%$search%' OR major LIKE '%$search%'";
$countResult = mysqli_query($conn, $countSql);
$total = mysqli_fetch_assoc($countResult)['total'];
$pages = ceil($total / $limit);

// Fetch records
$sql = "SELECT * FROM students WHERE name LIKE '%$search%' OR nim LIKE '%$search%' OR major LIKE '%$search%' LIMIT $start, $limit";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Student Data</title>
</head>
<body>
<h2>📚 Student Data</h2>

<form method="GET">
    <input type="text" name="search" placeholder="Search name, NIM, or major..." value="<?php echo $search; ?>">
    <button type="submit">Search</button>
</form>

<a href="add.php">+ Add New Student</a>
<br><br>

<table border="1" cellpadding="10">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>NIM</th>
    <th>Major</th>
    <th>Photo</th>
    <th>Action</th>
</tr>
<?php while ($row = mysqli_fetch_assoc($result)) { ?>
<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['name']; ?></td>
    <td><?php echo $row['nim']; ?></td>
    <td><?php echo $row['major']; ?></td>
    <td><img src="uploads/<?php echo $row['photo']; ?>" width="80"></td>
    <td>
        <a href="edit.php?id=<?php echo $row['id']; ?>">Edit</a> |
        <a href="delete.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure?')">Delete</a>
    </td>
</tr>
<?php } ?>
</table>

<br>
<?php for ($i = 1; $i <= $pages; $i++) { ?>
    <a href="?page=<?php echo $i; ?>&search=<?php echo $search; ?>"><?php echo $i; ?></a>
<?php } ?>

</body>
</html>
