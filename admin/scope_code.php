<?php
session_start();
$connection = mysqli_connect("localhost", "root", "", "college_website");

// Add Scope or Courses
if (isset($_POST['save_scope'])) {
    $type = $_POST['type'];
    $description = $_POST['description'];

    $query = "INSERT INTO scope_paramedical (type, description) VALUES ('$type', '$description')";
    $query_run = mysqli_query($connection, $query);

    if ($query_run) {
        $_SESSION['success'] = "Scope/Courses Added Successfully!";
        header("Location: scope_admin.php");
    } else {
        $_SESSION['status'] = "Scope/Courses Addition Failed!";
        header("Location: scope_admin.php");
    }
}

// Delete Scope or Courses
if (isset($_POST['delete_scope'])) {
    $id = $_POST['delete_id'];
    $query = "DELETE FROM scope_paramedical WHERE id='$id'";
    $query_run = mysqli_query($connection, $query);

    if ($query_run) {
        $_SESSION['success'] = "Scope/Courses Deleted Successfully!";
        header("Location: scope_admin.php");
    } else {
        $_SESSION['status'] = "Scope/Courses Deletion Failed!";
        header("Location: scope_admin.php");
    }
}


// Update Scope or Courses
if (isset($_POST['update_scope'])) {
    $id = $_POST['edit_id'];
    $type = $_POST['type'];
    $description = $_POST['description'];

    $query = "UPDATE scope_paramedical SET type='$type', description='$description' WHERE id='$id'";
    $query_run = mysqli_query($connection, $query);

    if ($query_run) {
        $_SESSION['success'] = "Scope/Courses Updated Successfully!";
        header("Location: scope_admin.php");
    } else {
        $_SESSION['status'] = "Scope/Courses Update Failed!";
        header("Location: scope_admin.php");
    }
}


?>
