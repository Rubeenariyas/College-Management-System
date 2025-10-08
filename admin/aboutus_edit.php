<?php
session_start();

// Database connection
$connection = mysqli_connect("localhost", "root", "", "college_website");

if (!$connection) {
    die("Database Connection Failed: " . mysqli_connect_error());
}

// Check if 'edit_id' is passed in the URL
if (isset($_GET['edit_id'])) {
    $edit_id = $_GET['edit_id'];

    // Fetch the existing data
    $query = "SELECT * FROM about_us WHERE id='$edit_id'";
    $query_run = mysqli_query($connection, $query);

    if (mysqli_num_rows($query_run) > 0) {
        $row = mysqli_fetch_assoc($query_run);
        $title = $row['title'];
        $description = $row['description'];
        $image = $row['image'];
    } else {
        $_SESSION['status'] = "Content not found!";
        header("Location: about_us.php");
        exit();
    }
} else {
    $_SESSION['status'] = "No ID provided!";
    header("Location: about_us.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit About Us</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.2/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-5">
        <h2>Edit About Us Content</h2>

        <!-- Display success or error message -->
        <?php
        if (isset($_SESSION['success']) && $_SESSION['success'] != '') {
            echo '<div class="alert alert-success">' . $_SESSION['success'] . '</div>';
            unset($_SESSION['success']);
        }
        if (isset($_SESSION['status']) && $_SESSION['status'] != '') {
            echo '<div class="alert alert-danger">' . $_SESSION['status'] . '</div>';
            unset($_SESSION['status']);
        }
        ?>

        <!-- Edit About Us Form -->
        <form action="aboutus_edit_code.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="edit_id" value="<?php echo $edit_id; ?>">

            <div class="form-group">
                <label for="title">Title</label>
                <input type="text" name="edit_title" class="form-control" value="<?php echo $title; ?>" required>
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <textarea name="edit_description" class="form-control" rows="4" required><?php echo $description; ?></textarea>
            </div>

            <div class="form-group">
                <label for="image">Image</label>
                <input type="file" name="edit_image" class="form-control">
                <p>Current Image: <img src="uploads/<?php echo $image; ?>" width="100"></p>
            </div>

            <button type="submit" name="update_about_btn" class="btn btn-primary">Update Content</button>
        </form>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.2/js/bootstrap.bundle.min.js"></script>
</body>
</html>
