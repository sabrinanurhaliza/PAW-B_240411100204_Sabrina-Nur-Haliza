<?php
include 'db.php';
$id = $_GET['id'];

$result = mysqli_query($conn, "SELECT * FROM students WHERE id=$id");
$row = mysqli_fetch_assoc($result);

if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $nim = $_POST['nim'];
    $major = $_POST['major'];

    if (!empty($_FILES['photo']['name'])) {
        $photo = $_FILES['photo']['name'];
        $target = 'uploads/' . basename($photo);
        move_uploaded_file($_FILES['photo']['tmp_name'], $target);
        if ($row['photo'] && file_exists('uploads/' . $row['photo'])) {
            unlink('uploads/' . $row['photo']);
        }
    } else {
        $photo = $row['photo'];
    }

    $sql = "UPDATE students SET name='$name', nim='$nim', major='$major', photo='$photo' WHERE id=$id";
    if (mysqli_query($conn, $sql)) {
        header('Location: index.php');
    } else {
        echo 'Error: ' . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Edit Student</title></head>
<body>
<h2>✏️ Edit Student</h2>

<form method="POST" enctype="multipart/form-data">
    Name: <input type="text" name="name" value="<?php echo $row['name']; ?>" required><br><br>
    NIM: <input type="text" name="nim" value="<?php echo $row['nim']; ?>" required><br><br>
    Major: <input type="text" name="major" value="<?php echo $row['major']; ?>" required><br><br>
    Current Photo:<br>
    <img src="uploads/<?php echo $row['photo']; ?>" width="100"><br><br>
    Change Photo: <input type="file" name="photo"><br><br>
    <button type="submit" name="update">Update</button>
</form>

<br><a href="index.php">← Back to List</a>
</body>
</html>
