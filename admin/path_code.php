<?php
session_start();

// Database connection
$connection = mysqli_connect("localhost", "root", "", "college_website");

// Add Faculty
if (isset($_POST['save_faculty'])) {
    $name = $_POST['name'];
    $position = $_POST['position'];
    $image = $_FILES['image']['name'];
    $image_tmp = $_FILES['image']['tmp_name'];

    // Image Upload
    $image_path = "uploads/" . $image;
    move_uploaded_file($image_tmp, $image_path);

    $query = "INSERT INTO faculty4 (name, position, image, created_at) VALUES ('$name', '$position', '$image', NOW())";
    if (mysqli_query($connection, $query)) {
        $_SESSION['success'] = "Faculty Added Successfully";
    } else {
        $_SESSION['status'] = "Faculty Not Added";
    }
    header("Location: path.php");
}

// Delete Faculty
if (isset($_POST['delete_faculty'])) {
    $faculty_id = $_POST['delete_id'];

    // Delete the faculty record from database
    $query = "DELETE FROM faculty4 WHERE id = '$faculty_id'";
    if (mysqli_query($connection, $query)) {
        $_SESSION['success'] = "Faculty Deleted Successfully";
    } else {
        $_SESSION['status'] = "Faculty Not Deleted";
    }
    header("Location: path.php");
}

// Update Faculty (Edit Faculty Details)
if (isset($_POST['update_faculty'])) {
    $id = $_POST['edit_id'];
    $name = $_POST['name'];
    $position = $_POST['position'];

    // Handling Image
    $image = $_FILES['image']['name'];
    $image_tmp = $_FILES['image']['tmp_name'];

    // If new image is uploaded
    if ($image) {
        $image_path = "uploads/" . $image;
        move_uploaded_file($image_tmp, $image_path);
        $query = "UPDATE faculty4 SET name = '$name', position = '$position', image = '$image' WHERE id = '$id'";
    } else {
        // If no new image is uploaded, keep the old image
        $query = "UPDATE faculty4 SET name = '$name', position = '$position' WHERE id = '$id'";
    }

    // Update the faculty record in the database
    if (mysqli_query($connection, $query)) {
        $_SESSION['success'] = "Faculty Updated Successfully";
    } else {
        $_SESSION['status'] = "Faculty Not Updated";
    }
    header("Location: path.php");
}

?>
