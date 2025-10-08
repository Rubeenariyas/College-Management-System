<?php
session_start();
$connection = mysqli_connect("localhost", "root", "", "college_website");

if (isset($_POST['save_faculty'])) {
    $name = $_POST['name'];
    $position = $_POST['position'];
    $department = $_POST['department'];
    $image = $_FILES['image']['name'];

    $target = "uploads/" . basename($image);
    move_uploaded_file($_FILES['image']['tmp_name'], $target);

    $query = "INSERT INTO faculty (name, position, image, department) VALUES ('$name', '$position', '$image', '$department')";
    $query_run = mysqli_query($connection, $query);

    if ($query_run) {
        $_SESSION['success'] = "Faculty Added Successfully!";
    } else {
        $_SESSION['status'] = "Faculty Not Added!";
    }
    header('Location: faculty.php');
}

if (isset($_POST['delete_faculty'])) {
    $id = $_POST['delete_id'];
    $query = "DELETE FROM faculty WHERE id='$id'";
    $query_run = mysqli_query($connection, $query);

    if ($query_run) {
        $_SESSION['success'] = "Faculty Deleted Successfully!";
    } else {
        $_SESSION['status'] = "Faculty Not Deleted!";
    }
    header('Location: faculty.php');
}
// Update Faculty
if (isset($_POST['update_faculty'])) {
    $id = $_POST['edit_id'];
    $name = $_POST['name'];
    $position = $_POST['position'];
    $department = $_POST['department'];

    if (!empty($_FILES['image']['name'])) {
        $image = $_FILES['image']['name'];
        $target = "uploads/" . basename($image);

        if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
            $query = "UPDATE faculty SET name='$name', position='$position', image='$image', department='$department' WHERE id='$id'";
        } else {
            $_SESSION['status'] = "Failed to Upload New Image!";
            header('Location: faculty.php');
            exit(0);
        }
    } else {
        $query = "UPDATE faculty SET name='$name', position='$position', department='$department' WHERE id='$id'";
    }

    $query_run = mysqli_query($connection, $query);

    if ($query_run) {
        $_SESSION['success'] = "Faculty Updated Successfully!";
    } else {
        $_SESSION['status'] = "Failed to Update Faculty!";
    }
    header('Location: faculty.php');
}

?>
