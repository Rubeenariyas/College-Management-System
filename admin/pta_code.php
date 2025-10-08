<?php
session_start();
$connection = mysqli_connect("localhost", "root", "", "college_website");

// Add PTA Event
if (isset($_POST['save_pta'])) {
    $heading = $_POST['heading'];
    $event = $_POST['event'];
    $members = $_POST['members'];

    $query = "INSERT INTO pta (heading, event, members, created_at) VALUES ('$heading', '$event', '$members', NOW())";
    $query_run = mysqli_query($connection, $query);

    if ($query_run) {
        $_SESSION['success'] = "PTA Event Added Successfully";
        header('Location: pta.php');
    } else {
        $_SESSION['status'] = "PTA Event Addition Failed";
        header('Location: pta.php');
    }
}

// Delete PTA Event
if (isset($_POST['delete_pta'])) {
    $id = $_POST['delete_id'];

    $query = "DELETE FROM pta WHERE id='$id'";
    $query_run = mysqli_query($connection, $query);

    if ($query_run) {
        $_SESSION['success'] = "PTA Event Deleted Successfully";
        header('Location: pta.php');
    } else {
        $_SESSION['status'] = "PTA Event Deletion Failed";
        header('Location: pta.php');
    }
}
session_start();

// Database connection
$connection = mysqli_connect("localhost", "root", "", "college_website");

// Update PTA Event
if (isset($_POST['update_pta'])) {
    $id = $_POST['edit_id'];               // PTA ID
    $heading = $_POST['heading'];         // PTA Heading
    $event = $_POST['event'];             // Event Description
    $members = $_POST['members'];         // PTA Members (multiline input)

    // Update Query
    $query = "UPDATE pta SET heading='$heading', event='$event', members='$members' WHERE id='$id'";
    $query_run = mysqli_query($connection, $query);

    // Feedback to User
    if ($query_run) {
        $_SESSION['success'] = "PTA Event Updated Successfully";
        header('Location: pta.php');
    } else {
        $_SESSION['status'] = "PTA Event Update Failed";
        header('Location: pta.php');
    }
}

// Handle other functionalities like adding or deleting PTA events if needed here.



?>
