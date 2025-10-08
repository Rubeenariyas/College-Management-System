<?php
session_start();
$connection = mysqli_connect("localhost", "root", "", "college_website");

// Add Vision or Mission
if (isset($_POST['save_vision_mission'])) {
    $type = $_POST['type'];
    $description = $_POST['description'];

    $query = "INSERT INTO vision_mission (type, description) VALUES ('$type', '$description')";
    $query_run = mysqli_query($connection, $query);

    if ($query_run) {
        $_SESSION['success'] = "Record Added Successfully!";
        header("Location: vision_mission.php");
    } else {
        $_SESSION['status'] = "Record Not Added";
        header("Location: vision_mission.php");
    }
}

// Delete Vision or Mission
if (isset($_POST['delete_vision_mission'])) {
    $id = $_POST['delete_id'];

    $query = "DELETE FROM vision_mission WHERE id='$id'";
    $query_run = mysqli_query($connection, $query);

    if ($query_run) {
        $_SESSION['success'] = "Record Deleted Successfully!";
        header("Location: vision_mission.php");
    } else {
        $_SESSION['status'] = "Record Not Deleted";
        header("Location: vision_mission.php");
    }
}

// Update Vision or Mission
if (isset($_POST['update_vision_mission'])) {
    $id = $_POST['edit_id'];
    $type = $_POST['type'];
    $description = $_POST['description'];

    $query = "UPDATE vision_mission SET type='$type', description='$description' WHERE id='$id'";
    $query_run = mysqli_query($connection, $query);

    if ($query_run) {
        $_SESSION['success'] = "Record Updated Successfully!";
        header("Location: vision_mission.php");
    } else {
        $_SESSION['status'] = "Record Not Updated";
        header("Location: vision_mission.php");
    }
}
?>
