<?php
session_start();
$connection = mysqli_connect("localhost", "root", "", "college_website");

if(isset($_POST['save_aboutus'])) {
    $title = mysqli_real_escape_string($connection, $_POST['title']);
    $description = mysqli_real_escape_string($connection, $_POST['description']);

    $query = "INSERT INTO about_us (title, description) VALUES ('$title', '$description')";
    $query_run = mysqli_query($connection, $query);

    if($query_run) {
        $_SESSION['success'] = "About Us Information Added Successfully!";
    } else {
        $_SESSION['status'] = "Failed to Add About Us Information.";
    }

    header("Location: aboutus.php");
}

if(isset($_POST['update_about_us'])) {
    // Get the ID of the About Us content being updated
    $id = $_POST['edit_id'];  // The ID of the record to update

    // Get the new values from the form and escape them to prevent SQL injection
    $title = mysqli_real_escape_string($connection, $_POST['title']);
    $description = mysqli_real_escape_string($connection, $_POST['description']);

    // SQL UPDATE query to update the About Us record
    $query = "UPDATE about_us SET title='$title', description='$description' WHERE id='$id'";

    // Execute the query
    $query_run = mysqli_query($connection, $query);

    // Check if the query was successful
    if($query_run) {
        $_SESSION['success'] = "About Us Information Updated Successfully!";
        header("Location: aboutus.php");  // Redirect to About Us page
    } else {
        $_SESSION['status'] = "Failed to Update About Us Information.";
        header("Location: edit_aboutus.php");  // Redirect back to the edit page if update fails
    }
}

// Delete about us info
if(isset($_POST['delete_aboutus'])) {
    $id = $_POST['delete_id'];
    $query = "DELETE FROM about_us WHERE id='$id'";
    $query_run = mysqli_query($connection, $query);

    if($query_run) {
        $_SESSION['success'] = "About Us Information Deleted Successfully!";
    } else {
        $_SESSION['status'] = "Failed to Delete About Us Information.";
    }

    header("Location: aboutus.php");
}
?>

