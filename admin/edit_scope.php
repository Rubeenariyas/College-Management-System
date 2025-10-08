<?php
session_start();
$connection = mysqli_connect("localhost", "root", "", "college_website");

if (isset($_POST['edit_btn'])) {
    $id = $_POST['edit_id'];
    $query = "SELECT * FROM scope_paramedical WHERE id='$id'";
    $query_run = mysqli_query($connection, $query);
    $row = mysqli_fetch_assoc($query_run);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Scope/Courses</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header">
            <h4>Edit Scope/Courses
                <a href="scope_admin.php" class="btn btn-danger float-end">Back</a>
            </h4>
        </div>
        <div class="card-body">
            <form action="scope_code.php" method="POST">
                <input type="hidden" name="edit_id" value="<?php echo $row['id']; ?>">

                <!-- Type Selection -->
                <div class="mb-3">
                    <label for="type" class="form-label">Type</label>
                    <select name="type" id="type" class="form-select">
                        <option value="Scope" <?php echo $row['type'] == 'Scope' ? 'selected' : ''; ?>>Scope</option>
                        <option value="Courses" <?php echo $row['type'] == 'Courses' ? 'selected' : ''; ?>>Courses Offered</option>
                    </select>
                </div>

                <!-- Description -->
                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea name="description" id="description" class="form-control" rows="5"><?php echo $row['description']; ?></textarea>
                </div>

                <!-- Update Button -->
                <div class="mb-3">
                    <button type="submit" name="update_scope" class="btn btn-primary">Update</button>
                    <a href="scope_admin.php" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>
