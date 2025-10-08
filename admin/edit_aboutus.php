<?php 
session_start();
include('includes/header.php'); 
include('includes/navbar.php'); 
?>

<div class="container-fluid">

<!-- DataTales Example -->
<div class="card shadow mb-4">

  <div class="card-header py-3">
    <h6 class="m-0 font-weight-bold text-primary">About Us - Edit</h6>
  </div>

  <div class="card-body">
    <?php
    // Database connection
    $connection = mysqli_connect("localhost", "root", "", "college_website");

    // Check if the 'edit_btn' is clicked and edit ID is passed
    if(isset($_POST['edit_btn'])) {
        $id = $_POST['edit_id'];  // Get the edit ID

        // Query to get the About Us data
        $query = "SELECT * FROM about_us WHERE id='$id'";
        $query_run = mysqli_query($connection, $query);

        // Check if a record was found
        if(mysqli_num_rows($query_run) > 0) {
            // Fetch the about us data from the database
            $row = mysqli_fetch_assoc($query_run);
    ?>

    <!-- Edit About Us Form -->
    <form action="about_code.php" method="POST">
      <div class="form-group">
        <label>Title</label>
        <input type="text" name="title" value="<?php echo $row['title']; ?>" class="form-control" placeholder="Enter Title" required>
      </div>

      <div class="form-group">
        <label>Description</label>
        <textarea name="description" class="form-control" rows="5" required><?php echo $row['description']; ?></textarea>
      </div>

      <!-- Hidden field to store the About Us ID -->
      <input type="hidden" name="edit_id" value="<?php echo $row['id']; ?>">

      <!-- Form action buttons -->
      <a href="aboutus.php" class="btn btn-danger">Cancel</a>
      <button type="submit" name="update_about_us" class="btn btn-primary">Update</button>
    </form>

    <?php
        } else {
            echo "No record found for About Us.";
        }
    }
    ?>

  </div>
</div>

</div>

<?php 
include('includes/scripts.php');
include('includes/footer.php');
?>
