<?php
// Database connection
$connection = mysqli_connect("localhost", "root", "", "college_website");

if (isset($_POST['save_trust'])) {
    $name = $_POST['name'];
    $position = $_POST['position'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $image = $_FILES['image']['name'];
    $image_temp = $_FILES['image']['tmp_name'];

    $image_folder = 'uploads/' . $image;
    move_uploaded_file($image_temp, $image_folder);

    $query = "INSERT INTO management_trust (name, position, phone, email, image) VALUES ('$name', '$position', '$phone', '$email', '$image')";
    $query_run = mysqli_query($connection, $query);

    if ($query_run) {
        $_SESSION['success'] = "Trust Member Added Successfully";
        header("Location: trust.php");
    } else {
        $_SESSION['status'] = "Failed to Add Trust Member";
        header("Location: trust.php");
    }
}

if (isset($_POST['delete_trust'])) {
    $id = $_POST['delete_id'];

    $query = "DELETE FROM management_trust WHERE id = '$id'";
    $query_run = mysqli_query($connection, $query);

    if ($query_run) {
        $_SESSION['success'] = "Trust Member Deleted Successfully";
        header("Location: trust.php");
    } else {
        $_SESSION['status'] = "Failed to Delete Trust Member";
        header("Location: trust.php");
    }
}

if (isset($_POST['update_trust'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $position = $_POST['position'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $image = $_FILES['image']['name'];
    $image_temp = $_FILES['image']['tmp_name'];

    if ($image) {
        $image_folder = 'uploads/' . $image;
        move_uploaded_file($image_temp, $image_folder);
        $query = "UPDATE management_trust SET name='$name', position='$position', phone='$phone', email='$email', image='$image' WHERE id='$id'";
    } else {
        $query = "UPDATE management_trust SET name='$name', position='$position', phone='$phone', email='$email' WHERE id='$id'";
    }

    $query_run = mysqli_query($connection, $query);

    if ($query_run) {
        $_SESSION['success'] = "Trust Member Updated Successfully";
        header("Location: trust.php");
    } else {
        $_SESSION['status'] = "Failed to Update Trust Member";
        header("Location: trust.php");
    }
}
