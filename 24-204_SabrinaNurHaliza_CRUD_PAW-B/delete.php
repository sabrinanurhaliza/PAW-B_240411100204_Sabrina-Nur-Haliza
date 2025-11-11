<?php
include 'db.php';
$id = $_GET['id'];

$result = mysqli_query($conn, "SELECT photo FROM students WHERE id=$id");
$row = mysqli_fetch_assoc($result);
if ($row['photo'] && file_exists('uploads/' . $row['photo'])) {
    unlink('uploads/' . $row['photo']);
}

$sql = "DELETE FROM students WHERE id=$id";
if (mysqli_query($conn, $sql)) {
    header('Location: index.php');
} else {
    echo 'Error: ' . mysqli_error($conn);
}
?>
