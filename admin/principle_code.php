<?php
session_start();
$connection = mysqli_connect("localhost", "root", "", "college_website");

// Add Principle
if (isset($_POST['save_principle'])) {
    $heading = $_POST['heading'];
    $description = $_POST['description'];
    $image = $_FILES['image']['name'];
    $image_temp = $_FILES['image']['tmp_name'];

    // Image upload handling
    if (!empty($image)) {
        $target_dir = "uploads/";
        $target_file = $target_dir . basename($image);

        // Ensure the 'uploads/' directory exists
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        // Move uploaded file to the target directory
        if (move_uploaded_file($image_temp, $target_file)) {
            $query = "INSERT INTO principle_page (heading, description, image) VALUES ('$heading', '$description', '$image')";
            if (mysqli_query($connection, $query)) {
                $_SESSION['success'] = "Principle added successfully!";
            } else {
                $_SESSION['status'] = "Database insert failed!";
            }
        } else {
            $_SESSION['status'] = "Failed to upload image!";
        }
    } else {
        $_SESSION['status'] = "No image selected!";
    }

    header("Location: principle_page.php");
    exit();
}

// Delete Principle
if (isset($_POST['delete_principle'])) {
    $delete_id = $_POST['delete_id'];

    // Fetch the image file path to delete it
    $query = "SELECT image FROM principle_page WHERE id='$delete_id'";
    $result = mysqli_query($connection, $query);
    $row = mysqli_fetch_assoc($result);

    if ($row && !empty($row['image'])) {
        $target_dir = "uploads/";
        $old_image = $row['image'];
        if (file_exists($target_dir . $old_image)) {
            unlink($target_dir . $old_image); // Delete the image file
        }
    }

    // Delete the record from the database
    $query = "DELETE FROM principle_page WHERE id = '$delete_id'";
    if (mysqli_query($connection, $query)) {
        $_SESSION['success'] = "Principle deleted successfully!";
    } else {
        $_SESSION['status'] = "Failed to delete principle!";
    }

    header("Location: principle_page.php");
    exit();
}

// Update Principle
if (isset($_POST['update_principle'])) {
    $id = $_POST['edit_id'];
    $heading = $_POST['heading'];
    $description = $_POST['description'];
    $image = $_FILES['image']['name'];
    $image_temp = $_FILES['image']['tmp_name'];

    $target_dir = "uploads/";

    // If a new image is uploaded, handle it
    if (!empty($image)) {
        $target_file = $target_dir . basename($image);

        // Ensure the directory exists
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        // Move the new file
        if (move_uploaded_file($image_temp, $target_file)) {
            // Delete the old image
            $query = "SELECT image FROM principle_page WHERE id='$id'";
            $result = mysqli_query($connection, $query);
            $row = mysqli_fetch_assoc($result);

            if ($row && !empty($row['image'])) {
                $old_image = $row['image'];
                if (file_exists($target_dir . $old_image)) {
                    unlink($target_dir . $old_image);
                }
            }

            // Update with new image
            $query = "UPDATE principle_page SET heading='$heading', description='$description', image='$image' WHERE id='$id'";
        } else {
            $_SESSION['status'] = "Failed to upload the new image!";
            header("Location: principle_page.php");
            exit();
        }
    } else {
        // Update without changing the image
        $query = "UPDATE principle_page SET heading='$heading', description='$description' WHERE id='$id'";
    }

    if (mysqli_query($connection, $query)) {
        $_SESSION['success'] = "Principle updated successfully!";
    } else {
        $_SESSION['status'] = "Failed to update principle!";
    }

    header("Location: principle_page.php");
    exit();
}
?>
