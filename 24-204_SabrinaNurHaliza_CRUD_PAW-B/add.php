<?php
include 'db.php';

if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $nim = $_POST['nim'];
    $major = $_POST['major'];
    $photo = $_FILES['photo']['name'];
    $target = 'uploads/' . basename($photo);

    if (move_uploaded_file($_FILES['photo']['tmp_name'], $target)) {
        $sql = "INSERT INTO students (name, nim, major, photo) VALUES ('$name', '$nim', '$major', '$photo')";
        if (mysqli_query($conn, $sql)) {
            header('Location: index.php');
        } else {
            echo 'Database Error: ' . mysqli_error($conn);
        }
    } else {
        echo 'File upload failed!';
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Add Student</title></head>
<body>
<h2>➕ Add New Student</h2>

<form method="POST" enctype="multipart/form-data">
    Name: <input type="text" name="name" required><br><br>
    NIM: <input type="text" name="nim" required><br><br>
    Major: <input type="text" name="major" required><br><br>
    Photo: <input type="file" name="photo" required><br><br>
    <button type="submit" name="submit">Save</button>
</form>

<br><a href="index.php">← Back to List</a>
</body>
</html>
