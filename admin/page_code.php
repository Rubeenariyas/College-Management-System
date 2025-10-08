<?php
session_start();
$connection = mysqli_connect("localhost", "root", "", "college_website");

// Add Page
if (isset($_POST['save_page'])) {
    $page_type = $_POST['page_type'];
    $title = $_POST['title'];
    $content = $_POST['content'];

    $query = "INSERT INTO pages (page_type, title, content) VALUES ('$page_type', '$title', '$content')";
    $query_run = mysqli_query($connection, $query);

    if ($query_run) {
        $_SESSION['success'] = "Page Added Successfully";
        header('Location: page.php');
    } else {
        $_SESSION['status'] = "Page Not Added";
        header('Location: page.php');
    }
}

// Delete Page
if (isset($_POST['delete_page'])) {
    $id = $_POST['delete_id'];
    $query = "DELETE FROM pages WHERE id='$id'";
    $query_run = mysqli_query($connection, $query);

    if ($query_run) {
        $_SESSION['success'] = "Page Deleted Successfully";
        header('Location: page.php');
    } else {
        $_SESSION['status'] = "Page Not Deleted";
        header('Location: page.php');
    }
}
// Update Page
if (isset($_POST['update_page'])) {
    $id = $_POST['edit_id'];
    $page_type = $_POST['page_type'];
    $title = $_POST['title'];
    $content = $_POST['content'];

    $query = "UPDATE pages SET page_type='$page_type', title='$title', content='$content' WHERE id='$id'";
    $query_run = mysqli_query($connection, $query);

    if ($query_run) {
        $_SESSION['success'] = "Page Updated Successfully";
        header('Location: page.php');
    } else {
        $_SESSION['status'] = "Page Not Updated";
        header('Location: page.php');
    }
}

?>
