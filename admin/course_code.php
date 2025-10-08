<?php
$connection = mysqli_connect("localhost", "root", "", "college_website");

// Save Course
if (isset($_POST['save_course'])) {
    $course_name = $_POST['course_name'];
    $duration = $_POST['duration'];
    $eligibility = $_POST['eligibility'];
    $image = $_FILES['image']['name'];

    $target = "uploads/" . basename($image);

    $query = "INSERT INTO courses_offered (course_name, duration, eligibility, image) VALUES ('$course_name', '$duration', '$eligibility', '$image')";
    $query_run = mysqli_query($connection, $query);

    if ($query_run) {
        move_uploaded_file($_FILES['image']['tmp_name'], $target);
        $_SESSION['success'] = "Course Added Successfully";
        header('Location: course_offered.php');
    } else {
        $_SESSION['status'] = "Course Addition Failed";
        header('Location: course_offered.php');
    }
}

// Delete Course
if (isset($_POST['delete_course'])) {
    $id = $_POST['delete_id'];

    $query = "DELETE FROM courses_offered WHERE id='$id'";
    $query_run = mysqli_query($connection, $query);

    if ($query_run) {
        $_SESSION['success'] = "Course Deleted Successfully";
        header('Location: course_offered.php');
    } else {
        $_SESSION['status'] = "Course Deletion Failed";
        header('Location: course_offered.php');
    }
}

$connection = mysqli_connect("localhost", "root", "", "college_website");

if (isset($_POST['update_course'])) {
    $id = $_POST['edit_id'];
    $course_name = $_POST['course_name'];
    $duration = $_POST['duration'];
    $eligibility = $_POST['eligibility'];
    $new_image = $_FILES['image']['name'];

    // Update query
    if (!empty($new_image)) {
        // If a new image is uploaded
        $target = "uploads/" . basename($new_image);
        move_uploaded_file($_FILES['image']['tmp_name'], $target);

        $query = "UPDATE courses_offered SET course_name='$course_name', duration='$duration', eligibility='$eligibility', image='$new_image' WHERE id='$id'";
    } else {
        // If no new image is uploaded
        $query = "UPDATE courses_offered SET course_name='$course_name', duration='$duration', eligibility='$eligibility' WHERE id='$id'";
    }

    $query_run = mysqli_query($connection, $query);

    if ($query_run) {
        $_SESSION['success'] = "Course Updated Successfully";
        header('Location: course_offered.php');
    } else {
        $_SESSION['status'] = "Course Update Failed";
        header('Location: course_offered.php');
    }
}
?>
