<?php
session_start();
$connection = mysqli_connect("localhost", "root", "", "college_website");

// Add Image
if (isset($_POST['save_image'])) {
    $image = $_FILES['image']['name'];
    $target = "uploads/" . basename($image);

    if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
        $query = "INSERT INTO gallery (image) VALUES ('$image')";
        $query_run = mysqli_query($connection, $query);

        if ($query_run) {
            $_SESSION['success'] = "Image Uploaded Successfully";
            header('Location: image.php');
        } else {
            $_SESSION['status'] = "Image Upload Failed";
            header('Location: image.php');
        }
    } else {
        $_SESSION['status'] = "File Upload Error";
        header('Location: image.php');
    }
}

// Delete Image
if (isset($_POST['delete_image'])) {
    $id = $_POST['delete_id'];

    // Fetch image file name
    $query = "SELECT image FROM gallery WHERE id='$id'";
    $query_run = mysqli_query($connection, $query);
    $row = mysqli_fetch_assoc($query_run);

    if ($row) {
    
            $delete_query = "DELETE FROM gallery WHERE id='$id'";
            $delete_run = mysqli_query($connection, $delete_query);

            if ($delete_run) {
                $_SESSION['success'] = "Image Deleted Successfully";
                header('Location: image.php');
            } else {
                $_SESSION['status'] = "Failed to Delete Image";
                header('Location: image.php');
            }
        } else {
            $_SESSION['status'] = "Failed to Delete File";
            header('Location: image.php');
        }
    }

// Check if the update button was clicked
if (isset($_POST['update_image'])) {
    $id = intval($_POST['edit_id']); // Sanitize the ID input

    // Validate that a new image has been uploaded
    if (isset($_FILES['new_image']) && $_FILES['new_image']['error'] === UPLOAD_ERR_OK) {
        $image_name = $_FILES['new_image']['name'];
        $image_tmp = $_FILES['new_image']['tmp_name'];
        $image_size = $_FILES['new_image']['size'];
        $upload_dir = "uploads/";

        // File validation
        $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
        $file_ext = pathinfo($image_name, PATHINFO_EXTENSION);

        if (in_array(strtolower($file_ext), $allowed_types)) {
            if ($image_size <= 2 * 1024 * 1024) { // Limit file size to 2MB
                // Generate a unique file name
                $new_image_name = uniqid('img_') . '.' . $file_ext;

                // Move uploaded file to the uploads directory
                if (move_uploaded_file($image_tmp, $upload_dir . $new_image_name)) {
                    // Fetch current image for deletion
                    $query = "SELECT image FROM gallery WHERE id='$id'";
                    $query_run = mysqli_query($connection, $query);
                    $row = mysqli_fetch_assoc($query_run);

                    if ($row && !empty($row['image']) && file_exists($upload_dir . $row['image'])) {
                        unlink($upload_dir . $row['image']); // Delete the old image
                    }

                    // Update database with the new image name
                    $update_query = "UPDATE gallery SET image='$new_image_name' WHERE id='$id'";
                    if (mysqli_query($connection, $update_query)) {
                        $_SESSION['status'] = "Image updated successfully.";
                        header('Location: image.php');
                        exit(0);
                    } else {
                        $_SESSION['status'] = "Failed to update image in the database.";
                    }
                } else {
                    $_SESSION['status'] = "Failed to upload the new image.";
                }
            } else {
                $_SESSION['status'] = "File size exceeds the 2MB limit.";
            }
        } else {
            $_SESSION['status'] = "Invalid file type. Only JPG, JPEG, PNG, and GIF are allowed.";
        }
    } else {
        $_SESSION['status'] = "No file uploaded or an error occurred during upload.";
    }
    header('Location: image.php');
    exit(0);
} else {
;
    header('Location: image.php');
    exit(0);
}
?>
