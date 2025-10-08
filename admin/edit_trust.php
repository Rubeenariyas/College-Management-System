<?php
session_start();
include('includes/header.php');
include('includes/navbar.php');

// Database connection
$connection = mysqli_connect("localhost", "root", "", "college_website");

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Query to fetch the trust member's details
    $query = "SELECT * FROM management_trust WHERE id = '$id'";
    $query_run = mysqli_query($connection, $query);

    if ($query_run) {
        if (mysqli_num_rows($query_run) > 0) {
            $row = mysqli_fetch_assoc($query_run);
        } else {
            $_SESSION['status'] = "Trust Member not found.";
            header("Location: trust.php");
            exit();
        }
    } else {
        $_SESSION['status'] = "Failed to fetch trust member data.";
        header("Location: trust.php");
        exit();
    }
} else {
    $_SESSION['status'] = "No ID parameter found.";
    header("Location: trust.php");
    exit();
}
?>

<!-- Edit Trust Member Form -->
<div class="container-fluid mt-4">
  <div class="card shadow mb-4">
    <div class="card-header py-3">
      <h6 class="m-0 font-weight-bold text-primary">Edit Trust Member</h6>
    </div>
    <div class="card-body">
      <form action="trust_code.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?php echo htmlspecialchars($row['id']); ?>">

        <div class="form-group">
          <label>Name</label>
          <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($row['name']); ?>" required>
        </div>

        <div class="form-group">
          <label>Position</label>
          <input type="text" name="position" class="form-control" value="<?php echo htmlspecialchars($row['position']); ?>" required>
        </div>

        <div class="form-group">
          <label>Phone</label>
          <input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($row['phone']); ?>" required>
        </div>

        <div class="form-group">
          <label>Email</label>
          <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($row['email']); ?>" required>
        </div>

        <div class="form-group">
          <label>Image</label>
          <input type="file" name="image" class="form-control">
          <img src="uploads/<?php echo htmlspecialchars($row['image']); ?>" width="100" height="100" alt="Current Image">
        </div>

        <button type="submit" name="update_trust" class="btn btn-success">Update</button>
      </form>
    </div>
  </div>
</div>

<?php
include('includes/footer.php');
?>
